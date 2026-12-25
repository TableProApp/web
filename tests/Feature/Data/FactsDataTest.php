<?php

use App\Support\Localization\Locales;
use Illuminate\Support\Facades\File;

function factsJson(): array
{
    static $data = null;

    return $data ??= json_decode(File::get(resource_path('data/facts.json')), true, 512, JSON_THROW_ON_ERROR);
}

function factsData(string $file): array
{
    return json_decode(File::get(resource_path("data/{$file}")), true, 512, JSON_THROW_ON_ERROR);
}

function factsUnique(array $list, string $label): void
{
    expect($list)->not->toBeEmpty("{$label} is empty")
        ->and($list)->toBe(array_values(array_unique($list, SORT_REGULAR)), "{$label} has duplicates");
}

it('is dated and has the sections the pages read', function (): void {
    expect(factsJson())->toHaveKeys([
        'verifiedAt', 'links', 'privacyPolicies', 'support', 'publisher', 'openSource', 'ai', 'mcp', 'safeMode', 'filterOperators',
        'connectionImport', 'dataImport', 'export', 'backup', 'sync', 'limits', 'account',
    ])
        ->and(factsJson()['verifiedAt'])->toMatch('/^\d{4}-\d{2}-\d{2}$/')
        ->and(factsJson()['verifiedAt'] <= now()->toDateString())->toBeTrue('verifiedAt is in the future')
        ->and(factsJson()['account']['teamInviteDays'])->toBeInt()->toBeGreaterThan(0)
        ->and(factsJson()['account']['evidence'])->toContain('INVITE_VALID_DAYS');
});

it('links only over HTTPS, and to the App Store destination platforms.json has', function (): void {
    $links = factsJson()['links'];

    foreach ([...$links, ...factsJson()['privacyPolicies']] as $key => $url) {
        expect($url)->toStartWith('https://', $key)
            ->and(filter_var($url, FILTER_VALIDATE_URL))->not->toBeFalse("{$key} is malformed");
    }

    $ios = collect(factsData('platforms.json')['platforms'])->firstWhere('id', 'ios');

    expect($links['appStore'])->toBe(collect($ios['destinations'])->firstWhere('kind', 'app-store')['url']);
});

it('names the publisher in every supported language', function (): void {
    $publisher = factsJson()['publisher'];

    expect($publisher['name'])->toBeString()->not->toBeEmpty()
        ->and(filter_var(factsJson()['support']['email'], FILTER_VALIDATE_EMAIL))->not->toBeFalse()
        ->and(filter_var(factsJson()['support']['securityEmail'], FILTER_VALIDATE_EMAIL))->not->toBeFalse();

    expect(array_keys($publisher['country']))->toEqualCanonicalizing(Locales::codes(), 'publisher.country does not cover every locale')
        ->and($publisher)->not->toHaveKey('city');
});

it('names the TablePro team, not the publisher or a city, outside the legal pages', function (): void {
    $publisher = factsJson()['publisher'];
    $needles = [$publisher['name'], 'Ho Chi Minh', 'Hồ Chí Minh', 'Ho-Chi-Minh', 'Hô Chi Minh', 'ホーチミン', '胡志明', '호찌민'];
    $files = [
        ...File::allFiles(resource_path('data/content')),
        ...File::allFiles(resource_path('js/i18n/messages')),
        ...File::allFiles(base_path('lang')),
    ];

    foreach ($files as $file) {
        $text = $file->getContents();

        expect($text)->not->toMatch('/\\{(maker|city)\\}/u', "{$file->getRelativePathname()} has a maker or city slot");

        foreach ($needles as $needle) {
            expect(str_contains($text, $needle))->toBeFalse("{$file->getRelativePathname()} names {$needle}");
        }
    }
});

it('gives the legal pages the publisher and country, never a city', function (): void {
    foreach (File::allFiles(resource_path('data/legal')) as $file) {
        expect($file->getContents())->not->toContain('{publisherCity}', "{$file->getRelativePathname()} names a city");
    }
});

it('keeps each list free of duplicates', function (): void {
    $facts = factsJson();

    factsUnique($facts['ai']['providers'], 'ai.providers');
    factsUnique($facts['ai']['windows']['providers'], 'ai.windows.providers');
    factsUnique($facts['ai']['linux']['providers'], 'ai.linux.providers');
    factsUnique($facts['mcp']['clients'], 'mcp.clients');
    factsUnique($facts['mcp']['toolGroups'], 'mcp.toolGroups');
    factsUnique($facts['mcp']['mac']['tools'], 'mcp.mac.tools');
    factsUnique($facts['mcp']['windows']['tools'], 'mcp.windows.tools');
    factsUnique($facts['mcp']['linux']['tools'], 'mcp.linux.tools');
    factsUnique($facts['filterOperators']['mac'], 'filterOperators.mac');
    factsUnique($facts['filterOperators']['ios'], 'filterOperators.ios');
    factsUnique(array_column($facts['connectionImport'], 'id'), 'connectionImport');
    factsUnique(array_column($facts['dataImport']['formats'], 'id'), 'dataImport.formats');
    factsUnique(array_column($facts['export']['formats'], 'id'), 'export.formats');
    factsUnique($facts['dataImport']['windows']['formats'], 'dataImport.windows.formats');
    factsUnique($facts['dataImport']['linux']['formats'], 'dataImport.linux.formats');
    factsUnique($facts['export']['mac']['formats'], 'export.mac.formats');
    factsUnique($facts['export']['windows']['formats'], 'export.windows.formats');
    factsUnique($facts['export']['linux']['formats'], 'export.linux.formats');
    factsUnique(array_column($facts['backup']['tools'], 'id'), 'backup.tools');
    factsUnique($facts['sync']['neverSynced'], 'sync.neverSynced');
});

it('defaults Safe Mode to one of its own levels on each platform', function (): void {
    foreach (factsJson()['safeMode'] as $platform => $safeMode) {
        expect($safeMode['default'])->toBeIn(array_column($safeMode['levels'], 'id'), "safeMode.{$platform}.default");
    }
});

it('states the Windows and Linux apps in the shapes the Mac entries use', function (string $platform): void {
    $facts = factsJson();
    $platforms = array_column(factsData('platforms.json')['platforms'], 'id');

    foreach (['ai', 'mcp'] as $section) {
        expect($facts[$section]['platforms'])->toContain($platform)
            ->and(array_diff($facts[$section]['platforms'], $platforms))->toBe([], "{$section}.platforms names an unknown platform");
    }

    foreach (['dataImport', 'export'] as $section) {
        expect(array_diff($facts[$section][$platform]['formats'], array_column($facts[$section]['formats'], 'id')))
            ->toBe([], "{$section}.{$platform} names a format the catalogue does not have");
    }

    expect($facts['safeMode'][$platform]['levels'])->not->toBeEmpty();

    foreach ([$facts['ai'][$platform], $facts['mcp'][$platform], $facts['safeMode'][$platform], $facts['dataImport'][$platform], $facts['export'][$platform]] as $entry) {
        expect($entry['evidence'])->toBeString()->not->toBeEmpty();
    }

    foreach ($facts['limits'] as $id => $limit) {
        expect(str_ends_with($id, 'Linux'))->toBe($limit['platform'] === 'linux', "limits.{$id}: a Linux limit's id ends in Linux");
    }
})->with(['windows', 'linux']);

it('counts the MCP tools each desktop app has', function (): void {
    $mcp = factsJson()['mcp'];

    expect($mcp['mac']['tools'])->toHaveCount(48)
        ->and($mcp['windows']['tools'])->toHaveCount(11)
        ->and($mcp['linux']['tools'])->toHaveCount(11);
});

it('has the same AI providers on Windows and Linux, as one sentence names both', function (): void {
    expect(factsJson()['ai']['windows']['providers'])->toEqualCanonicalizing(factsJson()['ai']['linux']['providers']);
});

it('names the Safe Mode levels as each app does', function (): void {
    $names = array_map(fn(array $entry): array => array_column($entry['levels'], 'name'), factsJson()['safeMode']);

    expect($names)->toBe([
        'mac' => ['Off', 'Ask First', 'Ask with Touch ID or Password', 'Read-Only'],
        'windows' => ['Off', 'Confirm writes', 'Read only'],
        'linux' => ['Off', 'Ask First', 'Read-Only'],
        'ios' => ['Off', 'Ask First', 'Ask with Face ID or Passcode', 'Read-Only'],
    ]);
});

it('leaves the labels the apps dropped out of the copy', function (): void {
    $dropped = [
        'Safe Mode (Full)', 'Alert (Full)', 'Confirm Writes', 'Server-Side Export', 'Backup Dump', 'Restore Dump',
        'Preview SQL', 'Import from Other App', 'Vim mode</ui>', 'Agent mode',
    ];

    foreach (File::allFiles(resource_path('data/content')) as $file) {
        if ($file->getFilename() === 'tableplus.json') {
            continue;
        }

        $text = $file->getContents();

        foreach ($dropped as $label) {
            expect(str_contains($text, $label))->toBeFalse("{$file->getRelativePathname()} still says {$label}");
        }

        expect($text)->not->toMatch('/\b(Silent|Alert)\b/', "{$file->getRelativePathname()} names an old Safe Mode level");
    }
});

it('refers only to engines, compared products and platforms the other data files have', function (): void {
    $facts = factsJson();
    $engines = array_column(factsData('engines.json'), 'id');
    $products = array_column(factsData('comparisons.json')['products'], 'id');
    $platforms = array_column(factsData('platforms.json')['platforms'], 'id');

    expect(array_diff(array_column($facts['connectionImport'], 'id'), $products))->toBe([]);

    foreach ([...$facts['dataImport']['formats'], ...$facts['export']['formats']] as $format) {
        expect(array_diff([...$format['engines'] ?? [], ...$format['exceptEngines']], $engines))->toBe([], "{$format['id']} names an unknown engine");
    }

    foreach ($facts['limits'] as $id => $limit) {
        expect($limit['value'])->toBeInt()
            ->and($limit['max'] === null || $limit['max'] >= $limit['value'])->toBeTrue("limits.{$id}.max")
            ->and($platforms)->toContain($limit['platform']);
    }
});

it('keeps the backup tools in step with the engines that dump natively', function (): void {
    $fromEngines = collect(factsData('engines.json'))
        ->filter(fn(array $engine): bool => $engine['capabilities']['nativeDump'] !== null)
        ->mapWithKeys(fn(array $engine): array => [$engine['id'] => $engine['capabilities']['nativeDump']])
        ->all();
    $fromTools = collect(factsJson()['backup']['tools'])
        ->flatMap(fn(array $tool): array => array_fill_keys($tool['engines'], $tool['id']))
        ->all();

    ksort($fromEngines);
    ksort($fromTools);

    expect($fromTools)->toBe($fromEngines);
});

it('names a command-line client only for a published engine, on the desktop apps', function (): void {
    $engines = collect(factsData('engines.json'))->where('state', 'published')->pluck('id');
    $clients = collect(factsJson()['terminal']['clients']);

    expect($clients->pluck('engine')->diff($engines)->all())->toBe([])
        ->and($clients->pluck('engine')->duplicates()->all())->toBe([])
        ->and($clients->firstWhere('engine', 'oracle')['platforms'])->toBe(['mac']);

    foreach ($clients as $client) {
        expect($client['names'])->not->toBeEmpty()
            ->and(array_diff($client['platforms'], ['mac', 'windows', 'linux']))->toBe([]);
    }
});

it('dates no sync category after the current Mac release', function (): void {
    $release = collect(factsData('platforms.json')['platforms'])->firstWhere('id', 'mac')['release']['version'];

    foreach (['mac', 'ios'] as $platform) {
        foreach (factsJson()['sync'][$platform]['categories'] as $category) {
            if ($category['sinceAppVersion'] !== null) {
                expect(version_compare($category['sinceAppVersion'], $release, '<='))->toBeTrue("sync.{$platform}.{$category['id']}");
            }
        }
    }
});
