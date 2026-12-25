import { usePage } from '@inertiajs/react';
import { BAND_NOTES } from '@/components/databases/engine-band';
import { requirementLine, windowsRequirementLine } from '@/components/download/format';
import { distributionFloor, distributionsText } from '@/components/download/linux-text';
import WindowsDownload from '@/components/download/windows-download';
import FeatureBand from '@/components/features/feature-band';
import { ClosingFrame } from '@/components/features/feature-closing';
import FeatureHero from '@/components/features/feature-hero';
import { factValues } from '@/components/features/model';
import MoreList from '@/components/features/more-list';
import RichText from '@/components/features/rich-text';
import { EngineWords } from '@/components/home/index-bands';
import type { PlatformPageProps } from '@/components/platforms/types';
import SEOHead from '@/components/seo/seo-head';
import AssetSlot, { useShownSlot } from '@/components/ui/asset-slot';
import { buttonClasses } from '@/components/ui/button';
import Container from '@/components/ui/container';
import LocaleLink from '@/components/ui/locale-link';
import { useRevealOnScroll } from '@/hooks/use-reveal-on-scroll';
import { LOCALES, useI18n } from '@/i18n';
import { trackDownload } from '@/lib/analytics';
import { architecturesText } from '@/lib/data/platforms';
import { PRICING } from '@/lib/data/pricing';
import { absoluteUrl, graph, linuxAppId, linuxAppNode, macAppId, macAppNode, organizationNode, webPageNode, windowsAppId, windowsAppNode } from '@/lib/structured-data';
import LandingLayout from '@/layouts/landing-layout';

const APP_ID = { mac: macAppId, windows: windowsAppId, linux: linuxAppId };

// `/mac`, `/windows` and `/linux` in every locale, on the bands feature pages and `/ios` share. A band stays only when
// it would be wrong or different on another system's page; what every app does is the feature pages'.
export default function Platform({ platform, content, requirement, labels, engines, facts, license, organizationProfiles, heroSizes }: PlatformPageProps) {
    const { canonicalBaseUrl } = usePage().props;
    const { locale, m, fmt, path } = useI18n();
    const shown = useShownSlot();
    useRevealOnScroll('main > section:not(#top)');

    const { id, requirements, storeUrl } = platform;
    const context = { labels, facts, values: factValues(facts, labels.number, m.common.list) };
    const system = requirements === null ? null : id === 'windows' ? windowsRequirementLine(requirements, m.platforms) : requirementLine(requirements, m.platforms);
    const caption = fmt(requirement, { requirement: system ?? '', distributions: distributionsText(platform, m.download) });
    const hero = shown(content.header.asset);

    // The Store opens the right build itself. The Mac's file depends on the chip and Linux takes commands, so both go
    // to their band on the download page.
    const action = (location: string) =>
        id === 'windows' && storeUrl !== null ? (
            <WindowsDownload href={storeUrl} variant="primary" location={location} caption={caption} />
        ) : (
            <div className="grid justify-items-start gap-3">
                <LocaleLink href={`/download#${id}`} onClick={() => trackDownload(location, id)} className={buttonClasses('primary', 'lg')}>
                    {id === 'linux' ? m.download.linuxCta : m.download.macCta}
                </LocaleLink>
                <p className="type-small text-muted-foreground">{caption}</p>
            </div>
        );

    const pageUrl = absoluteUrl(canonicalBaseUrl, path(`/${id}`));
    const installUrl = `${absoluteUrl(canonicalBaseUrl, path('/download'))}#${id}`;
    const jsonLdContext = { baseUrl: canonicalBaseUrl, inLanguage: LOCALES.supported[locale].hreflang };
    const operatingSystem = requirements?.systems.join(', ') ?? platform.deviceNames.join(', ');
    const app = (licenseUrl: string) => {
        const shared = { description: content.seo.description, operatingSystem, licenseUrl };

        if (id === 'mac') {
            return macAppNode(jsonLdContext, {
                ...shared,
                alternateName: m.seo.macApp.alternateName,
                subCategory: m.seo.macApp.subCategory,
                requirements: `${system}, ${architecturesText(m.platforms)}`,
                downloadUrl: installUrl,
            });
        }

        return (id === 'windows' ? windowsAppNode : linuxAppNode)(jsonLdContext, {
            ...shared,
            alternateName: id === 'windows' ? m.seo.windowsApp.alternateName : m.seo.linuxApp.alternateName,
            requirements: `${system ?? platform.distributions.map((distribution) => distributionFloor(distribution, m.download.linux)).join(', ')}; ${platform.architectures.join(', ')}`,
            installUrl,
            currency: PRICING.currency,
        });
    };
    const jsonLd = graph([
        organizationNode(canonicalBaseUrl, { description: m.seo.product.short, sameAs: organizationProfiles }),
        webPageNode(jsonLdContext, { url: pageUrl, name: content.seo.title, description: content.seo.description, about: APP_ID[id](canonicalBaseUrl) }),
        license !== null && app(license),
    ]);

    return (
        <LandingLayout>
            <SEOHead title={content.seo.title} titleTemplate={false} description={content.seo.description} jsonLd={jsonLd} />

            <FeatureHero title={content.header.title} lead={content.header.lead} actions={action(`${id}-page`)}>
                {hero !== null ? <AssetSlot id={hero} sizes={heroSizes} caption={false} priority /> : undefined}
            </FeatureHero>

            <section id="databases" aria-labelledby="databases-title" className="py-10 md:py-14">
                <Container>
                    <div className="grid gap-6 md:grid-cols-12 md:gap-x-8">
                        <h2 id="databases-title" className="text-sm leading-[1.3] font-medium tracking-[-0.006em] text-muted-foreground md:col-span-4 lg:col-span-3">
                            {content.databases.title}
                        </h2>
                        <div className="md:col-span-8 lg:col-span-9">
                            <EngineWords engines={engines}>
                                {content.databases.more !== undefined && (
                                    <li className="inline">
                                        <LocaleLink
                                            href="/databases"
                                            className="text-muted-foreground transition-colors duration-(--dur-tap) ease-(--ease-feedback) hover:text-foreground"
                                        >
                                            {content.databases.more}
                                        </LocaleLink>
                                    </li>
                                )}
                            </EngineWords>
                            <div className={`mt-6 max-w-[42rem] ${BAND_NOTES}`}>
                                {content.databases.notes.map((note) => (
                                    <p key={note}>
                                        <RichText text={note} values={context.values} />
                                    </p>
                                ))}
                            </div>
                        </div>
                    </div>
                </Container>
            </section>

            {content.bands.map((band) => (
                <FeatureBand key={band.id} band={band} context={context} />
            ))}

            <MoreList items={content.more} title={labels.more} context={context} />

            <ClosingFrame id="get" title={content.closing.title} sentence={content.closing.text}>
                {action(`${id}-page-end`)}
            </ClosingFrame>
        </LandingLayout>
    );
}
