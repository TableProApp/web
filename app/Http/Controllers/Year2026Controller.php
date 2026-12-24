<?php

namespace App\Http\Controllers;

use App\Support\Content\ContentRepository;
use App\Support\Localization\Locales;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;
use Inertia\Response;

/**
 * `/2026`, in English only: TablePro's first-year review.
 *
 * The frozen figures are read from `resources/data/wrapped-2026.json`, the
 * engine list from `engines.json` and the platform statuses from
 * `platforms.json`. Active installs is a measured Sparkle figure; the other
 * user-facing numbers (fleet queries, agent %, agent-hours, AI spend) are
 * owner estimates, labelled as such in the copy.
 */
class Year2026Controller extends Controller
{
    public const PAGE = 'year-2026';

    /**
     * Platforms in release order, then the one on the roadmap, with the status the site already tracks.
     */
    private const PLATFORM_ORDER = ['mac', 'ios', 'linux', 'windows', 'android'];

    public function __invoke(ContentRepository $content): Response
    {
        return Inertia::render('Year2026', [
            'content' => $content->page(self::PAGE, Locales::default()),
            'stats' => $this->stats(),
            'engines' => $this->engines(),
            'platforms' => $this->platforms(),
        ]);
    }

    /**
     * The frozen year's figures.
     *
     * @return array<string, mixed>
     */
    private function stats(): array
    {
        return $this->json('wrapped-2026.json');
    }

    /**
     * Every published engine, name and category, in data order.
     *
     * @return list<array{name: string, category: string}>
     */
    private function engines(): array
    {
        $engines = [];

        foreach ($this->json('engines.json') as $engine) {
            if (! is_array($engine) || ($engine['state'] ?? null) !== 'published') {
                continue;
            }

            $name = $engine['name'] ?? null;
            $category = $engine['category'] ?? null;

            if (! is_string($name) || ! is_string($category)) {
                continue;
            }

            $engines[] = ['name' => $name, 'category' => $category];
        }

        return $engines;
    }

    /**
     * The platforms in milestone order: status from platforms.json (Android
     * from the wrapped file, as it ships no build yet), date from the wrapped
     * file's milestones.
     *
     * @return list<array{id: string, status: string, date: string|null}>
     */
    private function platforms(): array
    {
        $statuses = [];

        foreach ($this->json('platforms.json')['platforms'] ?? [] as $platform) {
            if (is_array($platform) && is_string($platform['id'] ?? null) && is_string($platform['status'] ?? null)) {
                $statuses[$platform['id']] = $platform['status'];
            }
        }

        $wrapped = $this->json('wrapped-2026.json');
        $milestones = is_array($wrapped['platformMilestones'] ?? null) ? $wrapped['platformMilestones'] : [];
        $androidStatus = is_string($wrapped['androidStatus'] ?? null) ? $wrapped['androidStatus'] : 'roadmap';

        $rows = [];

        foreach (self::PLATFORM_ORDER as $id) {
            $date = $milestones[$id] ?? null;

            $rows[] = [
                'id' => $id,
                'status' => $id === 'android' ? $androidStatus : ($statuses[$id] ?? 'roadmap'),
                'date' => is_string($date) ? $date : null,
            ];
        }

        return $rows;
    }

    /**
     * A decoded file in `resources/data`, or an empty array when missing or
     * malformed.
     *
     * @return array<array-key, mixed>
     */
    private function json(string $file): array
    {
        $path = resource_path('data/' . $file);
        $data = File::isFile($path) ? json_decode((string) File::get($path), true) : null;

        return is_array($data) ? $data : [];
    }
}
