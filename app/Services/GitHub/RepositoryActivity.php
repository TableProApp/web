<?php

namespace App\Services\GitHub;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * How active the app repository is, for `/roadmap`: the stable app releases of
 * the last 90 days and the number of contributors.
 *
 * Only the scheduled `activity:refresh` calls GitHub; a page reads the stored
 * file, like `StarCount`. It is a file and not a cache entry because the
 * deploy's `optimize:clear` empties the cache store.
 *
 * A stable app release is a published, non-prerelease tag `vX.Y.Z`. The
 * repository also holds betas, Linux betas (`linux-v…`) and library releases
 * (`libs-N`), which are not counted. The releases list is newest first and
 * holds about a hundred releases a month, so the refresh pages until it passes
 * the window, and stops at `MAX_PAGES` whatever happens.
 *
 * The stored dates are counted against today when a page reads them, so a
 * refresh that stops answering lets old releases leave the window rather than
 * freezing the count.
 *
 * @phpstan-type Stored array{releases: list<string>, contributors: int|null}
 */
class RepositoryActivity
{
    public const DISK = 'local';

    public const FILE = 'github/activity.json';

    public const WINDOW_DAYS = 90;

    public const MAX_PAGES = 5;

    private const PER_PAGE = 100;

    private const TIMEOUT_SECONDS = 5;

    /**
     * What a page shows, or null when nothing was ever stored.
     *
     * @return array{stableReleases: int, contributors: int|null}|null
     */
    public function current(?CarbonImmutable $now = null): ?array
    {
        $stored = $this->stored();

        if ($stored === null) {
            return null;
        }

        $since = ($now ?? CarbonImmutable::now('UTC'))->subDays(self::WINDOW_DAYS)->toDateString();

        return [
            'stableReleases' => count(array_filter($stored['releases'], static fn(string $date): bool => $date >= $since)),
            'contributors' => $stored['contributors'],
        ];
    }

    /**
     * Calls GitHub and stores what it found. Null when the releases did not
     * answer, which keeps the last stored copy. A contributors call that fails
     * keeps the last stored contributor count.
     *
     * @return array{stableReleases: int, contributors: int|null}|null
     */
    public function refresh(?CarbonImmutable $now = null): ?array
    {
        $now ??= CarbonImmutable::now('UTC');
        $releases = $this->stableReleaseDates($now->subDays(self::WINDOW_DAYS));

        if ($releases === null) {
            return null;
        }

        $contributors = $this->contributors() ?? $this->stored()['contributors'] ?? null;

        try {
            Storage::disk(self::DISK)->put(self::FILE, (string) json_encode(['releases' => $releases, 'contributors' => $contributors], JSON_THROW_ON_ERROR));
        } catch (\Throwable) {
            return null;
        }

        return $this->current($now);
    }

    /**
     * The dates of the stable app releases published since `$since`, newest
     * first, or null when GitHub did not answer the first page.
     *
     * @return list<string>|null
     */
    private function stableReleaseDates(CarbonImmutable $since): ?array
    {
        $dates = [];

        for ($page = 1; $page <= self::MAX_PAGES; $page++) {
            $releases = $this->json($this->get('/releases', ['per_page' => self::PER_PAGE, 'page' => $page]));

            if ($releases === null) {
                return $page === 1 ? null : $dates;
            }

            $passed = false;

            foreach ($releases as $release) {
                $published = $this->date(is_array($release) ? ($release['published_at'] ?? null) : null);

                if ($published === null) {
                    continue;
                }

                if ($published->lessThan($since)) {
                    $passed = true;

                    continue;
                }

                if ($this->isStableAppRelease($release)) {
                    $dates[] = $published->toDateString();
                }
            }

            if ($passed || count($releases) < self::PER_PAGE) {
                break;
            }
        }

        return $dates;
    }

    /**
     * @param  array<array-key, mixed>  $release
     */
    private function isStableAppRelease(array $release): bool
    {
        return ($release['draft'] ?? false) === false
            && ($release['prerelease'] ?? false) === false
            && is_string($release['tag_name'] ?? null)
            && preg_match('/^v\d+\.\d+\.\d+$/', $release['tag_name']) === 1;
    }

    /**
     * The contributor count, from the last page of a one-per-page listing.
     */
    private function contributors(): ?int
    {
        $response = $this->get('/contributors', ['per_page' => 1, 'anon' => 'false']);
        $list = $this->json($response);

        if ($response === null || $list === null) {
            return null;
        }

        if (preg_match('/[?&]page=(\d+)>;\s*rel="last"/', (string) $response->header('Link'), $matches) === 1) {
            return (int) $matches[1];
        }

        return count($list);
    }

    /**
     * @param  array<string, int|string>  $query
     */
    private function get(string $path, array $query): ?Response
    {
        try {
            return Http::timeout(self::TIMEOUT_SECONDS)
                ->withHeaders(['Accept' => 'application/vnd.github+json', 'X-GitHub-Api-Version' => '2022-11-28'])
                ->get('https://api.github.com/repos/' . config('services.github.repo') . $path, $query);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @return list<mixed>|null
     */
    private function json(?Response $response): ?array
    {
        $body = $response !== null && $response->ok() ? $response->json() : null;

        return is_array($body) && array_is_list($body) ? $body : null;
    }

    private function date(mixed $timestamp): ?CarbonImmutable
    {
        if (! is_string($timestamp) || $timestamp === '') {
            return null;
        }

        try {
            return CarbonImmutable::parse($timestamp)->utc();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @return Stored|null
     */
    private function stored(): ?array
    {
        try {
            $raw = Storage::disk(self::DISK)->get(self::FILE);
        } catch (\Throwable) {
            return null;
        }

        $value = is_string($raw) ? json_decode($raw, true) : null;

        if (! is_array($value) || ! is_array($value['releases'] ?? null)) {
            return null;
        }

        $releases = array_values(array_filter(
            $value['releases'],
            static fn(mixed $date): bool => is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1,
        ));
        $contributors = $value['contributors'] ?? null;

        return [
            'releases' => $releases,
            'contributors' => is_int($contributors) && $contributors > 0 ? $contributors : null,
        ];
    }
}
