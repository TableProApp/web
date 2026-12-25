<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IntegrationController;
use App\Http\Controllers\IosController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\RoadmapController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\SponsorsController;
use App\Http\Controllers\TeamsController;
use App\Http\Controllers\Year2026Controller;
use App\Support\Content\Slugs\CompareSlugs;
use App\Support\Content\Slugs\DatabaseSlugs;
use App\Support\Content\Slugs\FeatureSlugs;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Localized pages
|--------------------------------------------------------------------------
|
| Every public page, declared once. routes/web.php mounts this file once per
| locale, so `/download` and `/vi/download` are the same declaration. Whether
| a page actually answers in a locale is the registry's decision
| (App\Support\Seo\PageRegistry, enforced by the `page` middleware), not this
| file's: a route existing here is never enough to render a page.
|
| Three rules:
|
| 1. Slug constraints come from the constant classes in
|    app/Support/Content/Slugs, never from a content directory read here.
|    `route:cache` rebuilds only when PHP changes, so a slug that existed only
|    as a file would ship without a route.
| 2. No root-level path may equal a locale prefix (`vi`), and `ios`, `features`,
|    `databases`, `compare`, `integrations`, `pricing` and `brand` must never
|    join the database slugs. LocaleRoutingTest and SiteDataTest guard both.
| 3. The blog and integration slugs stay patterns: whether a post or an
|    integration exists in the requested locale is the registry's and the
|    controller's decision. Integrations come from resources/data/integrations.json,
|    which the sync replaces without a PHP change.
|
| `/` and `/vi` both render a section with id="pricing", because shipped Mac
| builds open `/?ref=…#pricing`.
|
| A route named `{page}.md` serves that page's markdown, and the registry
| gates it as that page (`PageEntry::MARKDOWN`).
|
*/

Route::get('/', HomeController::class)->name('landing.home');
Route::get('/download', DownloadController::class)->name('landing.download');
Route::get('/mac', [PlatformController::class, 'mac'])->name('landing.mac');
Route::get('/windows', [PlatformController::class, 'windows'])->name('landing.windows');
Route::get('/linux', [PlatformController::class, 'linux'])->name('landing.linux');
Route::get('/ios', IosController::class)->name('landing.ios');
Route::get('/pricing', PricingController::class)->name('landing.pricing');
Route::get('/faq', FaqController::class)->name('landing.faq');
Route::get('/about', AboutController::class)->name('landing.about');
Route::get('/security', SecurityController::class)->name('landing.security');
Route::get('/sponsors', SponsorsController::class)->name('landing.sponsors');
Route::get('/teams', TeamsController::class)->name('landing.teams');
Route::get('/roadmap', RoadmapController::class)->name('landing.roadmap');
Route::get('/black-friday', CampaignController::class)->name('landing.black-friday');
Route::get('/2026', Year2026Controller::class)->name('landing.year-2026');

Route::get('/privacy', [LegalController::class, 'privacy'])->name('landing.privacy');
Route::get('/terms', [LegalController::class, 'terms'])->name('landing.terms');
Route::get('/refund-policy', [LegalController::class, 'refundPolicy'])->name('landing.refundPolicy');
Route::get('/brand', [LegalController::class, 'brand'])->name('landing.brand');

Route::get('/privacy.md', [LegalController::class, 'markdown'])->name('landing.privacy.md');
Route::get('/terms.md', [LegalController::class, 'markdown'])->name('landing.terms.md');
Route::get('/refund-policy.md', [LegalController::class, 'markdown'])->name('landing.refundPolicy.md');
Route::get('/brand.md', [LegalController::class, 'markdown'])->name('landing.brand.md');

Route::get('/blog', [BlogController::class, 'index'])->name('landing.blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('landing.blog.show');
Route::get('/blog/{slug}.md', [BlogController::class, 'markdown'])
    ->where('slug', '[a-z0-9-]+')
    ->name('landing.blog.show.md');

Route::get('/features', [FeatureController::class, 'index'])->name('landing.features.index');
Route::get('/features/{slug}', [FeatureController::class, 'show'])
    ->whereIn('slug', FeatureSlugs::ALL)
    ->name('landing.features.show');

Route::get('/databases', [DatabaseController::class, 'index'])->name('landing.databases.index');

Route::get('/compare', [CompareController::class, 'index'])->name('landing.compare.index');
Route::get('/compare/{slug}', [CompareController::class, 'show'])
    ->whereIn('slug', CompareSlugs::ALL)
    ->name('landing.compare');

Route::get('/integrations', [IntegrationController::class, 'index'])->name('landing.integrations.index');
Route::get('/integrations/{slug}', [IntegrationController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('landing.integrations.show');

Route::get('/{slug}', [DatabaseController::class, 'show'])
    ->whereIn('slug', DatabaseSlugs::ALL)
    ->name('landing.databaseClient');
