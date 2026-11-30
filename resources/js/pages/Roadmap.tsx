import type { ReactNode } from 'react';
import { usePage } from '@inertiajs/react';
import { plainPageJsonLd } from '@/components/faq/structured-data';
import { BandFrame } from '@/components/features/feature-band';
import FeatureHero from '@/components/features/feature-hero';
import SEOHead from '@/components/seo/seo-head';
import { accountHref } from '@/components/site/site-links';
import { buttonClasses } from '@/components/ui/button';
import DescriptionList, { DescriptionItem } from '@/components/ui/description-list';
import LocaleLink from '@/components/ui/locale-link';
import TextLink, { textLinkClasses } from '@/components/ui/text-link';
import { useRevealOnScroll } from '@/hooks/use-reveal-on-scroll';
import { useRoadmapVotes } from '@/hooks/use-roadmap-votes';
import { LOCALES, Trans, useI18n } from '@/i18n';
import { FACTS } from '@/lib/data/facts';
import { voteCount, type VoteCounts } from '@/lib/roadmap-votes';
import LandingLayout from '@/layouts/landing-layout';

type RoadmapContent = Omit<typeof import('@data/content/en/roadmap.json'), 'items'>;

type Column = 'now' | 'next' | 'later';

interface RoadmapItem {
    id: string;
    column: Column;
    vote: boolean;
    title: string;
    body: string;
}

interface ShippedPost {
    title: string;
    description: string;
    date: string;
    dateFormatted: string;
    url: string;
    notes: string | null;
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
    items: RoadmapItem[];
    activity: Activity;
    shipped: ShippedPost[];
    organizationProfiles: string[];
}

const COLUMNS: Column[] = ['now', 'next', 'later'];

const TITLE = 'text-[1.0625rem] leading-[1.35] font-semibold tracking-[-0.012em] text-foreground';
const TEXT = 'mt-2 text-base leading-[1.55] text-pretty text-muted-foreground';
const LEAD = 'text-[1.0625rem] leading-[1.55] tracking-[-0.011em] text-pretty text-foreground';

function Named({ items }: { items: { id: string; name: string; text: string }[] }) {
    return (
        <ul className="grid gap-x-10 gap-y-8 sm:grid-cols-2">
            {items.map((item) => (
                <li key={item.id} id={item.id} className="scroll-mt-16">
                    <h3 className={TITLE}>{item.name}</h3>
                    <p className={TEXT}>{item.text}</p>
                </li>
            ))}
        </ul>
    );
}

// The vote is a plain link: the portal signs the reader in and records it there. This page cannot know whether they
// already voted, so it never says so. The count appears only once tablepro-cloud has answered.
function Vote({ item, counts, content }: { item: RoadmapItem; counts: VoteCounts | null; content: RoadmapContent['vote'] }) {
    const { locale, fmt, plural } = useI18n();
    const count = voteCount(counts, item.id);

    return (
        <p className="mt-3 flex flex-wrap items-center gap-x-3 gap-y-2">
            <a
                href={accountHref(locale, `/roadmap?item=${encodeURIComponent(item.id)}`)}
                aria-label={fmt(content.accessible, { title: item.title })}
                className={buttonClasses('secondary', 'sm')}
            >
                {content.label}
            </a>
            {count !== null && <span className="type-small text-muted-foreground tabular-nums">{plural(content.count, count, { count })}</span>}
        </p>
    );
}

// `/roadmap`, in English only. It answers what a buyer asks before paying: what the license promises, whether the
// project is active, what is being built and what will not be. No dates for anything not yet shipped.
export default function Roadmap({ content, items, activity, shipped, organizationProfiles }: RoadmapProps) {
    const { canonicalBaseUrl } = usePage().props;
    const { locale, m, fmt, path } = useI18n();
    const counts = useRoadmapVotes(items.filter((item) => item.vote).map((item) => item.id));
    useRevealOnScroll('main > section:not(#top)');

    const crumbs = [
        { name: m.common.home, path: path('/') },
        { name: content.breadcrumb, path: path('/roadmap') },
    ];

    const promises = content.promises.items.map((item) => ({ ...item, text: fmt(item.text, { license: FACTS.openSource.license }) }));

    const tags = {
        notes: (text: string) =>
            activity.latest === null ? (
                text
            ) : (
                <TextLink href={activity.latest.url} external>
                    {text}
                </TextLink>
            ),
        discussions: (text: string) => (
            <TextLink href={FACTS.links.discussions} external>
                {text}
            </TextLink>
        ),
    };

    const rows: { term: string; value: ReactNode }[] = [
        ...(activity.releases !== null ? [{ term: fmt(content.activity.releases, { days: activity.releases.days }), value: String(activity.releases.count) }] : []),
        ...(activity.latest !== null
            ? [
                  {
                      term: content.activity.latest,
                      value: (
                          <Trans
                              text={content.activity.latestText}
                              tags={tags}
                              values={{ version: activity.latest.version, date: activity.latest.dateFormatted }}
                          />
                      ),
                  },
              ]
            : []),
        ...(activity.stars !== null ? [{ term: content.activity.stars, value: activity.stars }] : []),
        ...(activity.contributors !== null ? [{ term: content.activity.contributors, value: activity.contributors }] : []),
        ...(activity.users !== null
            ? [{ term: content.activity.users, value: fmt(content.activity.usersText, { count: activity.users.count, date: activity.users.dateFormatted }) }]
            : []),
    ];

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

            <FeatureHero title={content.header.title} lead={content.header.lead} actions={null} />

            <BandFrame id="promises" title={content.promises.title}>
                <Named items={promises} />
            </BandFrame>

            {rows.length > 0 && (
                <BandFrame id="activity" title={content.activity.title}>
                    <DescriptionList>
                        {rows.map((row) => (
                            <DescriptionItem key={row.term} term={row.term} size="body">
                                <span className="tabular-nums">{row.value}</span>
                            </DescriptionItem>
                        ))}
                    </DescriptionList>
                </BandFrame>
            )}

            {COLUMNS.map((column) => (
                <BandFrame key={column} id={column} title={content.columns[column].title}>
                    <p className={LEAD}>{content.columns[column].lead}</p>
                    {column === 'next' && <p className="type-small mt-2 text-muted-foreground">{content.vote.how}</p>}
                    <ul className="mt-8 grid gap-x-10 gap-y-8 sm:grid-cols-2">
                        {items
                            .filter((item) => item.column === column)
                            .map((item) => (
                                <li key={item.id} id={item.id} className="scroll-mt-16">
                                    <h3 className={TITLE}>{item.title}</h3>
                                    <p className={TEXT}>{item.body}</p>
                                    {item.vote && <Vote item={item} counts={counts} content={content.vote} />}
                                </li>
                            ))}
                    </ul>
                    {column === 'later' && (
                        <p className="type-body mt-8 text-pretty text-muted-foreground">
                            <Trans text={content.vote.suggest} tags={tags} />
                        </p>
                    )}
                </BandFrame>
            ))}

            <BandFrame id="not-doing" title={content.notDoing.title}>
                <Named items={content.notDoing.items} />
            </BandFrame>

            <BandFrame id="shipped" title={content.shipped.title}>
                {shipped.length > 0 && (
                    <ul className="grid gap-8">
                        {shipped.map((post) => (
                            <li key={post.url}>
                                <p className="type-small text-muted-foreground">
                                    <time dateTime={post.date}>{post.dateFormatted}</time>
                                </p>
                                <h3 className={`mt-1 ${TITLE}`}>
                                    <LocaleLink href={post.url} className={textLinkClasses('inline')}>
                                        {post.title}
                                    </LocaleLink>
                                </h3>
                                <p className={TEXT}>{post.description}</p>
                                {post.notes !== null && (
                                    <p className="mt-2">
                                        <TextLink href={post.notes} kind="standalone" external>
                                            {content.shipped.notes}
                                        </TextLink>
                                    </p>
                                )}
                            </li>
                        ))}
                    </ul>
                )}
                <p className={shipped.length > 0 ? 'mt-8' : undefined}>
                    <TextLink href={FACTS.links.changelog} kind="standalone" external hrefLang="en">
                        {content.shipped.changelog}
                    </TextLink>
                </p>
            </BandFrame>
        </LandingLayout>
    );
}
