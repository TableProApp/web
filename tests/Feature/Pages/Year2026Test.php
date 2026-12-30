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

function year2026Props(): array
{
    $props = [];

    get('/2026')->assertOk()->assertInertia(function (AssertableInertia $page) use (&$props): void {
        $props = $page->component('Year2026')->toArray()['props'];
    });

    return $props;
}

beforeEach(function (): void {
    withoutVite();
});

it('renders from local data, asking GitHub for nothing', function (): void {
    Http::fake(['api.github.com/*' => Http::response([], 500), 'github.com/*' => Http::response([], 500)]);

    year2026Props();

    Http::assertNotSent(fn(Request $request): bool => str_contains($request->url(), 'github'));
});

it('rounds the numbers to two digits, downloads as installers plus updates', function (): void {
    $year = year2026Data('year-2026.json');
    $counts = [
        'computers' => $year['computers'],
        'downloads' => $year['downloads']['installers'] + $year['downloads']['updates'],
        'releases' => $year['releases']['stable'],
        'stars' => $year['github']['stars'],
        'pullRequests' => $year['github']['pullRequests'],
        'issues' => $year['github']['issuesClosed'],
    ];
    $numbers = year2026Props()['numbers'];

    foreach ($counts as $id => $count) {
        $shown = (int) str_replace(',', '', $numbers[$id]);

        expect(rtrim((string) $shown, '0'))->toMatch('/^\d{1,2}$/')
            ->and(abs($shown - $count) / $count)->toBeLessThanOrEqual(0.05);
    }
});

it('charts every stable release from the first month to December', function (): void {
    $year = year2026Data('year-2026.json');
    $months = collect(year2026Props()['releasesByMonth']);

    expect($months->sum('count'))->toBe($year['releases']['stable'])
        ->and($months->first()['month'])->toBe('2026-02')
        ->and($months->last()['month'])->toBe('2026-12');
});

it('lists the platforms in the order they came out', function (): void {
    $platforms = collect(year2026Props()['platforms']);

    expect($platforms->pluck('id')->all())->toBe(['mac', 'ios', 'linux', 'windows'])
        ->and($platforms->pluck('date')->all())->toBe($platforms->pluck('date')->sort()->values()->all());
});

it('links every highlight to its post, oldest first', function (): void {
    $items = year2026Data('content/en/year-2026.json')['shipped']['items'];
    $shipped = collect(year2026Props()['shipped']);

    expect($shipped)->toHaveCount(count($items))
        ->and($shipped->pluck('date')->all())->toBe($shipped->pluck('date')->sort()->values()->all());

    $shipped->pluck('url')->each(fn(string $url) => get($url)->assertOk());
});

it('names each database once, all of them published engines', function (): void {
    $published = collect(year2026Data('engines.json'))
        ->filter(fn(mixed $engine): bool => is_array($engine) && ($engine['state'] ?? null) === 'published')
        ->pluck('id');
    $recorded = collect(year2026Data('year-2026.json')['enginesByMonth'])->flatten();
    $shown = collect(year2026Props()['databases'])->pluck('engines')->flatten(1)->pluck('id');

    expect($recorded->duplicates()->all())->toBe([])
        ->and($recorded->diff($published)->all())->toBe([])
        ->and($shown->all())->toBe($recorded->all());
});

it('is indexed and has a card of its own', function (): void {
    get('/2026')->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->where('seo.robots', 'index, follow')
        ->where('seo.ogImage.url', fn(string $url): bool => str_contains($url, '/og/page/')));
});

it('renders in English only', function (): void {
    get('/vi/2026')->assertNotFound()->assertInertia(fn(AssertableInertia $page) => $page
        ->component('Error')
        ->where('suggestion.href', '/2026')
        ->where('suggestion.hreflang', 'en'));
});
