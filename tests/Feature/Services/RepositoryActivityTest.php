<?php

use App\Services\GitHub\RepositoryActivity;
use Carbon\CarbonImmutable;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

const ACTIVITY_RELEASES = 'api.github.com/repos/TableProApp/TablePro/releases*';

const ACTIVITY_CONTRIBUTORS = 'api.github.com/repos/TableProApp/TablePro/contributors*';

function activityRelease(string $tag, string $publishedAt, bool $prerelease = false, bool $draft = false): array
{
    return ['tag_name' => $tag, 'published_at' => $publishedAt, 'prerelease' => $prerelease, 'draft' => $draft];
}

function activityNow(): CarbonImmutable
{
    return CarbonImmutable::parse('2026-11-30T12:00:00Z');
}

function activityContributors(int $last): \GuzzleHttp\Promise\PromiseInterface
{
    return Http::response([['login' => 'someone']], 200, [
        'Link' => '<https://api.github.com/repositories/1/contributors?per_page=1&anon=false&page=2>; rel="next", '
            . "<https://api.github.com/repositories/1/contributors?per_page=1&anon=false&page={$last}>; rel=\"last\"",
    ]);
}

beforeEach(function (): void {
    Storage::fake(RepositoryActivity::DISK);
});

it('counts the stable app releases of the last 90 days and the contributors, and reads them back', function (): void {
    $full = array_fill(0, 98, activityRelease('v0.89.0-beta.3', '2026-11-29T16:02:12Z', prerelease: true));

    Http::fake([
        ACTIVITY_CONTRIBUTORS => activityContributors(64),
        ACTIVITY_RELEASES => Http::sequence()
            ->push([activityRelease('v0.88.0', '2026-11-24T04:24:44Z'), activityRelease('libs-7', '2026-11-19T06:25:55Z'), ...$full])
            ->push([
                activityRelease('linux-v0.1.0-beta.5', '2026-11-18T05:11:06Z', prerelease: true),
                activityRelease('v0.87.0', '2026-11-17T15:48:05Z'),
                activityRelease('v0.86.1', '2026-11-12T00:00:00Z', draft: true),
                activityRelease('plugin-etcd-v1.0.25', '2026-11-10T00:00:00Z'),
                activityRelease('v0.83.1', '2026-09-02T00:00:00Z'),
                activityRelease('v0.60.0', '2026-08-30T00:00:00Z'),
            ]),
    ]);

    expect(app(RepositoryActivity::class)->refresh(activityNow()))->toBe(['stableReleases' => 3, 'contributors' => 64])
        ->and(app(RepositoryActivity::class)->current(activityNow()))->toBe(['stableReleases' => 3, 'contributors' => 64]);

    // The second page passed the window, so there is no third.
    Http::assertSentCount(3);
    Http::assertSent(fn(Request $request): bool => str_contains($request->url(), '/releases?per_page=100&page=2'));
});

it('lets a release leave the window when the stored copy grows old', function (): void {
    Storage::disk(RepositoryActivity::DISK)->put(RepositoryActivity::FILE, json_encode(['releases' => ['2026-11-24', '2026-09-02'], 'contributors' => 64]));

    expect(app(RepositoryActivity::class)->current(activityNow()))->toBe(['stableReleases' => 2, 'contributors' => 64])
        ->and(app(RepositoryActivity::class)->current(activityNow()->addDays(10)))->toBe(['stableReleases' => 1, 'contributors' => 64]);
});

it('stops paging at the cap', function (): void {
    Http::fake([
        ACTIVITY_CONTRIBUTORS => activityContributors(64),
        ACTIVITY_RELEASES => Http::response(array_fill(0, 100, activityRelease('v0.88.0', '2026-11-24T04:24:44Z'))),
    ]);

    expect(app(RepositoryActivity::class)->refresh(activityNow())['stableReleases'])->toBe(100 * RepositoryActivity::MAX_PAGES);

    Http::assertSentCount(RepositoryActivity::MAX_PAGES + 1);
});

it('keeps the last stored copy when the releases do not answer', function (Closure $fake): void {
    Storage::disk(RepositoryActivity::DISK)->put(RepositoryActivity::FILE, json_encode(['releases' => ['2026-11-24'], 'contributors' => 60]));
    $fake();

    expect(app(RepositoryActivity::class)->refresh(activityNow()))->toBeNull()
        ->and(app(RepositoryActivity::class)->current(activityNow()))->toBe(['stableReleases' => 1, 'contributors' => 60]);
})->with([
    'rate limited' => [fn() => Http::fake([ACTIVITY_RELEASES => Http::response(['message' => 'API rate limit exceeded'], 403)])],
    'server error' => [fn() => Http::fake([ACTIVITY_RELEASES => Http::response('', 502)])],
    'not a list' => [fn() => Http::fake([ACTIVITY_RELEASES => Http::response(['id' => 1])])],
    'no connection' => [fn() => Http::fake(fn() => throw new ConnectionException('timed out'))],
]);

it('keeps the last contributor count when only the contributors fail', function (): void {
    Storage::disk(RepositoryActivity::DISK)->put(RepositoryActivity::FILE, json_encode(['releases' => [], 'contributors' => 60]));
    Http::fake([
        ACTIVITY_CONTRIBUTORS => Http::response('', 502),
        ACTIVITY_RELEASES => Http::response([activityRelease('v0.88.0', '2026-11-24T04:24:44Z')]),
    ]);

    expect(app(RepositoryActivity::class)->refresh(activityNow()))->toBe(['stableReleases' => 1, 'contributors' => 60]);
});

it('counts a short contributor list without a Link header', function (): void {
    Http::fake([
        ACTIVITY_CONTRIBUTORS => Http::response([['login' => 'only-one']]),
        ACTIVITY_RELEASES => Http::response([]),
    ]);

    expect(app(RepositoryActivity::class)->refresh(activityNow()))->toBe(['stableReleases' => 0, 'contributors' => 1]);
});

it('has nothing before the first refresh, or when the stored copy is unreadable', function (?string $stored): void {
    if ($stored !== null) {
        Storage::disk(RepositoryActivity::DISK)->put(RepositoryActivity::FILE, $stored);
    }

    expect(app(RepositoryActivity::class)->current(activityNow()))->toBeNull();
})->with([
    'nothing stored' => [null],
    'truncated' => ['{"'],
    'no releases' => ['{"contributors": 64}'],
]);

it('refreshes every six hours', function (): void {
    $events = collect(app(Schedule::class)->events())
        ->filter(fn(Event $event): bool => str_contains((string) $event->command, 'activity:refresh'));

    expect($events)->toHaveCount(1)
        ->and($events->first()->expression)->toBe('0 */6 * * *');
});

it('reports what the refresh found, and fails when GitHub did not answer', function (): void {
    Http::fake([
        ACTIVITY_CONTRIBUTORS => activityContributors(64),
        ACTIVITY_RELEASES => Http::sequence()->push([activityRelease('v0.88.0', now('UTC')->subDay()->toIso8601String())])->push('', 502),
    ]);

    $this->artisan('activity:refresh')->expectsOutputToContain('Stable releases in the last 90 days: 1. Contributors: 64.')->assertSuccessful();
    $this->artisan('activity:refresh')->expectsOutputToContain('GitHub did not answer')->assertFailed();

    expect(app(RepositoryActivity::class)->current())->toBe(['stableReleases' => 1, 'contributors' => 64]);
});
