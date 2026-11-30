import type { ReactNode } from 'react';
import { usePage } from '@inertiajs/react';
import { Check, ChevronUp, X } from 'lucide-react';
import { plainPageJsonLd } from '@/components/faq/structured-data';
import SEOHead from '@/components/seo/seo-head';
import { accountHref } from '@/components/site/site-links';
import Badge from '@/components/ui/badge';
import { buttonClasses } from '@/components/ui/button';
import CellGrid from '@/components/ui/cell-grid';
import Container from '@/components/ui/container';
import Disclosure from '@/components/ui/disclosure';
import LocaleLink from '@/components/ui/locale-link';
import PageHeader from '@/components/ui/page-header';
import Section from '@/components/ui/section';
import StatusBadge, { type Status } from '@/components/ui/status-badge';
import TextLink, { textLinkClasses } from '@/components/ui/text-link';
import { useRoadmapVotes } from '@/hooks/use-roadmap-votes';
import { LOCALES, Trans, useI18n } from '@/i18n';
import { FACTS } from '@/lib/data/facts';
import { voteCount, type VoteCounts } from '@/lib/roadmap-votes';
import { cn } from '@/lib/utils';
import LandingLayout from '@/layouts/landing-layout';

type RoadmapContent = Omit<typeof import('@data/content/en/roadmap.json'), 'items' | 'updatedAt'>;

type Column = 'now' | 'next' | 'later';

type PlatformId = keyof RoadmapContent['platforms'];

type StatusId = keyof RoadmapContent['statuses'];

interface RoadmapItem {
    id: string;
    column: Column;
    status: StatusId | null;
    vote: boolean;
    platforms: PlatformId[];
    issues: number[];
    title: string;
    body: string;
}

interface ShippedPost {
    version: string;
    headline: string;
    description: string;
    date: string;
    dateFormatted: string;
    url: string;
}

interface Activity {
    releases: { count: number; days: number } | null;
    latest: { version: string; date: string; dateFormatted: string; url: string } | null;
    stars: string | null;
    contributors: string | null;
    users: { count: string; date: string; dateFormatted: string } | null;
}

interface RoadmapProps {
    content: RoadmapContent;
    updated: { date: string; formatted: string } | null;
    items: RoadmapItem[];
    activity: Activity;
    shipped: ShippedPost[];
    organizationProfiles: string[];
}

// The dot carries the colour, the word the meaning (design-system §5.3.8). Something you can install today is the
// success dot; work not yet out is the warning dot.
const STATUS_DOTS: Record<StatusId, Status> = { 'in-progress': 'warning', beta: 'success' };

// Later shows this many rows on a phone, the rest behind "Show all"; from 768px every row shows (app.css, `.roadmap-more`).
const LATER_SHOWN = 4;

const ISSUES_URL = `${FACTS.links.github.replace(/\/+$/, '')}/issues`;

const CELL_TITLE = 'text-base leading-[1.4] font-semibold tracking-[-0.011em] text-foreground';
const CELL_TEXT = 'mt-1.5 text-sm leading-[1.55] text-pretty text-muted-foreground';
const JUMP_LINK = 'rounded-[2px] text-foreground underline decoration-rule-strong underline-offset-4 hover:decoration-foreground';

function Glyph({ kind }: { kind: 'check' | 'cross' }) {
    const Icon = kind === 'check' ? Check : X;

    return <Icon aria-hidden="true" className={cn('mt-0.5 size-4 shrink-0', kind === 'check' ? 'text-foreground' : 'text-muted-foreground')} />;
}

// A promise or a refusal: the glyph, the commitment in bold with its key words first, one supporting line.
function Statement({ kind, item }: { kind: 'check' | 'cross'; item: { id: string; name: string; text: string } }) {
    return (
        <li id={item.id} className="flex scroll-mt-16 gap-3">
            <Glyph kind={kind} />
            <div className="min-w-0">
                <h3 className={CELL_TITLE}>{item.name}</h3>
                <p className={CELL_TEXT}>{item.text}</p>
            </div>
        </li>
    );
}

function Platforms({ item, content }: { item: RoadmapItem; content: RoadmapContent }) {
    if (item.platforms.length === 0) {
        return null;
    }

    return (
        <>
            {item.platforms.map((platform) => (
                <Badge key={platform} variant="outline">
                    {content.platforms[platform]}
                </Badge>
            ))}
        </>
    );
}

function Issues({ item, content }: { item: RoadmapItem; content: RoadmapContent }) {
    const { fmt } = useI18n();

    return (
        <>
            {item.issues.map((issue) => (
                <a
                    key={issue}
                    href={`${ISSUES_URL}/${issue}`}
                    aria-label={fmt(content.issue, { number: issue })}
                    className={cn(textLinkClasses('inline'), 'text-[0.8125rem] leading-[1.3] tabular-nums')}
                >
                    #{issue}
                </a>
            ))}
        </>
    );
}

function Meta({ item, content, className }: { item: RoadmapItem; content: RoadmapContent; className?: string }) {
    if (item.platforms.length === 0 && item.issues.length === 0) {
        return null;
    }

    return (
        <p className={cn('flex flex-wrap items-center gap-x-2 gap-y-1.5', className)}>
            <Platforms item={item} content={content} />
            <Issues item={item} content={content} />
        </p>
    );
}

// The site cannot know whether this reader voted (no cookies), so the control has no pressed state. It links to the
// portal, which signs the reader in and records the vote. A count shows from one vote up; otherwise it reads "Vote".
function VoteControl({ item, counts, content }: { item: RoadmapItem; counts: VoteCounts | null; content: RoadmapContent['vote'] }) {
    const { locale, fmt, plural } = useI18n();
    const count = voteCount(counts, item.id);

    return (
        <a
            href={accountHref(locale, `/roadmap?item=${encodeURIComponent(item.id)}`)}
            aria-label={count === null ? fmt(content.accessible, { title: item.title }) : plural(content.accessibleCount, count, { title: item.title, count })}
            className={buttonClasses('secondary', 'sm', 'w-[4.5rem] shrink-0 gap-1 px-2 tabular-nums')}
        >
            <ChevronUp aria-hidden="true" className="size-4" />
            {count === null ? content.label : count.toLocaleString('en-US')}
        </a>
    );
}

function Row({ item, counts, content }: { item: RoadmapItem; counts: VoteCounts | null; content: RoadmapContent }) {
    return (
        <li id={item.id} className="flex scroll-mt-16 items-start gap-4 border-t border-rule py-4">
            <div className="min-w-0 flex-1">
                <h3 className="text-[0.9375rem] leading-[1.4] font-semibold tracking-[-0.009em] text-foreground">{item.title}</h3>
                <p className="mt-1 text-sm leading-[1.5] text-pretty text-muted-foreground">{item.body}</p>
                <Meta item={item} content={content} className="mt-2" />
            </div>
            {item.vote && <VoteControl item={item} counts={counts} content={content.vote} />}
        </li>
    );
}

// One column of the plan as a cell: its heading with the count, then ruled rows from wall to wall (`cell-rows`).
function PlanList({ column, items, counts, content }: { column: 'next' | 'later'; items: RoadmapItem[]; counts: VoteCounts | null; content: RoadmapContent }) {
    const { fmt } = useI18n();
    const collapsible = column === 'later' && items.length > LATER_SHOWN;
    const shown = collapsible ? items.slice(0, LATER_SHOWN) : items;
    const rest = collapsible ? items.slice(LATER_SHOWN) : [];

    return (
        <div id={column} className="scroll-mt-16 py-0 md:py-0 xl:py-0">
            <h2 id={`${column}-title`} className="type-h3 py-6 text-foreground md:py-8">
                {fmt(content.columns.count, { title: content.columns[column], count: items.length })}
            </h2>
            <ul className="cell-rows">
                {shown.map((item) => (
                    <Row key={item.id} item={item} counts={counts} content={content} />
                ))}
            </ul>
            {collapsible && (
                <Disclosure
                    className="roadmap-more"
                    summary={fmt(content.columns.more, { count: items.length })}
                    summaryClassName="-mx-(--cell-bleed) flex border-t border-rule px-(--cell-bleed) py-4"
                    bodyClassName=""
                >
                    <ul className="cell-rows">
                        {rest.map((item) => (
                            <Row key={item.id} item={item} counts={counts} content={content} />
                        ))}
                    </ul>
                </Disclosure>
            )}
        </div>
    );
}

// `/roadmap`, in English only. It answers what a buyer asks before paying: what the license promises, whether the
// project is alive, what is being built and what will not be. No dates for anything not yet shipped.
export default function Roadmap({ content, updated, items, activity, shipped, organizationProfiles }: RoadmapProps) {
    const { canonicalBaseUrl } = usePage().props;
    const { locale, m, fmt, path } = useI18n();
    const counts = useRoadmapVotes(items.filter((item) => item.vote).map((item) => item.id));

    const crumbs = [
        { name: m.common.home, path: path('/') },
        { name: content.breadcrumb, path: path('/roadmap') },
    ];

    const column = (id: Column): RoadmapItem[] => items.filter((item) => item.column === id);
    const now = column('now');
    const promises = content.promises.items.map((item) => ({ ...item, text: fmt(item.text, { license: FACTS.openSource.license }) }));

    const tiles: { id: string; value: ReactNode; label: string }[] = [
        ...(activity.releases !== null ? [{ id: 'releases', value: String(activity.releases.count), label: fmt(content.activity.releases, { days: activity.releases.days }) }] : []),
        ...(activity.latest !== null
            ? [
                  {
                      id: 'latest',
                      value: (
                          <a href={activity.latest.url} className={textLinkClasses('inline')}>
                              {activity.latest.version}
                          </a>
                      ),
                      label: fmt(content.activity.latest, { date: activity.latest.dateFormatted }),
                  },
              ]
            : []),
        ...(activity.stars !== null ? [{ id: 'stars', value: activity.stars, label: content.activity.stars }] : []),
        ...(activity.contributors !== null ? [{ id: 'contributors', value: activity.contributors, label: content.activity.contributors }] : []),
        ...(activity.users !== null ? [{ id: 'users', value: activity.users.count, label: fmt(content.activity.users, { date: activity.users.dateFormatted }) }] : []),
    ];

    const jumps = [
        { href: '#now', label: content.header.jumps.now },
        { href: '#next-and-later', label: content.header.jumps.nextAndLater },
        { href: '#not-doing', label: content.header.jumps.notDoing },
        { href: '#shipped', label: content.header.jumps.shipped },
    ];

    const discussions = {
        discussions: (text: string) => (
            <TextLink href={FACTS.links.discussions} external>
                {text}
            </TextLink>
        ),
    };

    return (
        <LandingLayout>
            <SEOHead
                title={content.seo.title}
                description={content.seo.description}
                jsonLd={plainPageJsonLd({
                    baseUrl: canonicalBaseUrl,
                    inLanguage: LOCALES.supported[locale].hreflang,
                    path: path('/roadmap'),
                    name: content.seo.title,
                    description: content.seo.description,
                    crumbs,
                    organization: { description: m.seo.product.short, sameAs: organizationProfiles },
                })}
            />

            <PageHeader
                title={content.header.title}
                lead={content.header.lead}
                meta={updated !== null ? <time dateTime={updated.date}>{fmt(content.header.updated, { date: updated.formatted })}</time> : undefined}
            >
                <nav aria-label={content.header.jump}>
                    <ul className="flex flex-wrap gap-x-5 gap-y-2 text-[0.9375rem] leading-[1.4] font-medium">
                        {jumps.map((jump) => (
                            <li key={jump.href}>
                                <a href={jump.href} className={JUMP_LINK}>
                                    {jump.label}
                                </a>
                            </li>
                        ))}
                    </ul>
                </nav>
                <p className="type-small mt-4 text-muted-foreground">{content.header.statuses}</p>
            </PageHeader>

            <Section id="promises" title={content.promises.title} flush>
                <CellGrid as="ul" className="md:grid-cols-2">
                    {promises.map((item) => (
                        <Statement key={item.id} kind="check" item={item} />
                    ))}
                </CellGrid>
            </Section>

            {(tiles.length > 0 || shipped.length > 0) && (
                <Section id="activity" title={content.activity.title} flush>
                    <CellGrid density="compact" className="grid-cols-2 sm:grid-cols-3 lg:grid-cols-5">
                        {tiles.map((tile) => (
                            <div key={tile.id} id={`activity-${tile.id}`}>
                                <p className="text-[1.75rem] leading-[1.1] font-[520] tracking-[-0.02em] text-foreground tabular-nums md:text-[2rem]">{tile.value}</p>
                                <p className="mt-1.5 text-[0.8125rem] leading-[1.4] text-pretty text-muted-foreground">{tile.label}</p>
                            </div>
                        ))}
                        <div id="shipped" className="col-span-full scroll-mt-16 pb-0 md:pb-0 xl:pb-0">
                            <h3 className="type-h3 text-foreground">{content.shipped.title}</h3>
                            {shipped.length > 0 && (
                                <ol className="cell-rows mt-4">
                                    {shipped.map((post) => (
                                        <li key={post.url} className="grid gap-x-8 gap-y-1 border-t border-rule py-4 sm:grid-cols-[9rem_minmax(0,1fr)]">
                                            <p className="text-sm leading-[1.5] text-muted-foreground tabular-nums">
                                                <time dateTime={post.date}>{post.dateFormatted}</time>
                                            </p>
                                            <div className="min-w-0">
                                                <p className="text-[0.9375rem] leading-[1.4] font-semibold text-foreground">
                                                    <LocaleLink href={post.url} className={textLinkClasses('inline')}>
                                                        {post.version !== '' ? `${post.version} · ${post.headline}` : post.headline}
                                                    </LocaleLink>
                                                </p>
                                                <p className="mt-1 text-sm leading-[1.5] text-pretty text-muted-foreground">{post.description}</p>
                                            </div>
                                        </li>
                                    ))}
                                </ol>
                            )}
                            <p className="cell-rows">
                                <span className="block border-t border-rule py-4">
                                    <TextLink href={FACTS.links.changelog} kind="standalone" external hrefLang="en">
                                        {content.shipped.changelog}
                                    </TextLink>
                                </span>
                            </p>
                        </div>
                    </CellGrid>
                </Section>
            )}

            <Section id="now" title={fmt(content.columns.count, { title: content.columns.now, count: now.length })} flush>
                <CellGrid as="ul" className="md:grid-cols-2">
                    {now.map((item) => (
                        <li key={item.id} id={item.id} className="scroll-mt-16">
                            {item.status !== null && <StatusBadge status={STATUS_DOTS[item.status]}>{content.statuses[item.status]}</StatusBadge>}
                            <h3 className="type-h3 mt-3 text-foreground">{item.title}</h3>
                            <p className="mt-2 text-sm leading-[1.55] text-pretty text-muted-foreground">{item.body}</p>
                            <Meta item={item} content={content} className="mt-4" />
                        </li>
                    ))}
                </CellGrid>
            </Section>

            <section id="next-and-later" aria-label={content.columns.nextAndLater} className="scroll-mt-16">
                <Container>
                    <CellGrid className="lg:grid-cols-2">
                        <PlanList column="next" items={column('next')} counts={counts} content={content} />
                        <PlanList column="later" items={column('later')} counts={counts} content={content} />
                    </CellGrid>
                    <div className="py-8 md:py-10 xl:py-12">
                        <p className="type-small max-w-[56ch] text-pretty text-muted-foreground">{content.vote.note}</p>
                        <p className="type-small mt-2 max-w-[56ch] text-pretty text-muted-foreground">
                            <Trans text={content.vote.suggest} tags={discussions} />
                        </p>
                    </div>
                </Container>
            </section>

            <Section id="not-doing" title={content.notDoing.title} flush>
                <CellGrid as="ul" className="md:grid-cols-2">
                    {content.notDoing.items.map((item) => (
                        <Statement key={item.id} kind="cross" item={item} />
                    ))}
                </CellGrid>
            </Section>
        </LandingLayout>
    );
}
