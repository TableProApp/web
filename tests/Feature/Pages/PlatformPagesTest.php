<?php

use App\Http\Controllers\PlatformController;
use App\Services\Releases\PlatformCatalog;
use App\Support\Localization\Locales;
use App\Support\Localization\LocalizedUrl;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;

const PLATFORM_PAGE_IDS = ['mac', 'windows', 'linux'];

beforeEach(function (): void {
    Http::fake(['api.github.com/*' => Http::response([], 500)]);
});

function platformPageContent(string $id, string $locale = 'en'): array
{
    return json_decode(File::get(resource_path("data/content/{$locale}/{$id}.json")), true, 512, JSON_THROW_ON_ERROR);
}

function platformPageEngines(string $id): array
{
    $engines = collect(json_decode(File::get(resource_path('data/engines.json')), true, 512, JSON_THROW_ON_ERROR))->where('state', 'published');

    $opened = match ($id) {
        'windows' => $engines->where('windows.support', 'supported'),
        'linux' => $engines->where('linux.support', 'tested'),
        default => $engines->where('featured', true),
    };

    return $opened->pluck('id')->values()->all();
}

it('names exactly the engines the app opens', function (string $id): void {
    get("/{$id}")->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->component('Platform')
        ->where('engines', fn($engines): bool => collect($engines)->pluck('id')->all() === platformPageEngines($id)));

    expect(platformPageEngines($id))->not->toBeEmpty();
})->with(PLATFORM_PAGE_IDS);

it('links the rest of the engines only where the list is short', function (): void {
    expect(platformPageContent('mac')['databases'])->toHaveKey('more')
        ->and(platformPageContent('windows')['databases'])->not->toHaveKey('more')
        ->and(platformPageContent('linux')['databases'])->not->toHaveKey('more');
});

it('sends Windows readers to the Microsoft Store and the others to the download page', function (): void {
    get('/windows')->assertInertia(fn(AssertableInertia $page) => $page
        ->where('platform.storeUrl', fn(string $url): bool => str_starts_with($url, 'https://apps.microsoft.com/') && str_ends_with($url, '?cid=' . PlatformController::STORE_CAMPAIGN)));

    foreach (['mac', 'linux'] as $id) {
        get("/{$id}")->assertInertia(fn(AssertableInertia $page) => $page->where('platform.storeUrl', null));
    }
});

it('answers 404 while the platform is not released', function (string $id): void {
    $catalog = Mockery::mock(app(PlatformCatalog::class))->makePartial();
    $catalog->shouldReceive('isReleased')->with($id)->andReturnFalse();
    app()->instance(PlatformCatalog::class, $catalog);

    get("/{$id}")->assertNotFound();
})->with(PLATFORM_PAGE_IDS);

it('has one link per platform page, in the site\'s order', function (): void {
    $platforms = json_decode(File::get(resource_path('data/platforms.json')), true, 512, JSON_THROW_ON_ERROR)['platforms'];

    expect(array_column($platforms, 'page'))->toBe(['/mac', '/windows', '/linux', '/ios']);
});

it('keeps the shape, tokens and markup of the English page in every language', function (string $id, string $locale): void {
    $flatten = fn(array $content): array => Arr::dot($content);
    $marks = function (string $text): array {
        preg_match_all('/\{[A-Za-z]+\}|<\/?(?:code|kbd|ui)>|(?<=<code>)[^<]+|(?<=<kbd>)[^<]+/', $text, $matches);
        sort($matches[0]);

        return $matches[0];
    };
    $english = $flatten(platformPageContent($id));
    $translated = $flatten(platformPageContent($id, $locale));

    expect(array_keys($translated))->toBe(array_keys($english));

    foreach ($english as $key => $value) {
        expect($marks((string) $translated[$key]))->toBe($marks((string) $value), "{$locale}/{$id}: {$key}");

        if (preg_match('/(^|\.)(id|docs|href|asset|paid\.\d+)$/', $key) === 1) {
            expect($translated[$key])->toBe($value, "{$locale}/{$id}: {$key}");
        }
    }

    get(LocalizedUrl::path("/{$id}", $locale))->assertOk();
})->with(PLATFORM_PAGE_IDS)->with(fn(): array => array_values(array_diff(Locales::codes(), ['en'])));

it('points every internal link at a page that answers', function (string $id): void {
    $content = platformPageContent($id);

    foreach ([...$content['bands'], ...$content['more']] as $part) {
        foreach ($part['links'] ?? [] as $link) {
            get(strtok($link['href'], '#'))->assertOk();
        }
    }
})->with(PLATFORM_PAGE_IDS);

it('renders the engines, every band and the store link', function (string $id): void {
    requireSsr();
    $html = (string) get("/{$id}")->assertOk()->getContent();

    foreach (['databases', 'more', 'get', ...array_column(platformPageContent($id)['bands'], 'id')] as $section) {
        expect($html)->toContain("id=\"{$section}\"");
    }

    expect($html)->toContain('href="/linux"')
        ->and($html)->toContain($id === 'windows' ? 'https://apps.microsoft.com/' : "href=\"/download#{$id}\"");
})->with(PLATFORM_PAGE_IDS)->group('ssr');
