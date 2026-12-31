<?php

use App\Http\Controllers\FeatureController;
use App\Http\Controllers\IosController;
use App\Services\Legal\LegalDocuments;
use App\Support\Assets\AssetManifest;
use App\Support\Localization\LocalizedUrl;
use App\Support\Pricing\Campaign;
use Dom\HTMLDocument;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;
use function Pest\Laravel\travelTo;

function staticPageData(string $file): array
{
    return json_decode((string) file_get_contents(resource_path("data/{$file}")), true, 512, JSON_THROW_ON_ERROR);
}

function staticPagePublishedEngines(): Illuminate\Support\Collection
{
    return collect(staticPageData('engines.json'))->where('state', 'published')->values();
}

it('renders every legal document with its slots filled, the same slots as English', function (string $locale): void {
    $documents = app(LegalDocuments::class);
    $translated = $locale === 'en' ? LegalDocuments::DOCUMENTS : array_diff(LegalDocuments::DOCUMENTS, LegalDocuments::ENGLISH_ONLY);

    foreach ($translated as $document) {
        $html = $documents->render($document, $locale)['html'];

        expect($documents->tokenNames($document, $locale))->toBe($documents->tokenNames($document, 'en'))
            ->and($html)->toContain('<h2 id="')
            ->not->toMatch('/\{[a-zA-Z]+\}/')
            ->not->toContain('**');
    }
})->with('locales');

it('formats the legal update date on the server, in the page language', function (string $path, string $pattern): void {
    get($path)->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->component('Privacy')
        ->where('document.updatedAtFormatted', fn(string $date): bool => preg_match($pattern, $date) === 1));
})->with([
    'English' => ['/privacy', '/^[A-Z][a-z]+ \d{1,2}, \d{4}$/'],
    'Vietnamese' => ['/vi/privacy', '/^\d{1,2} tháng \d{1,2} năm \d{4}$/u'],
]);

it('server-renders the cookie settings control in place of its marker', function (string $path): void {
    $markup = (string) preg_replace('#<script data-page="app" type="application/json">.*?</script>#s', '', ssrHtml($path));
    $start = strpos($markup, 'id="cookies"');

    expect($start)->toBeInt()
        ->and(substr($markup, $start, strpos($markup, '<h2', $start) - $start))->toContain('<button type="button"')
        ->and($markup)->not->toContain('<cookie-settings>');
})->with(['/privacy', '/vi/privacy'])->group('ssr');

it('renders the brand guidelines in English only, with the logo files in place', function (): void {
    get('/brand')->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->component('Brand')
        ->where('document.html', fn(string $html): bool => str_contains($html, LegalDocuments::BRAND_ASSETS_MARKER)
            && ! str_contains($html, '<p>' . LegalDocuments::BRAND_ASSETS_MARKER)));

    get('/vi/brand')->assertNotFound()->assertInertia(fn(AssertableInertia $page) => $page
        ->component('Error')
        ->where('suggestion.href', '/brand')
        ->where('suggestion.hreflang', 'en'));
});

it('names the iPhone engines from platforms.json, asking GitHub for nothing', function (string $path, string $prop): void {
    Http::fake(['api.github.com/*' => Http::response([], 500), 'github.com/*' => Http::response([], 500)]);

    $engines = staticPagePublishedEngines()->keyBy('id');
    $ios = collect(staticPageData('platforms.json')['platforms'])->firstWhere('id', 'ios');
    $picker = collect($ios['iosEngines'])->map(fn(string $id): string => $engines[$id]['name'])->all();
    $syncedOnly = $engines->filter(fn(array $engine): bool => $engine['ios']['openable'] && ! $engine['ios']['inPicker'])->pluck('name')->values()->all();

    get($path)->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->where("{$prop}.picker", fn($names): bool => collect($names)->map(fn($engine) => is_array($engine) ? $engine['name'] : $engine)->all() === $picker)
        ->where("{$prop}.syncedOnly", fn($names): bool => collect($names)->map(fn($engine) => is_array($engine) ? $engine['name'] : $engine)->all() === $syncedOnly));

    Http::assertNotSent(fn(Request $request): bool => str_contains($request->url(), 'github'));
})->with([
    'iPhone and iPad' => ['/ios', 'engines'],
]);

it('preloads the LCP image only once it is supplied', function (string $path, Closure $descriptor): void {
    get($path)->assertOk()->assertInertia(fn(AssertableInertia $page) => $page->where('lcpAsset', $descriptor(app(AssetManifest::class))));
})->with([
    'home' => ['/', fn(AssetManifest $assets): ?array => $assets->lcpDescriptor('home-hero-mac', 'en')],
    'Mac' => ['/mac', fn(AssetManifest $assets): ?array => $assets->lcpDescriptor('mac-home-data-editing', 'en', priority: true, sizes: FeatureController::HERO_SIZES)],
    'iPhone and iPad' => ['/ios', fn(AssetManifest $assets): ?array => $assets->lcpDescriptor('ios-hero-ipad', 'en', priority: true, sizes: IosController::HERO_SIZES, media: AssetManifest::WIDE_MEDIA)],
]);

it('sends the homepage every published engine once, with its name, page and featured flag', function (string $locale): void {
    get(LocalizedUrl::path('/', $locale))->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->where('engines', fn($engines): bool => collect($engines)->pluck('id')->all() === staticPagePublishedEngines()->pluck('id')->all())
        ->where('engines.0', fn($engine): bool => array_keys(collect($engine)->all()) === ['id', 'name', 'path', 'featured'])
        ->missing('categories')
        ->missing('iosEngines'));
})->with(['en', 'vi']);

it('sends the homepage every quote, the featured ones first and then the reader\'s language', function (): void {
    get('/ja')->assertOk()->assertInertia(fn(AssertableInertia $page) => $page
        ->has('testimonials', count(staticPageData('testimonials.json')['quotes']))
        ->where('testimonials.0.featured', true)
        ->where('testimonials.3.featured', false)
        ->where('testimonials.3.lang', 'ja')
        ->where('testimonials.3.translation', null));
});

it('sends the pricing page each paid feature\'s lines, the featured engines and the paid clients\' comparisons', function (string $locale): void {
    $engines = staticPagePublishedEngines()->where('featured', true)->pluck('name')->values()->all();
    $comparisons = collect(staticPageData('comparisons.json')['products'])
        ->filter(fn(array $product): bool => $product['slug'] !== null && collect($product['prices'])->contains(fn(array $price): bool => $price['amount'] > 0))
        ->map(fn(array $product): string => '/compare/' . $product['slug'])
        ->values()
        ->all();

    $page = get(LocalizedUrl::path('/pricing', $locale))->assertOk()->viewData('page');

    expect($page['props']['featuredEngines'])->toBe($engines)
        ->and(array_column($page['props']['comparisons'], 'path'))->toBe($comparisons);

    foreach (array_column(staticPageData('paid-features.json'), 'id') as $id) {
        expect($page['props']['paidFeatures'][$id]['detail'] ?? null)->toBeString()->not->toBe('')
            ->and($page['props']['paidFeatures'][$id]['lapse'] ?? null)->toBeString()->not->toBe('');
    }
})->with('locales');

// The server never asks GET /v2/pricing, so its HTML is the closed state the page keeps until the answer opens it. Until
// then the FAQ's education id lands on its Pricing band, as #cost does since that question moved to /pricing.
it('server-renders neither the education section nor its FAQ question', function (string $locale): void {
    $pricing = HTMLDocument::createFromString(ssrHtml(LocalizedUrl::path('/pricing', $locale)), LIBXML_NOERROR);
    $faq = HTMLDocument::createFromString(ssrHtml(LocalizedUrl::path('/faq', $locale)), LIBXML_NOERROR);

    expect($pricing->getElementById('at-work'))->not->toBeNull()
        ->and($pricing->getElementById('education'))->toBeNull()
        ->and($faq->getElementById('cost')?->closest('section')?->getAttribute('id'))->toBe('pricing')
        ->and($faq->getElementById('students-teachers')?->tagName)->toBe('SPAN')
        ->and($faq->getElementById('students-teachers')?->closest('section')?->getAttribute('id'))->toBe('pricing');
})->with(['en', 'vi'])->group('ssr');

// Pricing promises a one-time license every update; the terms are what makes that binding.
it('says what a one-time license includes on Pricing, and grants it in the terms', function (string $locale): void {
    $question = data_get(staticPageData("content/{$locale}/pricing.json"), 'faq.groups.license.items.one-time');
    $terms = (string) file_get_contents(resource_path("data/legal/{$locale}/terms.md"));
    preg_match('/^## .*\{#updates\}\n\n(.*?)\n\n/ms', $terms, $updates);

    expect($question['answer'] ?? '')->toContain('<terms>')
        ->and($updates[1] ?? '')->toContain('](#license)');
})->with('locales');

// A released app the documents leave out has no stated data practice and no license terms.
it('covers the Windows app in the privacy policy and the terms', function (string $locale): void {
    $privacy = (string) file_get_contents(resource_path("data/legal/{$locale}/privacy.md"));
    $terms = (string) file_get_contents(resource_path("data/legal/{$locale}/terms.md"));

    expect($privacy)->toContain('### Windows {#windows-app}')
        ->toContain('{#windows-usage-data}')
        ->and(preg_match_all('/^\\| Windows [^|]*0\\.1\\.1[^|]*\\|/m', $privacy))->toBe(2)
        ->and($privacy)
        ->toContain('| [Microsoft](https://privacy.microsoft.com/privacystatement) |')
        ->and(preg_match_all('/Mac[^\\n]{0,40}Windows[^\\n]{0,40}Linux/u', $terms))->toBeGreaterThanOrEqual(6)
        ->and($terms)->toContain('Microsoft Store');
})->with('locales');

// A shared link is readable by us and by whoever holds it, and part of it outlives a revoke.
it('covers shared links in the privacy policy, with how long they are kept', function (string $locale): void {
    $privacy = (string) file_get_contents(resource_path("data/legal/{$locale}/privacy.md"));
    preg_match('/^## [^\n]*\{#summary\}\n\n(.*?)\n\n/ms', $privacy, $summary);
    preg_match('/^### ([^\n]+) \{#shared-links\}\n\n(.*?)(?=^### )/ms', $privacy, $section);
    preg_match('/^\| ' . preg_quote($section[1] ?? '-', '/') . ' \|[^|]+\|$/mu', $privacy, $retention);

    expect($summary[1] ?? '')->toContain('](#shared-links)')
        ->and($section[2] ?? '')->toContain('SQL')->toContain('**Report this link**')->toContain('](#retention)')
        ->and($retention[0] ?? '')->toMatch('/\b7\D.*\D7\D.*\D180\D/su');
})->with('locales');

// The sections these anchors named became questions of one FAQ; sites and posts still link them.
it('keeps every pricing anchor other pages link to, and states each cycle\'s price', function (string $locale): void {
    // A running sale prints its own prices in the plans.
    travelTo(Campaign::current()?->endsAt ?? now());

    $html = ssrHtml(LocalizedUrl::path('/pricing', $locale));
    $pricing = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $prices = staticPageData('pricing.json')['tiers'];

    foreach (['plans', 'features', 'faq', 'license', 'one-time', 'billing', 'refunds', 'team', 'at-work', 'open-source'] as $id) {
        expect($pricing->getElementById($id))->not->toBeNull("#{$id} is gone from /pricing");
    }

    expect($pricing->getElementById('refunds')->tagName)->toBe('DETAILS')
        ->and($html)->not->toContain('new-prices-2026');

    foreach ([$prices['starter']['prices']['monthly'], $prices['starter']['prices']['yearly'], $prices['starter']['prices']['lifetime'], $prices['team']['prices']['monthly']] as $amount) {
        expect($pricing->getElementById('plans')->textContent)->toContain(str_replace('.', $locale === 'en' ? '.' : ',', (string) $amount));
    }
})->with(['en', 'vi'])->group('ssr');

it('lists the engines whose driver ships with the Mac app from engines.json on the FAQ', function (): void {
    $bundled = staticPagePublishedEngines()->where('distribution', 'bundled')->pluck('name')->values()->all();

    get('/faq')->assertOk()->assertInertia(fn(AssertableInertia $page) => $page->where('facts.bundledEngines', $bundled));
});

it('names every app language platforms.json lists, in every locale', function (string $locale): void {
    $tags = collect(staticPageData('platforms.json')['platforms'])->flatMap(fn(array $platform): array => $platform['appLanguages'] ?? [])->unique();

    expect($tags)->not->toBeEmpty();

    foreach (["content/{$locale}/faq.json" => ['languages'], "content/{$locale}/compare/index.json" => ['labels', 'languages']] as $file => $path) {
        $names = data_get(staticPageData($file), implode('.', $path));

        foreach ($tags as $tag) {
            expect($names)->toHaveKey($tag);
        }
    }
})->with('locales');

// One link per answer, and /download leads with the reader's own machine.
it('sends the FAQ\'s Windows and Linux answer to the download page, and names the Microsoft Store', function (string $locale): void {
    $answer = collect(data_get(staticPageData("content/{$locale}/faq.json"), 'groups.*.items.*'))->firstWhere('id', 'windows-linux')['answer'] ?? null;

    expect(implode(' ', (array) $answer))->toContain('<download>', 'Microsoft Store', '{windowsRequirement}', '{linuxDistributions}');
})->with('locales');

it('server-renders the FAQ\'s Windows and Linux answer with its link and requirement', function (string $locale): void {
    $faq = HTMLDocument::createFromString(ssrHtml(LocalizedUrl::path('/faq', $locale)), LIBXML_NOERROR);
    $answer = $faq->getElementById('windows-linux');

    expect($answer->querySelector('a[href="' . LocalizedUrl::path('/download', $locale) . '"]'))->not->toBeNull()
        ->and($answer->textContent)->toContain('Windows 10');
})->with(['en', 'vi'])->group('ssr');

it('asks the FAQ’s platform questions Mac first, then Windows and Linux, then iPhone and iPad, and names each desktop app’s languages', function (string $locale): void {
    $platforms = collect(data_get(staticPageData("content/{$locale}/faq.json"), 'groups'))->firstWhere('id', 'platforms')['items'];
    $languages = implode(' ', (array) collect($platforms)->firstWhere('id', 'languages')['answer']);

    expect(array_slice(array_column($platforms, 'id'), 0, 3))->toBe(['mac-requirements', 'windows-linux', 'iphone-ipad'])
        ->and(strpos($languages, '{macLanguages}'))->toBeLessThan(strpos($languages, '{windowsLanguages}'))
        ->and(strpos($languages, '{windowsLanguages}'))->toBeLessThan(strpos($languages, '{linuxLanguages}'))
        ->and(strpos($languages, '{linuxLanguages}'))->toBeLessThan(strpos($languages, '{iosLanguages}'));
})->with('locales');

it('sends the FAQ the Linux app’s languages from platforms.json', function (): void {
    $linux = collect(staticPageData('platforms.json')['platforms'])->firstWhere('id', 'linux');

    get('/faq')->assertOk()->assertInertia(fn(AssertableInertia $page) => $page->where('platforms.linuxLanguages', $linux['appLanguages']));
});
