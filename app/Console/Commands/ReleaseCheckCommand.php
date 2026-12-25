<?php

namespace App\Console\Commands;

use App\Services\Releases\LinuxReleaseService;
use App\Services\Releases\MacRelease;
use App\Services\Releases\MacReleaseService;
use App\Services\Releases\PlatformCatalog;
use App\Services\Releases\SparkleAppcast;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Compares the live release channels with `resources/data/platforms.json`.
 *
 * Run by hand, never scheduled: the release facts the site states are data,
 * and this is how someone checks them before a launch or after a release
 * (spec §0: "re-check before final verification"). It reads, bypassing every
 * cache:
 *
 * - GitHub `releases/latest` against `mac.release.version`, `publishedAt`
 *   and `universalBinary` (one DMG for both architectures, or one each),
 *   and the Sparkle appcast against `mac.release.version` and
 *   `mac.requirements.minVersion`;
 * - the Homebrew cask API, and the lowest version of the three channels against
 *   `mac.floorVersion` (the 0.77 labels disappear when that is bumped);
 * - the iTunes lookup in the `us` storefront against `ios.release.version`,
 *   `ios.requirements.minVersion` and `ios.price.amount`;
 * - the iTunes lookup in each storefront `ios.storefrontExclusions` names,
 *   where the app is expected to be missing;
 * - the Microsoft Store catalog against `windows.release.version` and
 *   `windows.requirements.minVersion`.
 *
 * It prints one row per comparison and exits non-zero when any differs or any
 * source cannot be read, because an unchecked fact is not a checked one.
 */
#[Signature('release:check')]
#[Description('Compare GitHub, the Sparkle appcast, Homebrew, the App Store, the Microsoft Store and, once Linux ships, its PPA, COPR and Flatpak repository with resources/data/platforms.json.')]
class ReleaseCheckCommand extends Command
{
    private const TIMEOUT_SECONDS = 10;

    private const OK = 'ok';

    private const DRIFT = 'DRIFT';

    private const UNREADABLE = 'UNREADABLE';

    /**
     * @var list<array{0: string, 1: string, 2: string, 3: string, 4: string}>
     */
    private array $rows = [];

    public function handle(PlatformCatalog $platforms, MacReleaseService $releases, SparkleAppcast $appcast, LinuxReleaseService $linuxReleases): int
    {
        $mac = $platforms->find('mac');
        $ios = $platforms->find('ios');

        if ($mac === null || $ios === null) {
            $this->components->error('resources/data/platforms.json has no `mac` or no `ios` entry.');

            return self::FAILURE;
        }

        $expectedVersion = $this->string($mac['release']['version'] ?? null);
        $channelVersions = [];

        $github = $releases->fromGitHub();
        $this->compare('GitHub releases/latest', 'version', $expectedVersion, $github?->version);
        $this->compare('GitHub releases/latest', 'published', $this->string($mac['release']['publishedAt'] ?? null), $github?->publishedAt);
        $this->compare('GitHub releases/latest', 'universalBinary', is_bool($mac['universalBinary'] ?? null) ? json_encode($mac['universalBinary']) : null, $github !== null ? json_encode(isset($github->assets[MacRelease::UNIVERSAL])) : null);
        $channelVersions[] = $github?->version;

        $item = $appcast->latest();
        $this->compare('Sparkle appcast', 'version', $expectedVersion, $item['version'] ?? null);
        $this->compare('Sparkle appcast', 'minimum macOS', $this->string($mac['requirements']['minVersion'] ?? null), $item['minimumSystemVersion'] ?? null);
        $channelVersions[] = $item['version'] ?? null;

        $cask = $this->homebrewVersion();
        $this->compare('Homebrew cask', 'version', $expectedVersion, $cask, drift: false);
        $channelVersions[] = $cask;

        $this->compare('All Mac channels', 'floorVersion (lowest served)', $platforms->macFloorVersion(), $this->lowest($channelVersions));

        $appId = $this->appStoreId($platforms);
        $us = $appId !== null ? $this->lookup($appId, 'us') : null;
        $usApp = is_array($us) ? ($us['results'][0] ?? null) : null;

        $missing = is_array($us) && ! is_array($usApp) ? 'not listed' : null;

        $this->compare('App Store (us)', 'version', $this->string($ios['release']['version'] ?? null), $missing ?? $this->string($usApp['version'] ?? null), readable: $us !== null);
        $this->compare('App Store (us)', 'minimum iOS', $this->string($ios['requirements']['minVersion'] ?? null), $missing ?? $this->string($usApp['minimumOsVersion'] ?? null), readable: $us !== null);
        $this->compare('App Store (us)', 'price', $this->amount($ios['price']['amount'] ?? null), $missing ?? $this->amount($usApp['price'] ?? null), readable: $us !== null);

        foreach ($this->storefronts($ios['storefrontExclusions'] ?? []) as $country) {
            $lookup = $appId !== null ? $this->lookup($appId, $country) : null;
            $this->compare("App Store ({$country})", 'listed', 'no', is_array($lookup) ? ((int) ($lookup['resultCount'] ?? 0) > 0 ? 'yes' : 'no') : null);
        }

        // Before Linux ships no channel holds a package, so its rows would only report what is not there yet.
        if ($platforms->isReleased('linux')) {
            $this->checkLinux($platforms, $linuxReleases);
        }

        if ($platforms->isReleased('windows')) {
            $this->checkWindows($platforms);
        }

        $this->table(['Channel', 'Field', 'platforms.json', 'Live', 'Result'], $this->rows);

        $failures = array_filter($this->rows, fn(array $row): bool => in_array($row[4], [self::DRIFT, self::UNREADABLE], true));

        if ($failures !== []) {
            $this->components->error(count($failures) . ' release fact(s) differ from resources/data/platforms.json or could not be read.');

            return self::FAILURE;
        }

        $this->components->info('resources/data/platforms.json matches every release channel.');

        return self::SUCCESS;
    }

    /**
     * Records one comparison.
     *
     * `drift: false` reports a difference without failing: the Homebrew cask
     * trailing GitHub is expected, and what matters is that `floorVersion`
     * says so, which the floor row checks.
     */
    private function checkLinux(PlatformCatalog $platforms, LinuxReleaseService $releases): void
    {
        $linux = $platforms->find('linux') ?? [];
        $expected = $this->string($linux['release']['version'] ?? null);

        $github = $releases->fromGitHub();
        $this->compare('GitHub linux-v releases', 'version', $expected, $github?->version);
        $this->compare('GitHub linux-v releases', 'published', $this->string($linux['release']['publishedAt'] ?? null), $github?->publishedAt);

        $ppa = $platforms->destination('linux', 'ppa');
        $this->compare('Launchpad PPA', 'version', $expected, is_array($ppa) ? $this->ppaVersion((string) $ppa['repository']) : null);

        $copr = $platforms->destination('linux', 'copr');
        $this->compare('COPR', 'version', $expected, is_array($copr) ? $this->coprVersion((string) $copr['repository']) : null);

        $flatpak = $platforms->destination('linux', 'flatpak');
        $this->compare('Flatpak repository', 'flatpakref reachable', 'yes', is_array($flatpak) ? $this->reachable((string) $flatpak['url']) : null);
    }

    private function checkWindows(PlatformCatalog $platforms): void
    {
        $windows = $platforms->find('windows') ?? [];
        $productId = $this->string($platforms->destination('windows', 'microsoft-store')['productId'] ?? null);
        $package = $productId !== null ? $this->storePackage($productId) : null;

        $this->compare('Microsoft Store', 'version', $this->string($windows['release']['version'] ?? null), $package['version'] ?? null);
        $this->compare('Microsoft Store', 'minimum Windows', $this->string($windows['requirements']['minVersion'] ?? null), $package['minimum'] ?? null);
    }

    /**
     * The package the Microsoft Store serves. Its full name carries the version (`TablePro.TablePro_0.1.0.0_neutral_~_…`,
     * whose fourth part the Store reserves), and the minimum Windows is one 64-bit number of four 16-bit parts.
     * The Store can list an older package beside the new one, and a device gets the highest rank it can run.
     *
     * @return array{version: string, minimum: string|null}|null
     */
    private function storePackage(string $productId): ?array
    {
        try {
            $response = Http::timeout(self::TIMEOUT_SECONDS)->get('https://displaycatalog.mp.microsoft.com/v7.0/products', [
                'bigIds' => $productId,
                'market' => 'US',
                'languages' => 'en-US',
                'MS-CV' => 'release-check.1',
            ]);
        } catch (\Throwable) {
            return null;
        }

        $packages = $response->ok() ? $response->json('Products.0.DisplaySkuAvailabilities.0.Sku.Properties.Packages') : null;
        $package = collect(is_array($packages) ? $packages : [])->sortByDesc('PackageRank')->first();

        if (! is_array($package) || ! is_string($package['PackageFullName'] ?? null) || preg_match('/^[^_]+_(\d+\.\d+\.\d+)\.\d+_/', $package['PackageFullName'], $matches) !== 1) {
            return null;
        }

        $minimum = $package['PlatformDependencies'][0]['MinVersion'] ?? null;

        return [
            'version' => $matches[1],
            'minimum' => is_int($minimum) ? implode('.', [$minimum >> 48, ($minimum >> 32) & 0xFFFF, ($minimum >> 16) & 0xFFFF]) : null,
        ];
    }

    // `ppa:tablepro/tablepro-beta` publishes `0.1.0~beta.1-0ppa1~26.04`; the upstream part is the release.
    private function ppaVersion(string $repository): ?string
    {
        if (preg_match('#^ppa:([a-z0-9.+-]+)/([a-z0-9.+-]+)$#', $repository, $matches) !== 1) {
            return null;
        }

        try {
            $response = Http::timeout(self::TIMEOUT_SECONDS)->get("https://api.launchpad.net/1.0/~{$matches[1]}/+archive/ubuntu/{$matches[2]}", [
                'ws.op' => 'getPublishedSources',
                'source_name' => 'tablepro',
                'status' => 'Published',
            ]);
        } catch (\Throwable) {
            return null;
        }

        $versions = array_filter(array_map(fn(mixed $entry): ?string => is_array($entry) ? $this->upstream($entry['source_package_version'] ?? null) : null, $response->json('entries') ?? []));

        return $response->ok() ? $this->highest($versions) : null;
    }

    // `@tablepro/tablepro-beta` builds `0.1.0~beta.1-1`; the upstream part is the release.
    private function coprVersion(string $repository): ?string
    {
        if (preg_match('#^(@?[a-z0-9_.-]+)/([a-z0-9_.-]+)$#', $repository, $matches) !== 1) {
            return null;
        }

        try {
            $response = Http::timeout(self::TIMEOUT_SECONDS)->get('https://copr.fedorainfracloud.org/api_3/package', [
                'ownername' => $matches[1],
                'projectname' => $matches[2],
                'packagename' => 'tablepro',
                'with_latest_succeeded_build' => 'True',
            ]);
        } catch (\Throwable) {
            return null;
        }

        return $response->ok() ? $this->upstream($response->json('builds.latest_succeeded.source_package.version')) : null;
    }

    private function reachable(string $url): ?string
    {
        try {
            return Http::timeout(self::TIMEOUT_SECONDS)->head($url)->successful() ? 'yes' : 'no';
        } catch (\Throwable) {
            return null;
        }
    }

    private function upstream(mixed $packageVersion): ?string
    {
        if (! is_string($packageVersion) || preg_match('/^(?:\d+:)?(\d+\.\d+\.\d+(?:~beta\.\d+)?)/', $packageVersion, $matches) !== 1) {
            return null;
        }

        return str_replace('~', '-', $matches[1]);
    }

    /**
     * @param  array<int, string>  $versions
     */
    private function highest(array $versions): ?string
    {
        if ($versions === []) {
            return null;
        }

        usort($versions, fn(string $a, string $b): int => version_compare($b, $a));

        return $versions[0];
    }

    private function compare(string $channel, string $field, ?string $expected, ?string $live, bool $drift = true, bool $readable = true): void
    {
        if (! $readable || $live === null) {
            $this->rows[] = [$channel, $field, $expected ?? '—', '—', self::UNREADABLE];

            return;
        }

        $same = $expected !== null && $this->same($expected, $live);
        $result = $same ? self::OK : ($drift ? self::DRIFT : 'differs (expected)');

        $this->rows[] = [$channel, $field, $expected ?? '—', $live, $result];
    }

    /**
     * Version-aware equality, so `18.0` equals `18` and `0.77.0` equals `0.77`.
     */
    private function same(string $expected, string $live): bool
    {
        if (preg_match('/^\d+(\.\d+)*$/', $expected) === 1 && preg_match('/^\d+(\.\d+)*$/', $live) === 1) {
            return version_compare($this->padded($expected), $this->padded($live), '==');
        }

        return $expected === $live;
    }

    private function padded(string $version): string
    {
        $parts = explode('.', $version);

        while (count($parts) < 3) {
            $parts[] = '0';
        }

        return implode('.', $parts);
    }

    /**
     * @param  list<string|null>  $versions
     */
    private function lowest(array $versions): ?string
    {
        $known = array_values(array_filter($versions, fn(?string $version): bool => $version !== null));

        if ($known === [] || count($known) !== count($versions)) {
            return null;
        }

        usort($known, fn(string $a, string $b): int => version_compare($this->padded($a), $this->padded($b)));

        return $known[0];
    }

    private function homebrewVersion(): ?string
    {
        try {
            $response = Http::timeout(self::TIMEOUT_SECONDS)
                ->get('https://formulae.brew.sh/api/cask/' . config('services.homebrew.cask') . '.json');
        } catch (\Throwable) {
            return null;
        }

        $version = $response->ok() ? $response->json('version') : null;

        return is_string($version) && $version !== '' ? $version : null;
    }

    /**
     * The iTunes lookup for the app in one storefront, or null when it cannot be read.
     *
     * @return array<string, mixed>|null
     */
    private function lookup(string $appId, string $country): ?array
    {
        try {
            $response = Http::timeout(self::TIMEOUT_SECONDS)
                ->get('https://itunes.apple.com/lookup', ['id' => $appId, 'country' => $country]);
        } catch (\Throwable) {
            return null;
        }

        $json = $response->ok() ? json_decode($response->body(), true) : null;

        return is_array($json) && array_key_exists('resultCount', $json) ? $json : null;
    }

    /**
     * The numeric App Store id: the `app-store` destination's `appId`, else the
     * one in its URL.
     */
    private function appStoreId(PlatformCatalog $platforms): ?string
    {
        $destination = $platforms->destination('ios', 'app-store') ?? [];
        $appId = $destination['appId'] ?? null;

        if ((is_string($appId) || is_int($appId)) && preg_match('/^\d+$/', (string) $appId) === 1) {
            return (string) $appId;
        }

        $url = $destination['url'] ?? null;

        if (! is_string($url) || preg_match('/\/id(\d+)/', $url, $matches) !== 1) {
            return null;
        }

        return $matches[1];
    }

    /**
     * @return list<string>
     */
    private function storefronts(mixed $exclusions): array
    {
        return is_array($exclusions) ? array_values(array_filter($exclusions, fn(mixed $code): bool => is_string($code) && preg_match('/^[a-z]{2}$/', $code) === 1)) : [];
    }

    private function string(mixed $value): ?string
    {
        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        return is_string($value) && $value !== '' ? $value : null;
    }

    private function amount(mixed $value): ?string
    {
        if (! is_int($value) && ! is_float($value) && ! (is_string($value) && is_numeric($value))) {
            return null;
        }

        return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
    }
}
