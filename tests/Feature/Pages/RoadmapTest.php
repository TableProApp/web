<?php

use App\Http\Controllers\RoadmapController;
use App\Services\GitHub\RepositoryActivity;
use App\Services\GitHub\StarCount;
use App\Services\Releases\MacRelease;
use App\Services\Releases\MacReleaseService;
use App\Support\Content\ContentRepository;
use App\Support\Content\Roadmap;
use App\Support\Localization\LocalizedUrl;
use App\Support\Seo\PageRegistry;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;
use function Pest\Laravel\withoutVite;

// The ids tablepro-cloud stores votes under. Renaming one orphans its votes, so a change here is a change there too.
const ROADMAP_ITEMS = [
    'now' => ['mac-speed', 'sync', 'linux-stable', 'windows'],
    'next' => ['team-everywhere', 'ios-app', 'data-insights', 'notebooks-and-jobs'],
    'later' => ['sql-navigation', 'object-dependencies', 'schema-version-control', 'server-logs', 'query-monitor', 'edit-without-primary-key', 'linux-windows-parity', 'new-engines'],
];

function roadmapContent(): array
{
    return json_decode(File::get(resource_path('data/content/en/roadmap.json')), true, 512, JSON_THROW_ON_ERROR);
}

function roadmapFacts(): array
{
    return json_decode(File::get(resource_path('data/facts.json')), true, 512, JSON_THROW_ON_ERROR);
}

beforeEach(function (): void {
    Storage::fake(RepositoryActivity::DISK);
    withoutVite();
});

it('keeps the item ids, columns and votes tablepro-cloud relies on', function (): void {
    $items = roadmapContent()['items'];

    foreach ($items as $item) {
        expect(Roadmap::wellFormed($item))->toBeTrue("{$item['id']} is malformed")
            ->and(array_keys($item))->toEqualCanonicalizing(['id', 'column', 'vote', 'title', 'body']);
    }

    $byColumn = [];

    foreach ($items as $item) {
        $byColumn[$item['column']][] = $item['id'];
    }

    expect($byColumn)->toBe(ROADMAP_ITEMS)
        ->and(app(Roadmap::class)->items())->toHaveCount(count($items));
});

it('renders and is indexed in English only', function (): void {
    $entry = app(PageRegistry::class)->find(Roadmap::ROUTE, []);

    expect($entry)->not->toBeNull()
        ->and($entry->renderLocales)->toBe(['en'])
        ->and($entry->indexableLocales)->toBe(['en'])
        ->and($entry->ogFamily)->toBe('page')
        ->and($entry->ogSlug)->toBe('roadmap');
});

it('answers 404 in every other language, even with a translated file', function (string $locale): void {
    get("/{$locale}/roadmap")->assertNotFound();

    $directory = sys_get_temp_dir() . '/roadmap-content-' . uniqid();
    File::copyDirectory(resource_path('data/content'), $directory);
    File::ensureDirectoryExists("{$directory}/{$locale}");
    File::copy(resource_path('data/content/en/roadmap.json'), "{$directory}/{$locale}/roadmap.json");
    app()->forgetInstance(PageRegistry::class);
    app()->instance(ContentRepository::class, new ContentRepository($directory));

    try {
        expect(app(PageRegistry::class)->find(Roadmap::ROUTE, [])->renderLocales)->toBe(['en']);
    } finally {
        File::deleteDirectory($directory);
    }
})->with(fn(): array => ['vi', 'de', 'ja', 'pt-BR']);

it('sends the copy, the items, the activity and the latest Mac release posts', function (): void {
    Http::fake();
    Storage::disk(RepositoryActivity::DISK)->put(RepositoryActivity::FILE, json_encode([
        'releases' => [now('UTC')->subDays(3)->toDateString(), now('UTC')->subDays(40)->toDateString(), now('UTC')->subDays(120)->toDateString()],
        'contributors' => 1234,
    ]));
    Storage::disk(StarCount::DISK)->put(StarCount::FILE, '6224');
    $tag = 'https://github.com/TableProApp/TablePro/releases/tag/v0.88.0';
    Cache::put(MacReleaseService::CACHE_KEY, (new MacRelease(
        version: '0.88.0',
        publishedAt: '2026-11-24',
        assets: [MacRelease::UNIVERSAL => ['name' => 'TablePro-0.88.0.dmg', 'url' => 'https://github.com/TableProApp/TablePro/releases/download/v0.88.0/TablePro-0.88.0.dmg', 'bytes' => null, 'sha256' => null]],
        releaseUrl: $tag,
        releasesUrl: 'https://github.com/TableProApp/TablePro/releases',
        source: MacRelease::SOURCE_GITHUB,
    ))->toArray(), MacReleaseService::FRESH_SECONDS);
    $usage = roadmapFacts()['usage'];

    get('/roadmap')->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->component('Roadmap')
        ->missing('content.items')
        ->where('content.promises.items', roadmapContent()['promises']['items'])
        ->where('items', app(Roadmap::class)->items())
        ->where('activity.releases', ['count' => 2, 'days' => 90])
        ->where('activity.latest', ['version' => '0.88.0', 'date' => '2026-11-24', 'dateFormatted' => 'November 24, 2026', 'url' => $tag])
        ->where('activity.stars', '6,224')
        ->where('activity.contributors', '1,234')
        ->where('activity.users.count', number_format($usage['monthlyUsers']))
        ->where('activity.users.date', $usage['verifiedAt'])
        ->has('shipped', RoadmapController::SHIPPED_POSTS)
        ->where('shipped.0.url', fn(string $url): bool => str_starts_with($url, '/blog/tablepro-'))
        ->where('shipped', fn($posts): bool => collect($posts)->pluck('date')->sortDesc()->values()->all() === collect($posts)->pluck('date')->all()));

    Http::assertNothingSent();
});

it('leaves out every number nothing has stored yet', function (): void {
    Http::fake();

    get('/roadmap')->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->where('activity.releases', null)
        ->where('activity.latest', null)
        ->where('activity.contributors', null)
        ->where('activity.stars', null));

    // The Mac release's own refresh may go out after the response, as on every page that shows it; the activity's never.
    Http::assertNotSent(fn($request): bool => preg_match('#^/repos/[^/]+/[^/]+/(releases|contributors)$#', (string) parse_url($request->url(), PHP_URL_PATH)) === 1);
});

it('lists only Mac release posts as shipped', function (): void {
    get('/roadmap')->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->where('shipped', fn($posts): bool => collect($posts)->every(fn(array $post): bool => preg_match('#^/blog/tablepro-\d+-\d+$#', $post['url']) === 1
            && str_starts_with((string) $post['notes'], 'https://github.com/TableProApp/TablePro/releases/tag/v'))));
});

it('names only the tokens Roadmap.tsx fills, and dates nothing it has not shipped', function (): void {
    $copy = roadmapContent();

    preg_match_all('/\{([A-Za-z]+)\}/', json_encode($copy, JSON_UNESCAPED_UNICODE), $tokens);

    expect(array_values(array_diff(array_unique($tokens[1]), ['license', 'days', 'version', 'date', 'count', 'title'])))->toBe([])
        ->and(json_encode($copy, JSON_UNESCAPED_UNICODE))->not->toMatch('/\b20\d\d\b|\b(January|February|March|April|May|June|July|August|September|October|November|December)\b|\bQ[1-4]\b|coming soon/i')
        ->and(json_encode($copy, JSON_UNESCAPED_UNICODE))->not->toContain('—');
});

it('gives every item its anchor and a vote link to the portal for the next and later columns', function (): void {
    $document = HTMLDocument::createFromString(ssrHtml('/roadmap'), LIBXML_NOERROR);

    foreach (ROADMAP_ITEMS as $column => $ids) {
        expect($document->getElementById($column))->not->toBeNull("#{$column} is missing");

        foreach ($ids as $id) {
            $item = $document->getElementById($id);
            $vote = $item?->querySelector('a[href^="https://account.tablepro.app/"]');

            expect($item)->not->toBeNull("#{$id} is missing");

            if ($column === 'now') {
                expect($vote)->toBeNull("#{$id} must not take votes");
            } else {
                expect($vote?->getAttribute('href'))->toBe("https://account.tablepro.app/roadmap?item={$id}&locale=en");
            }
        }
    }

    expect($document->querySelector('main')->textContent)->not->toMatch('/\{[A-Za-z]+\}/')
        ->and($document->querySelector('main')->textContent)->not->toMatch('/\d+ votes?\b/');
})->group('ssr');

it('is linked from the footer and from pricing, as the English page in other languages', function (string $prefix, string $selector): void {
    $document = HTMLDocument::createFromString(ssrHtml("{$prefix}/pricing"), LIBXML_NOERROR);

    expect($document->querySelector("footer {$selector}"))->not->toBeNull("{$prefix}/pricing's footer does not link the roadmap")
        ->and($document->querySelector("#faq {$selector}"))->not->toBeNull("{$prefix}/pricing does not link the roadmap");
})->with([
    'English' => ['', 'a[href="/roadmap"]'],
    'Vietnamese' => ['/vi', 'a[href="/roadmap"][hreflang="en"]'],
])->group('ssr');

it('serves the items as JSON from the same file, for the account portal only', function (): void {
    $response = get('/roadmap.json')->assertOk()->assertHeader('Content-Type', 'application/json');
    $expected = array_map(fn(array $item): array => [
        'id' => $item['id'],
        'title' => $item['title'],
        'column' => $item['column'],
        'vote' => $item['vote'],
        'url' => LocalizedUrl::route(Roadmap::ROUTE, [], 'en') . '#' . $item['id'],
    ], roadmapContent()['items']);

    expect($response->json())->toBe(['items' => $expected])
        ->and($response->headers->get('Access-Control-Allow-Origin'))->toBe(roadmapFacts()['links']['account'])
        ->and($response->headers->has('Access-Control-Allow-Credentials'))->toBeFalse()
        ->and($response->headers->getCookies())->toBe([])
        ->and($response->headers->get('Cache-Control'))->toContain('public');
});

it('follows the content file when it changes', function (): void {
    $directory = sys_get_temp_dir() . '/roadmap-feed-' . uniqid();
    $copy = roadmapContent();
    $copy['items'] = [
        ['id' => 'sync', 'column' => 'now', 'vote' => false, 'title' => 'TablePro Sync', 'body' => 'Body.'],
        ['id' => 'Bad Id', 'column' => 'now', 'vote' => false, 'title' => 'Left out', 'body' => 'Body.'],
        ['id' => 'voting-now', 'column' => 'now', 'vote' => true, 'title' => 'Left out', 'body' => 'Body.'],
    ];
    File::ensureDirectoryExists("{$directory}/en");
    File::put("{$directory}/en/roadmap.json", json_encode($copy));
    app()->instance(ContentRepository::class, new ContentRepository($directory));

    try {
        expect(get('/roadmap.json')->assertOk()->json())->toBe(['items' => [
            ['id' => 'sync', 'title' => 'TablePro Sync', 'column' => 'now', 'vote' => false, 'url' => LocalizedUrl::route(Roadmap::ROUTE, [], 'en') . '#sync'],
        ]]);
    } finally {
        File::deleteDirectory($directory);
    }
});

it('serves the JSON in English alone', function (): void {
    get('/vi/roadmap.json')->assertNotFound();
});
