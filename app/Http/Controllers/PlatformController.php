<?php

namespace App\Http\Controllers;

use App\Services\Content\SiteFacts;
use App\Services\Releases\PlatformCatalog;
use App\Support\Assets\AssetManifest;
use App\Support\Content\ContentRepository;
use App\Support\Features\FeatureFacts;
use Illuminate\Support\Facades\App;
use Inertia\Inertia;
use Inertia\Response;

// `/mac`, `/windows` and `/linux`: what the app does with its system. `/ios` has a page of its own, and installing is
// `/download`'s. The parts follow the feature pages' schema and share their labels.
class PlatformController extends Controller
{
    public const STORE_CAMPAIGN = 'platform-page';

    // The words under the button are the download page's own.
    private const REQUIREMENT = ['mac' => 'requires', 'windows' => 'windows', 'linux' => 'linux'];

    public function __construct(
        private readonly ContentRepository $content,
        private readonly PlatformCatalog $platforms,
        private readonly SiteFacts $facts,
        private readonly FeatureFacts $featureFacts,
        private readonly AssetManifest $assets,
    ) {}

    public function mac(): Response
    {
        return $this->page('mac');
    }

    public function windows(): Response
    {
        return $this->page('windows');
    }

    public function linux(): Response
    {
        return $this->page('linux');
    }

    private function page(string $id): Response
    {
        abort_unless($this->platforms->isReleased($id), 404);

        $locale = App::getLocale();
        $platform = $this->platforms->find($id) ?? [];
        $page = $this->content->page($id, $locale);
        $store = $this->platforms->destination($id, 'microsoft-store')['url'] ?? null;

        return Inertia::render('Platform', [
            'platform' => [
                'id' => $id,
                'deviceNames' => $platform['deviceNames'] ?? [],
                'requirements' => $id === 'linux' ? null : ($this->platforms->summary($id)['requirements'] ?? null),
                'architectures' => $platform['architectures'] ?? [],
                'distributions' => $id === 'linux' ? ($this->platforms->linuxSummary()['distributions'] ?? []) : [],
                'storeUrl' => is_string($store) ? "{$store}?cid=" . self::STORE_CAMPAIGN : null,
            ],
            'content' => $page,
            'requirement' => $this->content->page('download', $locale)['hero'][self::REQUIREMENT[$id]],
            'labels' => $this->content->page('features/index', $locale)['labels'] ?? [],
            'engines' => $this->facts->desktopEngines($id),
            'facts' => $this->featureFacts->for($page),
            'license' => $this->facts->links()['license'],
            'organizationProfiles' => $this->facts->organizationProfiles(),
            'heroSizes' => FeatureController::HERO_SIZES,
            'lcpAsset' => $this->assets->lcpDescriptor($page['header']['asset'], $locale, priority: true, sizes: FeatureController::HERO_SIZES),
        ]);
    }
}
