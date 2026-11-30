<?php

namespace App\Http\Controllers;

use App\Services\Content\SiteFacts;
use App\Support\Content\Roadmap;
use Illuminate\Http\JsonResponse;

/**
 * `/roadmap.json`: the roadmap's items, in English, from the same file as the
 * page.
 *
 * The account portal on account.tablepro.app reads it from the browser to show
 * the items people vote on, so it answers CORS for that origin alone, without
 * credentials. Public and the same for everyone, so the edge may keep it for as
 * long as it keeps a page.
 */
class RoadmapItemsController extends Controller
{
    public const PATH = '/roadmap.json';

    public const CACHE_CONTROL = 'public, max-age=300, s-maxage=600, stale-while-revalidate=3600';

    public function __invoke(Roadmap $roadmap, SiteFacts $facts): JsonResponse
    {
        $headers = ['Cache-Control' => self::CACHE_CONTROL];
        $portal = $facts->accountOrigin();

        if ($portal !== null) {
            $headers['Access-Control-Allow-Origin'] = $portal;
        }

        return response()->json($roadmap->feed(), 200, $headers, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
