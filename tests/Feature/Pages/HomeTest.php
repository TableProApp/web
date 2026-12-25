<?php

use App\Support\Localization\LocalizedUrl;
use App\Support\Pricing\Campaign;

use function Pest\Laravel\get;
use function Pest\Laravel\travelTo;

function homeDocument(string $locale): Dom\HTMLDocument
{
    requireSsr();

    return Dom\HTMLDocument::createFromString((string) get(LocalizedUrl::path('/', $locale))->assertOk()->getContent(), LIBXML_NOERROR);
}

it('renders the sections in order, the sponsors third, under one h1', function (string $locale): void {
    // A live sale stays in the top bar and adds no section.
    travelTo(Campaign::current()?->startsAt ?? now());

    $document = homeDocument($locale);
    $sections = array_map(fn(Dom\Element $section): string => $section->id, iterator_to_array($document->querySelectorAll('main > section')));

    expect($document->querySelectorAll('h1'))->toHaveCount(1)
        ->and($document->querySelectorAll('main'))->toHaveCount(1)
        ->and($sections)->toBe(['top', 'databases', 'sponsors', 'features', 'testimonials', 'pricing', 'open-source']);
})->with(['en', 'vi'])->group('ssr');

it('keeps every id an old link to the homepage can name', function (): void {
    $document = homeDocument('en');

    foreach (['top', 'platforms', 'mobile', 'databases', 'sponsors', 'features', 'workflows', 'safety', 'compare', 'switch', 'ai', 'mcp', 'testimonials', 'pricing', 'license', 'open-source'] as $id) {
        expect($document->getElementById($id))->not->toBeNull("#{$id} is gone from the homepage");
    }
})->group('ssr');

it('shows every platform\'s app in the hero, as captures in their frames', function (): void {
    $hero = homeDocument('en')->getElementById('top');

    foreach (['home-hero-mac', 'home-hero-windows', 'home-hero-linux', 'home-hero-ipad', 'home-hero-iphone'] as $id) {
        expect($hero->querySelector("img[src*=\"/{$id}-\"]"))->not->toBeNull("{$id} is not in the hero");
    }
})->group('ssr');

it('offers the feature captures for every desktop platform, in the site\'s platform order', function (): void {
    $labels = [];

    foreach (homeDocument('en')->querySelectorAll('#features fieldset label') as $label) {
        $labels[] = trim($label->textContent);
    }

    expect($labels)->toBe(['Mac', 'Windows', 'Linux']);
})->group('ssr');

it('says what each plan includes, and leaves Enterprise and discount codes to /pricing', function (): void {
    $pricing = homeDocument('en')->getElementById('pricing');

    expect($pricing->textContent)->toContain('Compare & Sync', 'Team Library', 'SQL editor and data grid')
        ->and($pricing->textContent)->not->toContain('Enterprise')
        ->and($pricing->textContent)->not->toContain('Have a discount code?')
        ->and($pricing->querySelector('a[href="/pricing#features"]'))->not->toBeNull();
})->group('ssr');

it('names every released platform beside the closing download', function (): void {
    expect(homeDocument('en')->getElementById('open-source')->textContent)
        ->toContain('Available for Mac, Windows, Linux, iPhone and iPad.');
})->group('ssr');
