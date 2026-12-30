<?php

namespace App\Support\Seo;

use App\Support\Banner;
use App\Support\Content\ContentRepository;
use App\Support\Localization\Locales;
use App\Support\Pricing\Campaign;

/**
 * The one-off pages: home, download, Mac, Windows, Linux, iOS, pricing, teams, FAQ, about, security, sponsors, the roadmap, the dated sale and the blog index.
 *
 * Each renders in a locale when `resources/data/content/{locale}/{page}.json`
 * exists, and is indexable there unless that file sets `seo.indexable` to
 * false. A page in `DEFAULT_LOCALE_ONLY` renders in the default locale alone,
 * whatever other files exist, and is the one kind of content file the other
 * locales do not mirror. That flag is how `/de/blog`, which lists only English posts, renders
 * without being indexed: it lives in the content file, not in code.
 *
 * A page with no content file in any locale is not a page: `find()` returns
 * null, the registry knows no such page, and the route answers 404.
 */
final class StaticPages implements PageFamily
{
    /**
     * Base route name => content file name.
     */
    public const PAGES = [
        'landing.home' => 'home',
        'landing.download' => 'download',
        'landing.mac' => 'mac',
        'landing.windows' => 'windows',
        'landing.linux' => 'linux',
        'landing.ios' => 'ios',
        'landing.pricing' => 'pricing',
        'landing.teams' => 'teams',
        'landing.faq' => 'faq',
        'landing.about' => 'about',
        'landing.security' => 'security',
        'landing.sponsors' => 'sponsors',
        'landing.roadmap' => 'roadmap',
        'landing.black-friday' => 'black-friday',
        'landing.year-2026' => 'year-2026',
        'landing.blog.index' => 'blog',
    ];

    /**
     * Base route name => OG card family, for the pages with a card of their own.
     */
    public const OWN_CARDS = [
        'landing.black-friday' => 'campaign',
        'landing.pricing' => 'pricing',
        'landing.download' => 'page',
        'landing.mac' => 'page',
        'landing.windows' => 'page',
        'landing.linux' => 'page',
        'landing.ios' => 'page',
        'landing.teams' => 'page',
        'landing.faq' => 'page',
        'landing.about' => 'page',
        'landing.security' => 'page',
        'landing.sponsors' => 'page',
        'landing.roadmap' => 'page',
        'landing.year-2026' => 'page',
        'landing.blog.index' => 'page',
    ];

    /**
     * Base route names of the pages written in the default locale only, by the
     * owner's decision: the roadmap changes too often to translate (2026-11-30).
     */
    public const DEFAULT_LOCALE_ONLY = [
        'landing.roadmap',
        'landing.year-2026',
    ];

    public function __construct(
        private readonly ContentRepository $content,
    ) {}

    /**
     * @return list<PageEntry>
     */
    public function entries(): array
    {
        $entries = [];

        foreach (array_keys(self::PAGES) as $route) {
            $entry = $this->find($route, []);

            if ($entry !== null) {
                $entries[] = $entry;
            }
        }

        return $entries;
    }

    /**
     * @param  array<string, string>  $params
     */
    public function find(string $route, array $params): ?PageEntry
    {
        $name = self::PAGES[$route] ?? null;

        if ($name === null || $params !== []) {
            return null;
        }

        // The sale's page exists while pricing.json names a sale, ended ones included.
        if ($route === Banner::CAMPAIGN_PAGE && Campaign::current() === null) {
            return null;
        }

        $render = [];
        $indexable = [];
        $sources = [];

        $locales = in_array($route, self::DEFAULT_LOCALE_ONLY, true) ? [Locales::default()] : Locales::codes();

        foreach ($locales as $locale) {
            if (! $this->content->has($name, $locale)) {
                continue;
            }

            $render[] = $locale;
            $sources[] = "resources/data/content/{$locale}/{$name}.json";

            $seo = $this->content->page($name, $locale)['seo'] ?? [];

            if (! is_array($seo) || ($seo['indexable'] ?? true) !== false) {
                $indexable[] = $locale;
            }
        }

        if ($render === []) {
            return null;
        }

        return new PageEntry(
            route: $route,
            params: [],
            renderLocales: $render,
            indexableLocales: $indexable,
            sources: $sources,
            ogFamily: self::OWN_CARDS[$route] ?? 'site',
            ogSlug: isset(self::OWN_CARDS[$route]) ? $name : null,
        );
    }
}
