import type { ReactNode } from 'react';
import { usePage } from '@inertiajs/react';
import { plainPageJsonLd } from '@/components/faq/structured-data';
import { BandFrame } from '@/components/features/feature-band';
import { ClosingFrame } from '@/components/features/feature-closing';
import FeatureHero from '@/components/features/feature-hero';
import HeroDevices from '@/components/home/hero-devices';
import SEOHead from '@/components/seo/seo-head';
import AssetSlot, { useShownSlot } from '@/components/ui/asset-slot';
import { buttonClasses } from '@/components/ui/button';
import CellGrid from '@/components/ui/cell-grid';
import DescriptionList, { DescriptionItem } from '@/components/ui/description-list';
import LocaleLink from '@/components/ui/locale-link';
import Section from '@/components/ui/section';
import TextLink, { textLinkClasses } from '@/components/ui/text-link';
import { useRevealOnScroll } from '@/hooks/use-reveal-on-scroll';
import { LOCALES, useI18n } from '@/i18n';
import { joinList } from '@/i18n/format';
import { trackDownload } from '@/lib/analytics';
import { FACTS } from '@/lib/data/facts';
import LandingLayout from '@/layouts/landing-layout';

type Year2026Content = Omit<typeof import('@data/content/en/year-2026.json'), 'platforms' | 'shipped'> & {
    platforms: { title: string };
    shipped: { title: string };
};

interface Month {
    month: string;
    short: string;
    name: string;
    count: number;
}

interface PlatformItem {
    id: string;
    name: string;
    date: string;
    dateFormatted: string;
    href: string;
    text: string;
}

interface ShippedItem {
    asset: string;
    title: string;
    text: string;
    date: string;
    dateFormatted: string;
    url: string;
}

interface DatabaseMonth {
    month: string;
    name: string;
    engines: { id: string; name: string; path: string | null }[];
}

type Numbers = Record<
    'date' | 'releases' | 'downloads' | 'installers' | 'updates' | 'stars' | 'pullRequests' | 'contributorPullRequests' | 'issues' | 'contributors',
    string
>;

interface Year2026Props {
    content: Year2026Content;
    numbers: Numbers;
    releasesByMonth: Month[];
    platforms: PlatformItem[];
    shipped: ShippedItem[];
    databases: DatabaseMonth[];
    organizationProfiles: string[];
}

const TILES = ['releases', 'downloads', 'stars', 'pullRequests', 'issues', 'contributors'] as const;

const BODY = 'text-[1.0625rem] leading-[1.55] tracking-[-0.011em] text-pretty text-foreground';
const CELL_WINDOW_SIZES = '(min-width: 1280px) 576px, (min-width: 768px) calc(50vw - 48px), calc(100vw - 32px)';

function ShippedCell({ item }: { item: ShippedItem }) {
    const asset = useShownSlot()(item.asset);

    return (
        <li>
            {asset !== null && <AssetSlot id={asset} sizes={CELL_WINDOW_SIZES} caption={false} className="mb-6" />}
            <p className="text-sm leading-[1.5] text-muted-foreground">
                <time dateTime={item.date}>{item.dateFormatted}</time>
            </p>
            <h3 className="type-h3 mt-1 text-foreground">
                <LocaleLink href={item.url} className={textLinkClasses('inline')}>
                    {item.title}
                </LocaleLink>
            </h3>
            <p className="mt-2 max-w-[52ch] text-base leading-[1.55] text-pretty text-muted-foreground">{item.text}</p>
        </li>
    );
}

// Each bar carries its own number, so the chart needs no axis and reads as a list without the bars.
function ReleaseChart({ months, label }: { months: Month[]; label: string }) {
    const most = Math.max(...months.map((month) => month.count));

    return (
        <ol aria-label={label} className="mt-10 grid h-56 auto-cols-fr grid-flow-col gap-1.5 md:h-72 md:gap-3">
            {months.map((month) => (
                <li key={month.month} className="flex min-w-0 flex-col justify-end text-center tabular-nums">
                    <span className="sr-only">{`${month.name}: ${month.count}`}</span>
                    {/* The room above the tallest bar is its number's. */}
                    <span aria-hidden="true" className="flex min-h-0 flex-1 flex-col justify-end pt-6">
                        <span className="relative block w-full rounded-t-[4px] bg-foreground forced-colors:bg-[CanvasText]" style={{ height: `${(month.count / most) * 100}%` }}>
                            <span className="absolute inset-x-0 bottom-full pb-1 text-[0.8125rem] leading-[1.3] font-medium text-foreground">{month.count}</span>
                        </span>
                    </span>
                    <span aria-hidden="true" className="border-t border-rule pt-2 text-xs leading-[1.4] text-muted-foreground">
                        {month.short}
                    </span>
                </li>
            ))}
        </ol>
    );
}

// `/2026`, in English only: a record of the first year. Every number is counted by scripts/year-2026.py, none is typed.
export default function Year2026({ content, numbers, releasesByMonth, platforms, shipped, databases, organizationProfiles }: Year2026Props) {
    const { canonicalBaseUrl } = usePage().props;
    const { locale, m, fmt, path } = useI18n();
    useRevealOnScroll('main > section:not(#top)');

    const crumbs = [
        { name: m.common.home, path: path('/') },
        { name: content.breadcrumb, path: path('/2026') },
    ];

    const firstDatabases = joinList(databases[0]?.engines.map((engine) => engine.name) ?? [], m.common.list);
    const databaseCount = databases.reduce((sum, month) => sum + month.engines.length, 0);

    const engineLinks = (engines: DatabaseMonth['engines']): ReactNode => (
        <ul className="flex flex-wrap gap-x-5 gap-y-1">
            {engines.map((engine) => (
                <li key={engine.id}>
                    {engine.path === null ? (
                        engine.name
                    ) : (
                        <LocaleLink href={engine.path} className="text-foreground decoration-rule-strong underline-offset-4 hover:underline">
                            {engine.name}
                        </LocaleLink>
                    )}
                </li>
            ))}
        </ul>
    );

    return (
        <LandingLayout>
            <SEOHead
                title={content.seo.title}
                titleTemplate={false}
                description={content.seo.description}
                jsonLd={plainPageJsonLd({
                    baseUrl: canonicalBaseUrl,
                    inLanguage: LOCALES.supported[locale].hreflang,
                    path: path('/2026'),
                    name: content.seo.title,
                    description: content.seo.description,
                    crumbs,
                    organization: { description: m.seo.product.short, sameAs: organizationProfiles },
                })}
            />

            <FeatureHero title={content.header.title} lead={content.header.lead} actions={null} settle={false}>
                <HeroDevices />
            </FeatureHero>

            <Section id="numbers" title={content.numbers.title} flush>
                <CellGrid as="dl" className="grid-cols-2 lg:grid-cols-3">
                    {TILES.map((id) => (
                        <div key={id} className="flex flex-col-reverse justify-end">
                            <dt className="mt-2 text-sm leading-[1.45] text-pretty text-muted-foreground">{content.numbers.tiles[id]}</dt>
                            <dd className="text-[1.75rem] leading-[1.1] font-[520] tracking-[-0.03em] text-foreground tabular-nums md:text-[2.75rem]">{numbers[id]}</dd>
                        </div>
                    ))}
                </CellGrid>
                <p className="type-small max-w-[72ch] py-6 text-pretty text-muted-foreground">
                    {fmt(content.numbers.note, { date: numbers.date, installers: numbers.installers, updates: numbers.updates })}
                </p>
            </Section>

            <Section id="platforms" title={content.platforms.title} flush>
                <CellGrid as="ol" className="sm:grid-cols-2 lg:grid-cols-4">
                    {platforms.map((item) => (
                        <li key={item.id}>
                            <p className="text-sm leading-[1.5] text-muted-foreground">
                                <time dateTime={item.date}>{item.dateFormatted}</time>
                            </p>
                            <h3 className="type-h3 mt-1 text-foreground">
                                <LocaleLink href={item.href} className={textLinkClasses('inline')}>
                                    {item.name}
                                </LocaleLink>
                            </h3>
                            <p className="mt-2 text-sm leading-[1.55] text-pretty text-muted-foreground">{item.text}</p>
                        </li>
                    ))}
                </CellGrid>
            </Section>

            <Section id="shipped" title={content.shipped.title} flush>
                <CellGrid as="ol" className="md:grid-cols-2">
                    {shipped.map((item) => (
                        <ShippedCell key={item.url} item={item} />
                    ))}
                </CellGrid>
            </Section>

            <BandFrame
                id="releases"
                title={content.releases.title}
                after={
                    <>
                        <ReleaseChart months={releasesByMonth} label={content.releases.chart} />
                        <p className="mt-6">
                            <TextLink href={FACTS.links.changelog} kind="standalone" external hrefLang="en">
                                {content.releases.changelog}
                            </TextLink>
                        </p>
                    </>
                }
            >
                <p className={BODY}>{content.releases.body}</p>
            </BandFrame>

            <BandFrame
                id="databases"
                title={content.databases.title}
                after={
                    <>
                        <DescriptionList className="mt-5">
                            {databases.map((month) => (
                                <DescriptionItem key={month.month} term={month.name} size="body" className="sm:grid-cols-[8rem_minmax(0,1fr)]">
                                    {engineLinks(month.engines)}
                                </DescriptionItem>
                            ))}
                        </DescriptionList>
                        <p className="mt-6">
                            <LocaleLink href="/databases" className={textLinkClasses('standalone')}>
                                {content.databases.link}
                            </LocaleLink>
                        </p>
                    </>
                }
            >
                <p className={BODY}>{fmt(content.databases.body, { first: firstDatabases, count: databaseCount })}</p>
            </BandFrame>

            <BandFrame id="thanks" title={content.thanks.title}>
                <p className={BODY}>{fmt(content.thanks.body, { contributors: numbers.contributors, pullRequests: numbers.contributorPullRequests })}</p>
                <p className="mt-6 flex flex-wrap gap-x-6 gap-y-3">
                    <TextLink href={`${FACTS.links.github}/graphs/contributors`} kind="standalone" external>
                        {content.thanks.contributors}
                    </TextLink>
                    <LocaleLink href="/sponsors" className={textLinkClasses('standalone')}>
                        {content.thanks.sponsors}
                    </LocaleLink>
                </p>
            </BandFrame>

            <ClosingFrame id="next" title={content.closing.title} sentence={content.closing.sentence}>
                <div className="flex flex-wrap items-center gap-x-6 gap-y-3">
                    <LocaleLink href="/download" onClick={() => trackDownload('year-2026')} className={buttonClasses('primary', 'lg', 'min-w-36')}>
                        {m.nav.download}
                    </LocaleLink>
                    <LocaleLink href="/roadmap" className="text-[0.9375rem] font-medium tracking-[-0.009em] text-foreground underline decoration-rule-strong underline-offset-4 hover:decoration-foreground">
                        {content.closing.roadmap}
                    </LocaleLink>
                </div>
            </ClosingFrame>
        </LandingLayout>
    );
}
