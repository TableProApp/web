<?php

namespace App\Support\Content;

use App\Support\Localization\Locales;
use App\Support\Localization\LocalizedUrl;

/**
 * The roadmap's items, from `resources/data/content/en/roadmap.json`, for the
 * page and for `/roadmap.json`, so both say the same thing.
 *
 * Item ids are a contract with tablepro-cloud: the account portal votes on
 * them and `GET /v2/roadmap/votes` answers with them. Renaming one orphans its
 * votes. Only the `next` and `later` columns take votes.
 *
 * English only, like the page (`StaticPages::DEFAULT_LOCALE_ONLY`).
 */
final class Roadmap
{
    public const PAGE = 'roadmap';

    public const ROUTE = 'landing.roadmap';

    /**
     * In page order.
     */
    public const COLUMNS = ['now', 'next', 'later'];

    public const VOTING_COLUMNS = ['next', 'later'];

    /**
     * What an item in `now` is doing. The other columns have no status.
     */
    public const STATUSES = ['in-progress', 'beta'];

    /**
     * An item lists the platforms it is limited to; an empty list means every one.
     */
    public const PLATFORMS = ['mac', 'linux', 'windows', 'ios', 'android'];

    public function __construct(
        private readonly ContentRepository $content,
    ) {}

    /**
     * Every well-formed item, in file order. An item with a bad id, an unknown
     * column, a vote flag or status that disagrees with its column, an unknown
     * platform or an issue that is not a number is left out, and the data test
     * fails on it.
     *
     * @return list<array{id: string, column: string, status: string|null, vote: bool, platforms: list<string>, issues: list<int>, title: string, body: string}>
     */
    public function items(): array
    {
        $locale = Locales::default();

        if (! $this->content->has(self::PAGE, $locale)) {
            return [];
        }

        $items = [];

        foreach ($this->content->page(self::PAGE, $locale)['items'] ?? [] as $item) {
            if (! is_array($item) || ! self::wellFormed($item)) {
                continue;
            }

            $items[] = [
                'id' => $item['id'],
                'column' => $item['column'],
                'status' => $item['status'] ?? null,
                'vote' => $item['vote'],
                'platforms' => array_values($item['platforms']),
                'issues' => array_values($item['issues']),
                'title' => $item['title'],
                'body' => $item['body'],
            ];
        }

        return $items;
    }

    /**
     * What `/roadmap.json` serves: each item with its anchor on the page.
     *
     * @return array{items: list<array{id: string, title: string, column: string, status: string|null, vote: bool, platforms: list<string>, url: string}>}
     */
    public function feed(): array
    {
        $page = LocalizedUrl::route(self::ROUTE, [], Locales::default());

        return [
            'items' => array_map(static fn(array $item): array => [
                'id' => $item['id'],
                'title' => $item['title'],
                'column' => $item['column'],
                'status' => $item['status'],
                'vote' => $item['vote'],
                'platforms' => $item['platforms'],
                'url' => $page . '#' . $item['id'],
            ], $this->items()),
        ];
    }

    /**
     * @param  array<array-key, mixed>  $item
     */
    public static function wellFormed(array $item): bool
    {
        $id = $item['id'] ?? null;
        $column = $item['column'] ?? null;
        $status = $item['status'] ?? null;
        $platforms = $item['platforms'] ?? null;
        $issues = $item['issues'] ?? null;

        return is_string($id) && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $id) === 1
            && in_array($column, self::COLUMNS, true)
            && ($item['vote'] ?? null) === in_array($column, self::VOTING_COLUMNS, true)
            && ($column === 'now' ? in_array($status, self::STATUSES, true) : $status === null)
            && is_array($platforms) && array_is_list($platforms) && array_diff($platforms, self::PLATFORMS) === [] && count(array_unique($platforms)) === count($platforms)
            && is_array($issues) && array_is_list($issues) && array_all($issues, static fn(mixed $issue): bool => is_int($issue) && $issue > 0)
            && is_string($item['title'] ?? null) && trim($item['title']) !== ''
            && is_string($item['body'] ?? null) && trim($item['body']) !== '';
    }
}
