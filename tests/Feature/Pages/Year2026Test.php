<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;
use function Pest\Laravel\withoutVite;

function year2026Data(string $file): array
{
    return json_decode(File::get(resource_path("data/{$file}")), true, 512, JSON_THROW_ON_ERROR);
}

beforeEach(function (): void {
    withoutVite();
});

it('renders the year in review from local data, asking GitHub for nothing', function (): void {
    Http::fake(['api.github.com/*' => Http::response([], 500), 'github.com/*' => Http::response([], 500)]);

    $engines = collect(year2026Data('engines.json'))
        ->filter(fn(array $engine): bool => ($engine['state'] ?? null) === 'published'
            && is_string($engine['name'] ?? null)
            && is_string($engine['category'] ?? null))
        ->count();

    get('/2026')->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->component('Year2026')
        ->where('stats.releases.stable', 89)
        ->where('engines', fn($list): bool => count($list) === $engines));

    Http::assertNotSent(fn(Request $request): bool => str_contains($request->url(), 'github'));
});

it('reads platform statuses from platforms.json and lists the released ones by date, before the roadmap', function (): void {
    $statuses = collect(year2026Data('platforms.json')['platforms'])->pluck('status', 'id');
    $rows = null;

    get('/2026')->assertOk()->assertInertia(function (AssertableInertia $page) use (&$rows): void {
        $rows = collect($page->toArray()['props']['platforms']);
    });

    $released = $rows->where('status', 'released');

    expect($released->pluck('status', 'id')->all())->toBe($released->mapWithKeys(fn(array $row): array => [$row['id'] => $statuses[$row['id']]])->all())
        ->and($rows->pluck('id')->all())->toBe(['mac', 'ios', 'linux', 'windows', 'android'])
        ->and($released->pluck('date')->all())->toBe($released->pluck('date')->sort()->values()->all())
        ->and($rows->firstWhere('id', 'windows')['date'])->toBe('2026-12-23');
});

it('is indexed', function (): void {
    get('/2026')->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->where('seo.robots', 'index, follow'));
});

it('renders in English only', function (): void {
    get('/vi/2026')->assertNotFound()->assertInertia(fn(AssertableInertia $page) => $page
        ->component('Error')
        ->where('suggestion.href', '/2026')
        ->where('suggestion.hreflang', 'en'));
});

it('labels the build figures and fleet queries as estimates, active installs as measured', function (): void {
    get('/2026')->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->where('content.build.estimateTag', 'estimate')
        ->where('content.users.roughTag', 'rough estimate')
        ->where('content.users.realTag', 'measured')
        ->where('stats.metrics.activeInstalls', 40000));
});
