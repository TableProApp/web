<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Cache::flush();
    Storage::fake('local');
    bindReleaseFixturePlatforms();
});

// Overrides: `github`, `appcast`, `homebrew`, `us`, `fr` responses.
function fakeReleaseChannels(array $overrides = []): void
{
    $iosApp = ['version' => '1.0', 'minimumOsVersion' => '18.0', 'price' => 0.0];

    Http::fake([
        RELEASES_FAKE_GITHUB_LATEST => $overrides['github'] ?? Http::response(githubReleasePayload()),
        RELEASES_FAKE_APPCAST => $overrides['appcast'] ?? Http::response(appcastXml('0.77.0')),
        'formulae.brew.sh/api/cask/tablepro.json' => $overrides['homebrew'] ?? Http::response(['token' => 'tablepro', 'version' => '0.76.1']),
        'itunes.apple.com/lookup?id=6761621829&country=us' => $overrides['us'] ?? Http::response(['resultCount' => 1, 'results' => [$iosApp]]),
        'itunes.apple.com/lookup?id=6761621829&country=fr' => $overrides['fr'] ?? Http::response(['resultCount' => 0, 'results' => []]),
    ]);
}

it('passes when every channel matches platforms.json, with Homebrew trailing as recorded', function (): void {
    fakeReleaseChannels();

    $this->artisan('release:check')
        ->expectsOutputToContain('differs (expected)')
        ->doesntExpectOutputToContain('DRIFT')
        ->assertSuccessful();
});

it('fails when a channel disagrees with platforms.json', function (array $platforms, Closure $channels): void {
    bindReleaseFixturePlatforms($platforms);
    fakeReleaseChannels($channels());

    $this->artisan('release:check')->expectsOutputToContain('DRIFT')->assertFailed();
})->with([
    'a newer GitHub release' => [[], fn(): array => ['github' => Http::response(githubReleasePayload('v0.78.0')), 'appcast' => Http::response(appcastXml('0.78.0'))]],
    'another publish date' => [['mac.release.publishedAt' => '2026-09-28'], fn(): array => []],
    'Homebrew caught up, floorVersion not bumped' => [[], fn(): array => ['homebrew' => Http::response(['token' => 'tablepro', 'version' => '0.77.0'])]],
    'another minimum macOS in the appcast' => [[], fn(): array => ['appcast' => Http::response(appcastXml('0.77.0', minimum: '14.0'))]],
    'a new iOS version on the App Store' => [[], fn(): array => ['us' => Http::response(['resultCount' => 1, 'results' => [['version' => '1.1', 'minimumOsVersion' => '18.0', 'price' => 0.0]]])]],
    'an excluded storefront that lists the app' => [[], fn(): array => ['fr' => Http::response(['resultCount' => 1, 'results' => [['version' => '1.0']]])]],
    'a DMG per architecture, recorded as universal' => [['mac.universalBinary' => true], fn(): array => []],
    'a universal DMG, recorded as one per architecture' => [[], fn(): array => ['github' => Http::response(githubUniversalReleasePayload())]],
]);

it('passes once platforms.json follows the channel', function (array $platforms, Closure $channels): void {
    bindReleaseFixturePlatforms($platforms);
    fakeReleaseChannels($channels());

    $this->artisan('release:check')->assertSuccessful();
})->with([
    'floorVersion follows Homebrew' => [['mac.floorVersion' => '0.77.0'], fn(): array => ['homebrew' => Http::response(['token' => 'tablepro', 'version' => '0.77.0'])]],
    'the exclusions are gone' => [['ios.storefrontExclusions' => []], fn(): array => ['fr' => Http::response(['resultCount' => 1, 'results' => [['version' => '1.0']]])]],
    'a universal DMG, recorded as universal' => [['mac.universalBinary' => true], fn(): array => ['github' => Http::response(githubUniversalReleasePayload())]],
]);

it('asks every excluded storefront, and only those', function (): void {
    bindReleaseFixturePlatforms(['ios.storefrontExclusions' => ['fr', 'cn']]);
    fakeReleaseChannels();
    Http::fake(['itunes.apple.com/lookup?id=6761621829&country=cn' => Http::response(['resultCount' => 0, 'results' => []])]);

    $this->artisan('release:check')
        ->expectsOutputToContain('App Store (fr)')
        ->expectsOutputToContain('App Store (cn)')
        ->doesntExpectOutputToContain('App Store (de)')
        ->assertSuccessful();
});

it('fails, rather than passing silently, when a channel cannot be read', function (): void {
    fakeReleaseChannels(['homebrew' => Http::failedConnection()]);

    $this->artisan('release:check')->expectsOutputToContain('UNREADABLE')->assertFailed();
});

it('bypasses the cached release the site serves', function (): void {
    Cache::forever('releases:mac', ['stale' => true]);
    fakeReleaseChannels();

    $this->artisan('release:check')->assertSuccessful();

    Http::assertSent(fn($request): bool => str_contains($request->url(), 'releases/latest'));
});

function releasedLinuxFixture(): array
{
    $linux = collect(json_decode(File::get(resource_path('data/platforms.json')), true)['platforms'])->firstWhere('id', 'linux');

    return ['linux' => [...$linux, 'status' => 'released', 'channel' => 'beta', 'release' => ['version' => '0.1.0-beta.1', 'build' => null, 'publishedAt' => '2026-11-06']]];
}

function fakeLinuxChannels(string $ppa = '0.1.0~beta.1-0ppa1~26.04', string $copr = '0.1.0~beta.1-1'): void
{
    Http::fake([
        'api.github.com/repos/TableProApp/TablePro/releases?*' => Http::response([[
            'tag_name' => 'linux-v0.1.0-beta.1',
            'draft' => false,
            'prerelease' => true,
            'published_at' => '2026-11-06T10:00:00Z',
            'assets' => [['name' => 'tablepro-0.1.0-beta.1-x86_64.flatpak', 'state' => 'uploaded', 'size' => 1, 'browser_download_url' => 'https://github.com/TableProApp/TablePro/releases/download/linux-v0.1.0-beta.1/tablepro-0.1.0-beta.1-x86_64.flatpak']],
        ]]),
        'api.launchpad.net/1.0/~tablepro/+archive/ubuntu/tablepro*' => Http::response(['entries' => [['source_package_version' => $ppa]]]),
        'copr.fedorainfracloud.org/api_3/package*' => Http::response(['builds' => ['latest_succeeded' => ['source_package' => ['version' => $copr]]]]),
        'flatpak.tablepro.app/*' => Http::response('', 200),
    ]);
    fakeReleaseChannels();
}

it('leaves Linux out until it ships', function (): void {
    fakeReleaseChannels();

    $this->artisan('release:check')->doesntExpectOutputToContain('Launchpad PPA')->assertSuccessful();
});

it('checks the Linux release on GitHub, the PPA, COPR and the Flatpak repository once Linux ships', function (): void {
    bindReleaseFixturePlatforms(releasedLinuxFixture());
    fakeLinuxChannels();

    $this->artisan('release:check')
        ->expectsOutputToContain('GitHub linux-v releases')
        ->expectsOutputToContain('Launchpad PPA')
        ->expectsOutputToContain('COPR')
        ->expectsOutputToContain('Flatpak repository')
        ->doesntExpectOutputToContain('DRIFT')
        ->assertSuccessful();
});

it('reports a Linux channel that has moved past platforms.json', function (): void {
    bindReleaseFixturePlatforms(releasedLinuxFixture());
    fakeLinuxChannels(copr: '0.1.0~beta.2-1');

    $this->artisan('release:check')->expectsOutputToContain('DRIFT')->assertFailed();
});

function releasedWindowsFixture(string $version = '0.1.0'): array
{
    $windows = collect(json_decode(File::get(resource_path('data/platforms.json')), true)['platforms'])->firstWhere('id', 'windows');

    return ['windows' => [...$windows, 'release' => ['version' => $version, 'build' => null, 'publishedAt' => '2026-12-23']]];
}

function fakeMicrosoftStore(string $package = 'TablePro.TablePro_0.1.0.0_neutral_~_ebgpsz0c828dc', int $minimum = 2814750931222528): void
{
    Http::fake(['displaycatalog.mp.microsoft.com/v7.0/products?bigIds=9NP29CB9L13X*' => Http::response(['Products' => [['DisplaySkuAvailabilities' => [['Sku' => ['Properties' => ['Packages' => [[
        'PackageFullName' => $package,
        'PlatformDependencies' => [['PlatformName' => 'Windows.Desktop', 'MinVersion' => $minimum]],
    ]]]]]]]]])]);
    fakeReleaseChannels();
}

it('checks the Windows version and minimum system against the Microsoft Store', function (): void {
    bindReleaseFixturePlatforms(releasedWindowsFixture());
    fakeMicrosoftStore();

    $this->artisan('release:check')
        ->expectsOutputToContain('Microsoft Store')
        ->expectsOutputToContain('10.0.17763')
        ->doesntExpectOutputToContain('DRIFT')
        ->assertSuccessful();
});

it('reads the highest ranked package when the Microsoft Store lists two versions', function (): void {
    bindReleaseFixturePlatforms(releasedWindowsFixture('0.1.1'));
    $package = fn(string $version, int $rank): array => [
        'PackageFullName' => "TablePro.TablePro_{$version}.0_neutral_~_ebgpsz0c828dc",
        'PackageRank' => $rank,
        'PlatformDependencies' => [['PlatformName' => 'Windows.Desktop', 'MinVersion' => 2814750931222528]],
    ];
    Http::fake(['displaycatalog.mp.microsoft.com/*' => Http::response(['Products' => [['DisplaySkuAvailabilities' => [['Sku' => ['Properties' => ['Packages' => [
        $package('0.1.0', 30005),
        $package('0.1.1', 30015),
    ]]]]]]]])]);
    fakeReleaseChannels();

    $this->artisan('release:check')->doesntExpectOutputToContain('DRIFT')->assertSuccessful();
});

it('reports a Microsoft Store that serves something else', function (string $package, int $minimum): void {
    bindReleaseFixturePlatforms(releasedWindowsFixture());
    fakeMicrosoftStore($package, $minimum);

    $this->artisan('release:check')->expectsOutputToContain('DRIFT')->assertFailed();
})->with([
    'a newer version' => ['TablePro.TablePro_0.1.1.0_neutral_~_ebgpsz0c828dc', 2814750931222528],
    'a later minimum Windows' => ['TablePro.TablePro_0.1.0.0_neutral_~_ebgpsz0c828dc', 2814751477596160],
]);

it('fails when the Microsoft Store catalog cannot be read', function (): void {
    bindReleaseFixturePlatforms(releasedWindowsFixture());
    Http::fake(['displaycatalog.mp.microsoft.com/*' => Http::response(['Products' => []])]);
    fakeReleaseChannels();

    $this->artisan('release:check')->expectsOutputToContain('UNREADABLE')->assertFailed();
});
