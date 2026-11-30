<?php

namespace App\Http\Controllers;

use App\Services\Blog\BlogService;
use App\Services\Blog\Post;
use App\Services\Blog\PostRelease;
use App\Services\Content\SiteFacts;
use App\Services\GitHub\RepositoryActivity;
use App\Services\GitHub\StarCount;
use App\Services\Releases\MacReleaseService;
use App\Support\Content\ContentRepository;
use App\Support\Content\Roadmap;
use App\Support\Localization\Locales;
use App\Support\Seo\PageRegistry;
use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;

/**
 * `/roadmap`, in English only (`StaticPages::DEFAULT_LOCALE_ONLY`): the
 * promises, how active the project is, the items by column, what TablePro will
 * not do, and the latest Mac release posts.
 *
 * Every number is read from what a scheduled job or the owner stored, never
 * fetched during the request. One that is missing is left out of the page.
 * Numbers and dates are formatted here, so the server render and the browser
 * agree. Vote counts are not here: the browser asks tablepro-cloud for them.
 */
class RoadmapController extends Controller
{
    public const SHIPPED_POSTS = 3;

    public function __invoke(
        ContentRepository $content,
        Roadmap $roadmap,
        SiteFacts $facts,
        RepositoryActivity $activity,
        StarCount $stars,
        MacReleaseService $releases,
        BlogService $blog,
        PostRelease $postRelease,
        PageRegistry $registry,
    ): Response {
        $locale = Locales::default();

        return Inertia::render('Roadmap', [
            'content' => Arr::except($content->page(Roadmap::PAGE, $locale), ['items']),
            'items' => $roadmap->items(),
            'activity' => $this->activity($facts, $activity, $stars, $releases, $locale),
            'shipped' => $this->shipped($blog, $postRelease, $registry, $locale),
            'links' => $facts->links(),
            'organizationProfiles' => $facts->organizationProfiles(),
        ]);
    }

    /**
     * @return array{releases: array{count: int, days: int}|null, latest: array{version: string, date: string, dateFormatted: string, url: string}|null, stars: string|null, contributors: string|null, users: array{count: string, date: string, dateFormatted: string}|null}
     */
    private function activity(SiteFacts $facts, RepositoryActivity $activity, StarCount $stars, MacReleaseService $releases, string $locale): array
    {
        $recent = $activity->current();
        $release = $releases->latest();
        $starCount = $stars->current();
        $users = $facts->monthlyUsers();
        $published = $release->publishedAt !== null ? CarbonImmutable::createFromFormat('!Y-m-d', $release->publishedAt) : false;

        return [
            'releases' => $recent === null ? null : ['count' => $recent['stableReleases'], 'days' => RepositoryActivity::WINDOW_DAYS],
            'latest' => $release->isAvailable() && $release->version !== null && $published !== false ? [
                'version' => $release->version,
                'date' => $published->toDateString(),
                'dateFormatted' => $published->locale($locale)->isoFormat('LL'),
                'url' => $release->releaseUrl,
            ] : null,
            'stars' => $starCount === null ? null : number_format($starCount),
            'contributors' => $recent === null || $recent['contributors'] === null ? null : number_format($recent['contributors']),
            'users' => $users === null ? null : [
                'count' => number_format($users['count']),
                'date' => $users['verifiedAt']->toDateString(),
                'dateFormatted' => $users['verifiedAt']->locale($locale)->isoFormat('LL'),
            ],
        ];
    }

    /**
     * The latest Mac release posts, newest first, each with its GitHub release.
     *
     * @return list<array{title: string, description: string, date: string, dateFormatted: string, url: string, notes: string|null}>
     */
    private function shipped(BlogService $blog, PostRelease $postRelease, PageRegistry $registry, string $locale): array
    {
        $posts = array_filter(
            $blog->all($locale),
            fn(Post $post): bool => ($postRelease->of($post)['platform'] ?? null) === 'mac'
                && ($registry->find('landing.blog.show', ['slug' => $post->slug])?->renders($locale) ?? false),
        );

        return array_map(fn(Post $post): array => [
            'title' => $post->title,
            'description' => $post->description,
            'date' => $post->date->toDateString(),
            'dateFormatted' => $post->dateFormatted($locale),
            'url' => $post->url(),
            'notes' => $postRelease->notes($post)['github'] ?? null,
        ], array_slice(array_values($posts), 0, self::SHIPPED_POSTS));
    }
}
