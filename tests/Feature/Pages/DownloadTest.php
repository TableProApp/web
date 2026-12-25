<?php

use App\Services\Releases\PlatformCatalog;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;

beforeEach(function (): void {
    Cache::flush();
    Storage::fake('local');
    bindReleaseFixturePlatforms();
});

function downloadFakeRelease(?array $payload = null): void
{
    Http::fake([
        RELEASES_FAKE_GITHUB_LATEST => Http::response($payload ?? githubReleasePayload()),
        RELEASES_FAKE_APPCAST => Http::response(appcastXml()),
    ]);

    Artisan::call('release:refresh');
}

function downloadLinuxRecord(): array
{
    $linux = collect(json_decode((string) file_get_contents(resource_path('data/platforms.json')), true)['platforms'])->firstWhere('id', 'linux');

    return [...$linux, 'status' => 'released'];
}

function downloadReleaseLinux(): array
{
    $linux = downloadLinuxRecord();
    bindReleaseFixturePlatforms(['linux' => $linux]);

    return $linux;
}

function downloadWindowsRecord(array $release = []): array
{
    $windows = collect(json_decode((string) file_get_contents(resource_path('data/platforms.json')), true)['platforms'])->firstWhere('id', 'windows');

    return [...$windows, 'status' => 'released', ...$release];
}

function downloadReleaseWindows(array $release = []): array
{
    $windows = downloadWindowsRecord($release);
    bindReleaseFixturePlatforms(['windows' => $windows]);

    return $windows;
}

// Every desktop platform released at once; each helper alone binds a fixture with only its own.
function downloadReleaseDesktops(): void
{
    bindReleaseFixturePlatforms(['windows' => downloadWindowsRecord(), 'linux' => downloadLinuxRecord()]);
}

function downloadDocument(string $path = '/download'): Dom\HTMLDocument
{
    requireSsr();

    return Dom\HTMLDocument::createFromString((string) get($path)->assertOk()->getContent(), LIBXML_NOERROR);
}

function downloadText(?Dom\Element $element): string
{
    return trim((string) preg_replace('/\s+/u', ' ', (string) $element?->textContent));
}

function downloadJsonLdIds(Dom\HTMLDocument $document): array
{
    $ids = [];

    foreach ($document->querySelectorAll('script[type="application/ld+json"]') as $script) {
        $data = json_decode((string) $script->textContent, true, 512, JSON_THROW_ON_ERROR);

        foreach ($data['@graph'] ?? [$data] as $node) {
            $ids[] = (string) ($node['@id'] ?? '');
        }
    }

    return $ids;
}

// The hero's variants for one machine: what that reader sees once app.css applies the head script's class.
function downloadHeroFor(Dom\HTMLDocument $document, string $device): array
{
    $shown = fn(string $selector): array => array_values(array_filter(
        iterator_to_array($document->querySelectorAll("#top {$selector} > [data-device]")),
        fn(Dom\Element $variant): bool => in_array($device, explode(' ', (string) $variant->getAttribute('data-device')), true),
    ));

    return ['title' => $shown('h1'), 'lead' => $shown('h1 + p'), 'action' => $shown('h1 + p + div')];
}

it('renders the stored release with a DMG per architecture, named by major and minor', function (): void {
    downloadFakeRelease();

    get('/download')
        ->assertOk()
        ->assertInertia(fn(AssertableInertia $page) => $page
            ->component('Download')
            ->where('release.source', 'github')
            ->where('release.version', '0.77.0')
            ->where('release.shortVersion', '0.77')
            ->where('release.publishedAtFormatted', 'October 2, 2026')
            ->where('release.assets.arm64.name', 'TablePro-0.77.0-arm64.dmg')
            ->where('release.assets.arm64.url', 'https://github.com/TableProApp/TablePro/releases/download/v0.77.0/TablePro-0.77.0-arm64.dmg')
            ->where('release.assets.x86_64.name', 'TablePro-0.77.0-x86_64.dmg')
            ->where('release.assets.x86_64.url', 'https://github.com/TableProApp/TablePro/releases/download/v0.77.0/TablePro-0.77.0-x86_64.dmg')
            ->missing('release.assets.universal')
            ->where('mac.homebrewCommand', 'brew install --cask tablepro')
            ->where('ios.shortVersion', '1.0')
            ->where('ios.publishedAtFormatted', 'September 22, 2026'));
});

it('offers the universal DMG alone for a release that carries none per architecture', function (): void {
    downloadFakeRelease(githubUniversalReleasePayload());

    get('/download')
        ->assertOk()
        ->assertInertia(fn(AssertableInertia $page) => $page
            ->where('release.version', '0.77.0')
            ->where('release.assets.universal.name', 'TablePro-0.77.0.dmg')
            ->where('release.assets.universal.url', 'https://github.com/TableProApp/TablePro/releases/download/v0.77.0/TablePro-0.77.0.dmg')
            ->missing('release.assets.arm64')
            ->missing('release.assets.x86_64'));
});

it('answers without waiting on GitHub when nothing is stored, and the next page has the release', function (): void {
    Http::fake([
        RELEASES_FAKE_GITHUB_LATEST => Http::response(githubReleasePayload()),
        RELEASES_FAKE_APPCAST => Http::response(appcastXml()),
    ]);

    get('/download')->assertInertia(fn(AssertableInertia $page) => $page->where('release.source', 'unavailable'));
    get('/vi/download')->assertInertia(fn(AssertableInertia $page) => $page->where('release.version', '0.77.0'));

    expect(Http::recorded(fn(Request $request): bool => str_contains($request->url(), 'api.github.com')))->toHaveCount(1);
});

it('falls back to the latest-release page, with no version, when no source answers', function (): void {
    Http::fake([
        RELEASES_FAKE_GITHUB_LATEST => Http::response('', 500),
        RELEASES_FAKE_APPCAST => Http::response('', 500),
    ]);

    get('/download')
        ->assertOk()
        ->assertInertia(fn(AssertableInertia $page) => $page
            ->where('release.source', 'unavailable')
            ->where('release.version', null)
            ->where('release.shortVersion', null)
            ->where('release.assets', [])
            ->where('release.releaseUrl', 'https://github.com/TableProApp/TablePro/releases/latest'));
});

it('lists a platform as unreleased until it ships', function (): void {
    bindReleaseFixturePlatforms(['ios.status' => 'prototype']);
    downloadFakeRelease();

    get('/download')->assertInertia(fn(AssertableInertia $page) => $page
        ->where('ios', null)
        ->where('unreleased', fn($platforms): bool => in_array('ios', $platforms->all(), true)));
});

it('names the featured, published engines from engines.json', function (): void {
    downloadFakeRelease();

    $expected = collect(json_decode((string) file_get_contents(resource_path('data/engines.json')), true))
        ->filter(fn(array $engine): bool => ($engine['featured'] ?? false) === true && ($engine['state'] ?? null) === 'published')
        ->pluck('name')
        ->values()
        ->all();

    get('/download')->assertInertia(fn(AssertableInertia $page) => $page->where('featuredEngines', $expected));
});

it('sends nothing about Linux while it is not released', function (): void {
    downloadFakeRelease();

    get('/download')->assertInertia(fn(AssertableInertia $page) => $page
        ->where('linux', null)
        ->where('unreleased', fn($platforms): bool => in_array('linux', $platforms->all(), true)));
});

it('sends the Linux install methods and release once Linux is released', function (): void {
    $linux = downloadReleaseLinux();
    downloadFakeRelease();

    $methods = collect($linux['destinations'])
        ->filter(fn(array $destination): bool => isset($destination['commands']))
        ->map(fn(array $destination): array => ['kind' => $destination['kind'], 'commands' => $destination['commands']])
        ->values()
        ->all();

    get('/download')->assertInertia(fn(AssertableInertia $page) => $page
        ->where('linux.methods', $methods)
        ->where('linux.release.version', $linux['release']['version'])
        ->where('linux.release.shortVersion', '0.2')
        ->where('linux.architectures', $linux['architectures'])
        ->where('unreleased', ['windows']));
});

it('sends nothing about Windows while it is not released', function (): void {
    downloadFakeRelease();

    get('/download')->assertInertia(fn(AssertableInertia $page) => $page
        ->where('windows', null)
        ->where('unreleased', fn($platforms): bool => in_array('windows', $platforms->all(), true)));
});

it('sends the Microsoft Store listing and the release platforms.json records once Windows is released', function (): void {
    downloadReleaseWindows(['release' => ['version' => '0.1.0', 'build' => null, 'publishedAt' => '2026-12-23']]);
    downloadFakeRelease();

    get('/download')->assertInertia(fn(AssertableInertia $page) => $page
        ->where('windows.storeUrl', 'https://apps.microsoft.com/detail/9NP29CB9L13X?cid=site_download')
        ->where('windows.architectures', ['x64', 'Arm64'])
        ->where('windows.release', ['version' => '0.1.0', 'shortVersion' => '0.1', 'publishedOn' => 'December 23, 2026'])
        ->where('unreleased', ['linux']));
});

it('takes the Linux release from the newest GitHub release', function (): void {
    downloadReleaseLinux();
    Http::fake([
        RELEASES_FAKE_GITHUB_LATEST => Http::response(githubReleasePayload()),
        RELEASES_FAKE_APPCAST => Http::response(appcastXml()),
        'api.github.com/repos/TableProApp/TablePro/releases?per_page=*' => Http::response([[
            'tag_name' => 'linux-v0.1.1',
            'draft' => false,
            'prerelease' => false,
            'published_at' => '2026-12-20T09:30:00Z',
            'html_url' => 'https://github.com/TableProApp/TablePro/releases/tag/linux-v0.1.1',
            'assets' => [
                githubAsset('tablepro-0.1.1-fedora-45-aarch64.rpm', 31_000_000, 'linux-v0.1.1'),
                githubAsset('SHA256SUMS', 900, 'linux-v0.1.1'),
            ],
        ]]),
    ]);
    Artisan::call('release:refresh');
    app(App\Services\Releases\LinuxReleaseService::class)->refresh();

    get('/download')->assertInertia(fn(AssertableInertia $page) => $page
        ->where('linux.release.version', '0.1.1')
        ->where('linux.release.shortVersion', '0.1')
        ->where('linux.release.publishedOn', 'December 20, 2026')
        ->where('linux.release.releaseUrl', 'https://github.com/TableProApp/TablePro/releases/tag/linux-v0.1.1'));
});

it('keeps the page to downloads: no feature table, engine counts, screenshot, file table or checksum', function (): void {
    downloadReleaseLinux();
    downloadFakeRelease();

    get('/download')->assertInertia(fn(AssertableInertia $page) => $page
        ->missing('parity')
        ->missing('engines')
        ->missing('latestPost')
        ->missing('linux.packages')
        ->missing('linux.checksums')
        ->missing('linux.verify')
        ->missing('mac.homebrewTrails'));
});

it('writes three install steps for after the click', function (): void {
    $started = json_decode(File::get(resource_path('data/content/en/download.json')), true)['started'];

    expect($started['steps'])->toHaveCount(3)
        ->and($started['steps'][0])->toContain('{file}')
        ->and($started['retry'])->toContain('<link>');
});

it('shows each machine its own release and one action, and any other machine a sentence instead of a download', function (): void {
    $linuxRelease = downloadReleaseLinux()['release'];
    downloadFakeRelease();
    $document = downloadDocument();

    $mac = downloadHeroFor($document, 'mac');
    $linux = downloadHeroFor($document, 'linux');
    $ios = downloadHeroFor($document, 'ios');
    $other = downloadHeroFor($document, 'other');

    expect($document->querySelectorAll('h1'))->toHaveCount(1)
        ->and(array_map(fn(array $hero): int => count($hero['title']) + count($hero['lead']) + count($hero['action']), [$mac, $linux, $ios, $other]))->toBe([3, 3, 3, 3])
        ->and(downloadText($mac['title'][0]))->toBe('TablePro 0.77')
        ->and(downloadText($mac['lead'][0]))->toStartWith('Released October 2, 2026.')
        ->and($mac['action'][0]->querySelector('a')?->getAttribute('href'))->toBe('https://github.com/TableProApp/TablePro/releases/download/v0.77.0/TablePro-0.77.0-arm64.dmg')
        ->and(downloadText($mac['action'][0]))->toContain('Requires macOS 13 Ventura or later.')->not->toContain('Universal app')
        ->and(downloadText($linux['title'][0]))->toBe('TablePro 0.2')
        ->and(downloadText($linux['lead'][0]))->toStartWith('Released ' . CarbonImmutable::parse($linuxRelease['publishedAt'])->format('F j, Y') . '.')
        ->and($linux['action'][0]->querySelector('a')?->getAttribute('href'))->toBe('#linux')
        ->and(downloadText($ios['title'][0]))->toBe('TablePro 1.0')
        ->and($ios['action'][0]->querySelector('a')?->getAttribute('href'))->toBe('https://apps.apple.com/app/tablepro/id6761621829')
        ->and(downloadText($ios['action'][0]))->toContain('Free. Requires iOS and iPadOS 18 or later.')
        ->and($other['title'][0])->toBe($mac['title'][0])
        ->and($other['action'][0]->querySelector('a'))->toBeNull()
        ->and(downloadText($other['action'][0]))->toBe('TablePro runs on Mac, Linux, iPhone and iPad.')
        ->and((string) $document->querySelector('main')?->textContent)->not->toContain('Your download has started');
})->group('ssr');

it('asks for the Mac’s chip, Apple silicon first, with each chip’s DMG link in the server render', function (): void {
    downloadFakeRelease();
    $document = downloadDocument();

    foreach ([downloadHeroFor($document, 'mac')['action'][0], $document->getElementById('mac')] as $action) {
        $control = $action->querySelector('.mac-download');
        $chips = iterator_to_array($control->querySelectorAll('fieldset input[type="radio"]'));
        $links = iterator_to_array($control->querySelectorAll('[data-arch] a[href$=".dmg"]'));

        expect(downloadText($control->querySelector('fieldset legend')))->toBe('Your Mac’s chip')
            ->and(array_map(fn(Dom\Element $chip): array => [$chip->getAttribute('value'), $chip->hasAttribute('checked'), downloadText($chip->parentElement)], $chips))
            ->toBe([['arm64', true, 'Apple silicon'], ['x86_64', false, 'Intel']])
            ->and(array_map(fn(Dom\Element $link): array => [$link->parentElement->getAttribute('data-arch'), basename((string) $link->getAttribute('href'))], $links))
            ->toBe([['arm64', 'TablePro-0.77.0-arm64.dmg'], ['x86_64', 'TablePro-0.77.0-x86_64.dmg']]);
    }
})->group('ssr');

it('shows only the checked chip’s DMG link, without waiting for JavaScript', function (): void {
    $css = File::get(resource_path('css/app.css'));

    foreach (['arm64', 'x86_64'] as $arch) {
        expect($css)->toContain(".mac-download:has(input[value='{$arch}']:checked) [data-arch]:not([data-arch='{$arch}'])");
    }
});

it('shows one button and the Universal caption for a release with a universal DMG', function (): void {
    downloadFakeRelease(githubUniversalReleasePayload());
    $document = downloadDocument();
    $mac = downloadHeroFor($document, 'mac');

    expect($mac['action'][0]->querySelector('a')?->getAttribute('href'))->toBe('https://github.com/TableProApp/TablePro/releases/download/v0.77.0/TablePro-0.77.0.dmg')
        ->and(downloadText($mac['action'][0]))->toContain('Universal app. Requires macOS 13 Ventura or later.')
        ->and($document->querySelector('main fieldset'))->toBeNull()
        ->and($document->querySelector('#mac a[href$="TablePro-0.77.0.dmg"]'))->not->toBeNull();
})->group('ssr');

it('hides every hero variant but the reader’s machine before first paint, a Mac with no class', function (): void {
    $css = File::get(resource_path('css/app.css'));
    $head = File::get(resource_path('views/app.blade.php'));

    expect($css)->toContain("html:not(.ios, .windows, .linux, .other-device) [data-device]:not([data-device~='mac'])");

    foreach (['ios' => 'ios', 'windows' => 'windows', 'linux' => 'linux', 'other-device' => 'other'] as $class => $device) {
        expect($css)->toContain("html.{$class} [data-device]:not([data-device~='{$device}'])")
            ->and($head)->toContain("classList.add('{$class}')");
    }
});

it('gives a Windows reader the Microsoft Store, the band between the Mac and Linux, and the Windows app in the structured data', function (): void {
    downloadReleaseDesktops();
    downloadFakeRelease();
    $document = downloadDocument();
    $windows = downloadHeroFor($document, 'windows');
    $store = 'https://apps.microsoft.com/detail/9NP29CB9L13X?cid=site_download';
    $sections = array_map(fn(Dom\Element $section): string => (string) $section->getAttribute('id'), iterator_to_array($document->querySelectorAll('main > section')));

    expect(count($windows['title']) + count($windows['lead']) + count($windows['action']))->toBe(3)
        ->and(downloadText($windows['title'][0]))->toBe('TablePro 0.1')
        ->and(downloadText($windows['lead'][0]))->toBe('Released ' . CarbonImmutable::parse(downloadWindowsRecord()['release']['publishedAt'])->format('F j, Y') . '.')
        ->and($windows['action'][0]->querySelector('a')?->getAttribute('href'))->toBe($store)
        ->and(downloadText($windows['action'][0]))->toContain('Download for Windows')
        ->and(downloadText($windows['action'][0]))->toContain('Free, from the Microsoft Store. Requires Windows 10 version 1809 or later.')
        ->and($sections)->toBe(['top', 'mac', 'windows', 'linux', 'ios', 'older-versions'])
        ->and(downloadText($document->querySelector('#windows h2')))->toBe('Windows')
        ->and(downloadText($document->querySelector('#windows p')))->toBe('Requires Windows 10 version 1809 or later, on x64 or Arm64. It installs from the Microsoft Store, which keeps it up to date.')
        ->and(array_map(fn(Dom\Element $link): string => (string) $link->getAttribute('href'), iterator_to_array($document->querySelectorAll('#windows a[href]'))))->toBe([$store, '/windows'])
        ->and($document->querySelector('#windows pre'))->toBeNull()
        ->and(downloadText(downloadHeroFor($document, 'other')['action'][0] ?? null))->toBe('TablePro runs on Mac, Windows, Linux, iPhone and iPad.')
        ->and(collect(downloadJsonLdIds($document))->filter(fn(string $id): bool => str_ends_with($id, '#windows-app')))->toHaveCount(1);
})->group('ssr');

it('says nothing is coming later while platforms.json has every platform released', function (): void {
    downloadFakeRelease();
    app()->instance(PlatformCatalog::class, new PlatformCatalog());

    get('/download')->assertInertia(fn(AssertableInertia $page) => $page->where('unreleased', []));
});

it('gives a Windows reader the sentence while Windows is not released', function (): void {
    downloadFakeRelease();
    $document = downloadDocument();

    expect($document->getElementById('windows'))->toBeNull()
        ->and(downloadText(downloadHeroFor($document, 'windows')['action'][0] ?? null))->toBe('TablePro runs on Mac, iPhone and iPad.')
        ->and(collect(downloadJsonLdIds($document))->filter(fn(string $id): bool => str_ends_with($id, '#windows-app')))->toBeEmpty();
})->group('ssr');

it('gives a Linux reader the sentence while Linux is not released, and renders no Linux band or structured data', function (): void {
    downloadFakeRelease();
    $document = downloadDocument();

    expect($document->getElementById('linux'))->toBeNull()
        ->and(downloadText(downloadHeroFor($document, 'linux')['action'][0] ?? null))->toBe('TablePro runs on Mac, iPhone and iPad.')
        ->and(downloadText(downloadHeroFor($document, 'linux')['title'][0] ?? null))->toBe('TablePro 0.77')
        ->and(collect(downloadJsonLdIds($document))->filter(fn(string $id): bool => str_ends_with($id, '#linux-app')))->toBeEmpty();
})->group('ssr');

it('falls back to “Download TablePro” and GitHub’s latest release when no release source answers', function (): void {
    Http::fake([
        RELEASES_FAKE_GITHUB_LATEST => Http::response('', 500),
        RELEASES_FAKE_APPCAST => Http::response('', 500),
    ]);
    $document = downloadDocument();
    $mac = downloadHeroFor($document, 'mac');

    expect(downloadText($mac['title'][0]))->toBe('Download TablePro')
        ->and(downloadText($mac['lead'][0]))->toBe('')
        ->and($mac['action'][0]->querySelector('a')?->getAttribute('href'))->toBe('https://github.com/TableProApp/TablePro/releases/latest');
})->group('ssr');

it('shows a band per platform in platform order, then Windows, then the older releases', function (): void {
    downloadReleaseLinux();
    downloadFakeRelease();
    $document = downloadDocument();
    $sections = array_map(fn(Dom\Element $section): string => (string) $section->getAttribute('id'), iterator_to_array($document->querySelectorAll('main > section')));

    expect($sections)->toBe(['top', 'mac', 'linux', 'ios', 'other-platforms', 'older-versions'])
        ->and(downloadText($document->querySelector('#mac h2')))->toBe('Mac')
        ->and(downloadText($document->querySelector('#linux h2')))->toBe('Linux')
        ->and(downloadText($document->querySelector('#ios h2')))->toBe('iPhone & iPad')
        ->and(downloadText($document->getElementById('other-platforms')))->toBe('Windows is coming later.')
        ->and(array_map(fn(Dom\Element $link): string => trim(str_replace('↗', '', (string) $link->textContent)), iterator_to_array($document->querySelectorAll('#older-versions a'))))
        ->toBe(['Older versions on GitHub', 'Build from source (AGPLv3)', 'Changelog']);
})->group('ssr');

it('offers the DMG and Homebrew on the Mac band, and no checksum anywhere', function (): void {
    downloadFakeRelease(githubReleasePayloadWithDigest(str_repeat('a1', 32)));
    $document = downloadDocument();

    expect($document->querySelector('#mac a[href$="TablePro-0.77.0-arm64.dmg"]'))->not->toBeNull()
        ->and(downloadText($document->querySelector('#mac pre code')))->toBe('brew install --cask tablepro')
        ->and(downloadText($document->querySelector('#mac p')))->toBe('Requires macOS 13 Ventura or later, on Apple silicon or Intel. TablePro updates itself.')
        ->and((string) $document->querySelector('main')?->textContent)->not->toContain('SHA-256')
        ->and((string) $document->querySelector('main')?->textContent)->not->toContain(str_repeat('a1', 32))
        ->and((string) $document->querySelector('main')?->textContent)->not->toContain('shasum');
})->group('ssr');

it('renders the Linux band with platforms.json’s commands under their distributions, and the Linux app in the structured data', function (): void {
    $linux = downloadReleaseLinux();
    downloadFakeRelease();
    $document = downloadDocument();

    $expected = collect($linux['destinations'])->filter(fn(array $destination): bool => isset($destination['commands']))->map(fn(array $destination): array => $destination['commands'])->values()->all();
    $blocks = array_map(
        fn(Dom\Element $block): array => explode("\n", (string) $block->querySelector('pre code')?->textContent),
        iterator_to_array($document->querySelectorAll('#linux [role="region"]')),
    );
    $headings = array_map(fn(Dom\Element $heading): string => downloadText($heading), iterator_to_array($document->querySelectorAll('#linux h3')));

    // A command keeps its line and the block scrolls sideways (owner, 2026-11-08).
    foreach ($document->querySelectorAll('#linux pre') as $pre) {
        expect(in_array('whitespace-pre', explode(' ', (string) $pre->getAttribute('class')), true))->toBeTrue('a command block wraps its lines')
            ->and($pre->querySelectorAll('wbr'))->toHaveCount(0);
    }

    expect($blocks)->toBe($expected)
        ->and($headings)->toBe(['Ubuntu 26.04 and 26.10', 'Fedora 44 and 45', 'Other distributions, with Flatpak'])
        ->and($document->querySelector('#linux h2 + span'))->toBeNull()
        ->and(downloadText($document->querySelector('#linux p')))->toBe('Builds for x86_64 and arm64. Your package manager picks the right one and keeps it up to date.')
        ->and($document->querySelector('#linux a[href="https://github.com/TableProApp/TablePro/releases/tag/linux-v' . $linux['release']['version'] . '"]'))->not->toBeNull()
        ->and(collect(downloadJsonLdIds($document))->filter(fn(string $id): bool => str_ends_with($id, '#linux-app')))->toHaveCount(1);
})->group('ssr');

it('puts the App Store badge, a QR code for desktop readers and the requirement on the iPhone and iPad band', function (): void {
    downloadFakeRelease();
    $document = downloadDocument();
    $qr = $document->querySelector('#ios [data-device] svg');

    expect($document->querySelector('#ios a[href="https://apps.apple.com/app/tablepro/id6761621829"] img'))->not->toBeNull()
        ->and($qr)->not->toBeNull()
        ->and($qr?->parentElement?->getAttribute('data-device'))->toBe('mac windows linux other')
        ->and($qr?->querySelector('path')?->getAttribute('d'))->toStartWith('M4 4h7v1h-7z')
        ->and(downloadText($document->getElementById('ios')))->toContain('Free. Requires iOS and iPadOS 18 or later.')
        ->and($document->querySelector('#ios a[href="/ios"]'))->not->toBeNull();
})->group('ssr');

it('lands every link into /download on an id of the page', function (): void {
    downloadReleaseDesktops();
    downloadFakeRelease();
    $document = downloadDocument();
    $ids = array_map(fn(Dom\Element $element): string => (string) $element->getAttribute('id'), iterator_to_array($document->querySelectorAll('[id]')));
    $fragments = [];

    foreach ([resource_path('js'), resource_path('data'), resource_path('blog'), resource_path('views'), app_path()] as $directory) {
        foreach (File::allFiles($directory) as $file) {
            preg_match_all('#/download\#([A-Za-z][\w-]*)#', $file->getContents(), $matches);

            foreach ($matches[1] as $fragment) {
                $fragments[$fragment][] = str_replace(base_path() . '/', '', $file->getPathname());
            }
        }
    }

    foreach ($document->querySelectorAll('main a[href^="#"]') as $link) {
        $fragments[substr((string) $link->getAttribute('href'), 1)][] = '/download itself';
    }

    // Security's "Download and updates" in every locale, /databases' Linux link, the hero's Linux button.
    foreach (['updates', 'linux'] as $known) {
        expect(isset($fragments[$known]))->toBeTrue("nothing links /download#{$known} any more; drop it from this list");
    }

    foreach (['mac', 'windows', 'linux', 'ios', 'updates', 'release-notes', 'older-versions', 'other-platforms', ...array_keys($fragments)] as $fragment) {
        expect(in_array($fragment, $ids, true))->toBeTrue("/download#{$fragment} lands nowhere (" . implode(', ', array_unique($fragments[$fragment] ?? ['kept id'])) . ')');
    }
})->group('ssr');
