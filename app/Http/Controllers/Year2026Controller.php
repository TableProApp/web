<?php

namespace App\Http\Controllers;

use App\Services\Blog\BlogService;
use App\Services\Content\SiteFacts;
use App\Support\Assets\AssetManifest;
use App\Support\Content\ContentRepository;
use App\Support\Content\EnginePaths;
use App\Support\Localization\Locales;
use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;
use Inertia\Response;

/**
 * `/2026`, in English only: TablePro's first year.
 *
 * Every number comes from `resources/data/year-2026.json`, which
 * `scripts/year-2026.py` counts on GitHub and in `engines.json`, except
 * `computers`, the maintainer's own figure. The page is a
 * record of one year, so it reads nothing that keeps changing after it.
 */
class Year2026Controller extends Controller
{
    public const PAGE = 'year-2026';

    public function __invoke(ContentRepository $content, BlogService $blog, AssetManifest $assets, SiteFacts $facts): Response
    {
        $locale = Locales::default();
        $page = $content->page(self::PAGE, $locale);
        $year = $this->json('year-2026.json');

        return Inertia::render('Year2026', [
            'content' => Arr::except($page, ['platforms.items', 'shipped.items']),
            'numbers' => $this->numbers($year),
            'releasesByMonth' => $this->releasesByMonth($year, $locale),
            'platforms' => array_map(
                fn(array $item): array => [...$item, 'dateFormatted' => $this->day($item['date'], $locale)],
                $page['platforms']['items'],
            ),
            'shipped' => $this->shipped($page['shipped']['items'], $blog, $locale),
            'databases' => $this->databases($year, $locale),
            'organizationProfiles' => $facts->organizationProfiles(),
            'lcpAsset' => $assets->lcpDescriptor('home-hero-mac', $locale),
        ]);
    }

    /**
     * @param  array<array-key, mixed>  $year
     * @return array{date: string, releases: string, computers: string, downloads: string, installers: string, updates: string, stars: string, pullRequests: string, contributorPullRequests: string, issues: string, contributors: string}
     */
    private function numbers(array $year): array
    {
        $github = $year['github'];
        $downloads = $year['downloads'];

        return [
            'date' => $this->day($year['asOf'], Locales::default()),
            'releases' => $this->rounded($year['releases']['stable']),
            'computers' => $this->rounded($year['computers']),
            'downloads' => $this->rounded($downloads['installers'] + $downloads['updates']),
            'installers' => $this->rounded($downloads['installers']),
            'updates' => $this->rounded($downloads['updates']),
            'stars' => $this->rounded($github['stars']),
            'pullRequests' => $this->rounded($github['pullRequests']),
            'contributorPullRequests' => $this->rounded($github['contributorPullRequests']),
            'issues' => $this->rounded($github['issuesClosed']),
            'contributors' => $this->rounded($github['contributors']),
        ];
    }

    /**
     * To two significant digits: 346,087 reads 350,000.
     */
    private function rounded(int $count): string
    {
        return number_format(round($count, 2 - strlen((string) $count)));
    }

    /**
     * From the first month with a release to December.
     *
     * @param  array<array-key, mixed>  $year
     * @return list<array{month: string, short: string, name: string, count: int}>
     */
    private function releasesByMonth(array $year, string $locale): array
    {
        $months = collect($year['releases']['byMonth'])->skipUntil(fn(int $count): bool => $count > 0);

        return $months->map(fn(int $count, string $month): array => [
            'month' => $month,
            'short' => $this->month($month, $locale, 'MMM'),
            'name' => $this->month($month, $locale, 'MMMM'),
            'count' => $count,
        ])->values()->all();
    }

    /**
     * Each highlight with the date and address of the post that announced it.
     *
     * @param  list<array{post: string, asset: string, title: string, text: string}>  $items
     * @return list<array{asset: string, title: string, text: string, date: string, dateFormatted: string, url: string}>
     */
    private function shipped(array $items, BlogService $blog, string $locale): array
    {
        $shipped = [];

        foreach ($items as $item) {
            $post = $blog->find($item['post'], $locale);

            if ($post === null) {
                continue;
            }

            $shipped[] = [
                ...Arr::except($item, 'post'),
                'date' => $post->date->toDateString(),
                'dateFormatted' => $post->dateFormatted($locale),
                'url' => $post->url(),
            ];
        }

        return $shipped;
    }

    /**
     * The databases by the month TablePro first supported them.
     *
     * @param  array<array-key, mixed>  $year
     * @return list<array{month: string, name: string, engines: list<array{id: string, name: string, path: string|null}>}>
     */
    private function databases(array $year, string $locale): array
    {
        $byId = EnginePaths::byId(array_values(array_filter($this->json('engines.json'), 'is_array')));
        $groups = [];

        foreach ($year['enginesByMonth'] as $month => $ids) {
            $engines = [];

            foreach ($ids as $id) {
                if (isset($byId[$id])) {
                    $engines[] = ['id' => $id, 'name' => $byId[$id]['name'], 'path' => EnginePaths::pathFor($byId[$id], $byId)];
                }
            }

            $groups[] = ['month' => $month, 'name' => $this->month($month, $locale, 'MMMM'), 'engines' => $engines];
        }

        return $groups;
    }

    private function day(string $date, string $locale): string
    {
        return CarbonImmutable::parse($date)->locale($locale)->isoFormat('LL');
    }

    private function month(string $month, string $locale, string $format): string
    {
        return CarbonImmutable::parse($month . '-01')->locale($locale)->isoFormat($format);
    }

    /**
     * @return array<array-key, mixed>
     */
    private function json(string $file): array
    {
        return File::json(resource_path('data/' . $file), JSON_THROW_ON_ERROR);
    }
}
