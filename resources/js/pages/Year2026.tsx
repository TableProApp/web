import { useEffect, useRef, useState, type ReactNode } from 'react';
import SEOHead from '@/components/seo/seo-head';
import LocaleLink from '@/components/ui/locale-link';
import LandingLayout from '@/layouts/landing-layout';
import '../../css/wrapped.css';

type Content = typeof import('@data/content/en/year-2026.json');

interface Stats {
    repo: { firstCommit: string; stars: number; forks: number };
    releases: {
        stable: number;
        beta: number;
        cadenceDays: number;
        first: { version: string; date: string };
        latest: { version: string; date: string };
    };
    activity: {
        commits: number;
        prsMerged: number;
        issuesClosed: number;
        issuesOpened: number;
        contributors: number;
        commitsByMonth: number[];
    };
    code: { totalLines: number; byLanguage: Array<{ language: string; lines: number }> };
    languages: number;
    metrics: { activeInstalls: number };
    estimates: {
        grounded: { agentPrPercent: number; agentHours: number; aiCostUsd: number };
        rough: { fleetQueries: number };
    };
}

interface Engine {
    name: string;
    category: string;
}

interface Platform {
    id: string;
    status: string;
    date: string | null;
}

interface Props {
    content: Content;
    stats: Stats;
    engines: Engine[];
    platforms: Platform[];
}

const nf = new Intl.NumberFormat('en-US');
const monthFmt = new Intl.DateTimeFormat('en-US', { month: 'short', day: 'numeric' });

const PLATFORM_NAMES: Record<string, string> = {
    mac: 'macOS',
    ios: 'iOS',
    windows: 'Windows',
    linux: 'Linux',
    android: 'Android',
};

/** A short date, formatted once so the server render and the browser agree. */
function shortDate(iso: string): string {
    const [y, m, d] = iso.split('-').map(Number);

    return monthFmt.format(new Date(Date.UTC(y, m - 1, d)));
}

/** "1.74M", "800K", "216". Millions keep two decimals, thousands round. */
function compact(value: number): string {
    if (value >= 1_000_000) {
        return `${(value / 1_000_000).toFixed(2).replace(/\.?0+$/, '')}M`;
    }

    if (value >= 1_000) {
        return `${Math.round(value / 1_000)}K`;
    }

    return String(value);
}

function titleCase(slug: string): string {
    return slug
        .split('-')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

function prefersReducedMotion(): boolean {
    return typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

/** Fires once when the element first scrolls into view. */
function useInView<T extends HTMLElement>(): [React.RefObject<T | null>, boolean] {
    const ref = useRef<T>(null);
    const [seen, setSeen] = useState(false);

    useEffect(() => {
        if (seen || !ref.current || typeof IntersectionObserver === 'undefined') {
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                if (entries.some((entry) => entry.isIntersecting)) {
                    setSeen(true);
                    observer.disconnect();
                }
            },
            { threshold: 0.3 },
        );

        observer.observe(ref.current);

        return () => observer.disconnect();
    }, [seen]);

    return [ref, seen];
}

/** Counts up to an integer when it scrolls in; renders the final value server-side. */
function CountUp({ value, className }: { value: number; className?: string }) {
    const [ref, inView] = useInView<HTMLSpanElement>();
    const [shown, setShown] = useState(value);

    useEffect(() => {
        if (!inView || prefersReducedMotion()) {
            return;
        }

        let frame = 0;
        const start = performance.now();
        const duration = 1100;

        const step = (now: number) => {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            setShown(Math.round(value * eased));

            if (p < 1) {
                frame = requestAnimationFrame(step);
            }
        };

        setShown(0);
        frame = requestAnimationFrame(step);

        return () => cancelAnimationFrame(frame);
    }, [inView, value]);

    return (
        <span ref={ref} className={className}>
            {nf.format(shown)}
        </span>
    );
}

/** A section eyebrow that reveals on scroll, with an optional right-aligned meta. */
function Eyebrow({ label, meta }: { label: string; meta?: string }) {
    const [ref, inView] = useInView<HTMLDivElement>();

    return (
        <div
            ref={ref}
            className={`wr-reveal ${inView ? 'is-in' : ''} mb-7 flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2`}
        >
            <span className="flex items-center gap-3 font-mono text-xs font-medium tracking-[0.16em] uppercase">
                <span aria-hidden className="h-[3px] w-8 bg-accent" />
                {label}
            </span>
            {meta ? <span className="font-mono text-[11px] tracking-widest text-muted-foreground uppercase">{meta}</span> : null}
        </div>
    );
}

function SectionTitle({ children }: { children: ReactNode }) {
    const [ref, inView] = useInView<HTMLHeadingElement>();

    return (
        <h2
            ref={ref}
            className={`wr-reveal ${inView ? 'is-in' : ''} wr-grotesk max-w-[18ch] text-[clamp(1.75rem,4.4vw,3.25rem)] leading-[0.98] font-black tracking-[-0.02em] text-balance`}
        >
            {children}
        </h2>
    );
}

const RULE = 'border-foreground';

export default function Year2026({ content, stats, engines, platforms }: Props) {
    const rootRef = useRef<HTMLDivElement>(null);

    // Hide-then-reveal only runs when IntersectionObserver is there to reveal it.
    useEffect(() => {
        if (typeof IntersectionObserver !== 'undefined') {
            rootRef.current?.classList.add('wr-js');
        }
    }, []);

    const { hero, cadence, scale, platforms: pf, engines: eng, features, languages, reach, build, users, footer } = content;
    const est = stats.estimates;

    const commitsMax = Math.max(...stats.activity.commitsByMonth);
    const peakMonth = stats.activity.commitsByMonth.indexOf(commitsMax);
    const categories = [...new Set(engines.map((e) => e.category))];
    const locTotal = stats.code.totalLines;

    const estimateCards = [
        { value: `~${est.grounded.agentPrPercent}%`, ...build.cards[0] },
        { value: `~${compact(est.grounded.agentHours)} h`, ...build.cards[1] },
        { value: `~$${compact(est.grounded.aiCostUsd)}`, ...build.cards[2] },
    ];

    return (
        <LandingLayout>
            <SEOHead title={content.seo.title} description={content.seo.description} />

            <div ref={rootRef} className="wr bg-background text-foreground">
                <div className="mx-auto w-full max-w-[1180px] px-6 md:px-8">
                    {/* Hero */}
                    <header className={`border-b-[3px] pt-8 pb-10 ${RULE}`}>
                        <div className="flex items-baseline justify-between border-b-[3px] pb-3 font-mono text-xs tracking-[0.14em] uppercase text-muted-foreground">
                            <span>{hero.kicker}</span>
                            <span className="text-accent-text">MMXXVI / 2026</span>
                        </div>
                        <div className="flex flex-wrap items-end gap-x-10 gap-y-4 pt-6">
                            <CountUp
                                value={stats.releases.stable}
                                className="wr-display wr-tnum text-[clamp(7rem,32vw,20rem)] leading-[0.78]"
                            />
                            <div className="max-w-[30ch] pb-2">
                                <div className="wr-grotesk text-[clamp(1.6rem,3.4vw,2.9rem)] leading-[0.98] font-black tracking-[-0.01em] uppercase">
                                    {hero.metricLabel}
                                    <br />
                                    {hero.metricYear}
                                </div>
                                <p className="mt-4 text-[15px] leading-relaxed text-muted-foreground">{hero.lead}</p>
                            </div>
                        </div>
                        <div className={`mt-6 grid grid-cols-1 border-t-[3px] font-mono sm:grid-cols-3 ${RULE}`}>
                            <ArcCell label={hero.arc.first} value={`${stats.releases.first.version} · ${shortDate(stats.releases.first.date)}`} first />
                            <ArcCell label={hero.arc.latest} value={`${stats.releases.latest.version} · ${shortDate(stats.releases.latest.date)}`} />
                            <ArcCell label={hero.arc.journey} value={`0 → ${stats.releases.latest.version}`} />
                        </div>
                    </header>

                    {/* Cadence */}
                    <Section>
                        <Eyebrow label={cadence.eyebrow} meta={`${stats.releases.stable} stable · ${stats.releases.beta} beta`} />
                        <div className="grid grid-cols-1 items-end gap-x-14 gap-y-8 lg:grid-cols-[0.8fr_2fr]">
                            <div>
                                <div className="wr-display wr-tnum text-[clamp(4.5rem,11vw,9.5rem)] leading-[0.82] text-accent">
                                    {stats.releases.cadenceDays}
                                </div>
                                <div className="wr-grotesk mt-1.5 text-lg font-black tracking-[-0.01em] uppercase">{cadence.unit}</div>
                                <p className="mt-3.5 max-w-[34ch] text-[15px] text-muted-foreground">{cadence.note}</p>
                            </div>
                            <Histogram data={stats.activity.commitsByMonth} max={commitsMax} peak={peakMonth} />
                        </div>
                    </Section>

                    {/* Scale */}
                    <Section>
                        <Eyebrow label={scale.eyebrow} meta={scale.meta} />
                        <SectionTitle>{scale.title}</SectionTitle>
                        <div className={`mt-7 grid grid-cols-1 border-t-[3px] border-l-[3px] sm:grid-cols-2 xl:grid-cols-4 ${RULE}`}>
                            <StatCell value={<CountUp value={stats.activity.commits} />} label={scale.commits} />
                            <StatCell value={<CountUp value={stats.activity.prsMerged} />} label={scale.prs} accent />
                            <StatCell
                                value={<CountUp value={stats.activity.issuesClosed} />}
                                label={scale.issues}
                                note={scale.issuesNote.replace('{opened}', nf.format(stats.activity.issuesOpened))}
                            />
                            <StatCell value={<CountUp value={stats.activity.contributors} />} label={scale.contributors} note={scale.contributorsNote} />
                        </div>
                        <div className="mt-7">
                            <div className="flex justify-between font-mono text-[11px] tracking-widest text-muted-foreground uppercase">
                                <span>~{compact(locTotal)} {scale.locLabel}</span>
                                <span>{scale.locScale}</span>
                            </div>
                            <div
                                className={`mt-2.5 flex h-10 border-[3px] ${RULE}`}
                                role="img"
                                aria-label={stats.code.byLanguage.map((l) => `${l.language} ${compact(l.lines)}`).join(', ')}
                            >
                                {stats.code.byLanguage.map((lang, i) => (
                                    <div
                                        key={lang.language}
                                        className={`${i > 0 ? `border-l-[3px] ${RULE}` : ''} ${LOC_FILL[i]}`}
                                        style={{ flexGrow: lang.lines }}
                                    />
                                ))}
                            </div>
                            <div className="mt-3 flex flex-wrap gap-x-6 gap-y-2 font-mono text-xs text-muted-foreground">
                                {stats.code.byLanguage.map((lang, i) => (
                                    <span key={lang.language} className="inline-flex items-center gap-2">
                                        <span aria-hidden className={`inline-block h-3 w-3 ${LOC_FILL[i]}`} />
                                        {lang.language} · {compact(lang.lines)}
                                    </span>
                                ))}
                            </div>
                        </div>
                    </Section>

                    {/* Platforms */}
                    <Section>
                        <Eyebrow label={pf.eyebrow} />
                        <SectionTitle>{pf.title}</SectionTitle>
                        <table className={`mt-7 w-full border-collapse border-t-[3px] ${RULE}`}>
                            <tbody>
                                {platforms.map((p) => {
                                    const row = pf.rows[p.id as keyof typeof pf.rows];
                                    const status = pf.status[p.status as keyof typeof pf.status] ?? p.status;

                                    return (
                                        <tr key={p.id} className={`border-b-[3px] ${RULE}`}>
                                            <td className="w-20 py-5 align-middle font-mono text-[13px] text-muted-foreground whitespace-nowrap">
                                                {p.date ? shortDate(p.date) : ''}
                                            </td>
                                            <td className="wr-display w-px py-5 pr-6 align-middle text-[clamp(1.6rem,4vw,2.75rem)] leading-[0.9] whitespace-nowrap">
                                                {PLATFORM_NAMES[p.id] ?? p.id}
                                            </td>
                                            <td className="py-5 align-middle text-[15px]">
                                                {row.desc}
                                                <span className="mt-1 block font-mono text-[13px] text-muted-foreground">{row.sub}</span>
                                            </td>
                                            <td className="py-5 pl-3 text-right align-middle font-mono text-[11px] tracking-widest whitespace-nowrap text-accent-text uppercase">
                                                {status}
                                            </td>
                                        </tr>
                                    );
                                })}
                            </tbody>
                        </table>
                    </Section>

                    {/* Engines */}
                    <Section>
                        <Eyebrow label={eng.eyebrow} meta={`${engines.length} engines`} />
                        <SectionTitle>{eng.title.replace('{count}', String(engines.length))}</SectionTitle>
                        <div className="mt-7 overflow-x-auto">
                            <div className={`grid min-w-[560px] grid-cols-2 border-t-[3px] border-l-[3px] sm:grid-cols-3 xl:grid-cols-4 ${RULE}`}>
                                {engines.map((engine, i) => (
                                    <div
                                        key={engine.name}
                                        className={`group flex min-h-[84px] flex-col justify-between border-r-[3px] border-b-[3px] p-3.5 transition-colors hover:bg-foreground hover:text-background ${RULE}`}
                                    >
                                        <span className="font-mono text-[10.5px] text-muted-foreground group-hover:text-background/70">
                                            {String(i + 1).padStart(2, '0')}
                                        </span>
                                        <span>
                                            <span className="wr-grotesk block text-[clamp(0.875rem,1.5vw,1.125rem)] leading-tight font-bold tracking-[-0.01em]">
                                                {engine.name}
                                            </span>
                                            <span className="mt-1.5 block font-mono text-[9.5px] tracking-wider text-muted-foreground uppercase group-hover:text-background/70">
                                                {titleCase(engine.category)}
                                            </span>
                                        </span>
                                    </div>
                                ))}
                            </div>
                        </div>
                        <div className={`mt-6 flex flex-wrap border-t-[3px] border-l-[3px] ${RULE}`}>
                            {categories.map((category) => (
                                <span
                                    key={category}
                                    className={`border-r-[3px] border-b-[3px] px-3.5 py-2.5 font-mono text-[11px] tracking-wider text-muted-foreground uppercase ${RULE}`}
                                >
                                    {titleCase(category)}
                                </span>
                            ))}
                        </div>
                    </Section>

                    {/* Features */}
                    <Section>
                        <Eyebrow label={features.eyebrow} meta={features.meta} />
                        <div className={`mt-3 grid grid-cols-1 border-t-[3px] border-l-[3px] md:grid-cols-2 ${RULE}`}>
                            {features.items.map((item) => (
                                <div key={item.index} className={`border-r-[3px] border-b-[3px] p-6 md:p-7 ${RULE}`}>
                                    <div className="font-mono text-[11px] tracking-widest text-accent-text">{item.index}</div>
                                    <h3 className="wr-grotesk mt-3.5 mb-2.5 text-[clamp(1.375rem,2.6vw,2rem)] font-black tracking-[-0.01em] uppercase">
                                        {item.title}
                                    </h3>
                                    <p className="max-w-[42ch] text-[15px] leading-relaxed text-muted-foreground">{item.body}</p>
                                </div>
                            ))}
                        </div>
                    </Section>

                    {/* Languages */}
                    <Section>
                        <Eyebrow label={languages.eyebrow} />
                        <div className="grid grid-cols-1 items-center gap-x-12 gap-y-6 lg:grid-cols-[0.6fr_2fr]">
                            <CountUp value={stats.languages} className="wr-display wr-tnum text-[clamp(6rem,15vw,13rem)] leading-[0.8]" />
                            <div>
                                <SectionTitle>{languages.title}</SectionTitle>
                                <p className="mt-3 font-mono text-xs tracking-wider text-muted-foreground uppercase">{languages.more}</p>
                            </div>
                        </div>
                    </Section>
                </div>

                {/* Reach: the accent band, full width */}
                <section className={`border-y-[3px] bg-accent text-accent-foreground ${RULE}`}>
                    <div className="mx-auto grid w-full max-w-[1180px] grid-cols-1 px-6 sm:grid-cols-3 md:px-8">
                        <BandCell value={<CountUp value={stats.repo.stars} />} label={reach.stars} first />
                        <BandCell value={<CountUp value={stats.repo.forks} />} label={reach.forks} />
                        <BandCell value={reach.ageValue} label={reach.ageLabel} />
                    </div>
                </section>

                <div className="mx-auto w-full max-w-[1180px] px-6 md:px-8">
                    {/* Build: honest flex */}
                    <Section>
                        <Eyebrow label={build.eyebrow} meta={build.flex} />
                        <SectionTitle>{build.title}</SectionTitle>
                        <p className="mt-5 max-w-[72ch] font-mono text-xs leading-relaxed text-muted-foreground">{build.note}</p>
                        <div className={`mt-6 grid grid-cols-1 border-t-[3px] border-l-[3px] md:grid-cols-3 ${RULE}`}>
                            {estimateCards.map((card) => (
                                <MetricCard key={card.label} tag={build.estimateTag} hatch value={card.value} label={card.label} source={card.source} />
                            ))}
                        </div>
                    </Section>

                    {/* Users */}
                    <Section>
                        <Eyebrow label={users.eyebrow} />
                        <SectionTitle>{users.title}</SectionTitle>
                        <div className={`mt-6 grid grid-cols-1 border-t-[3px] border-l-[3px] md:grid-cols-2 ${RULE}`}>
                            <MetricCard tag={users.realTag} tagSolid value={`${compact(stats.metrics.activeInstalls)}+`} label={users.cards[0].label} source={users.cards[0].source} />
                            <MetricCard tag={users.roughTag} hatch value={`~${compact(est.rough.fleetQueries)}`} label={users.cards[1].label} source={users.cards[1].source} />
                        </div>
                        <p className="mt-4 max-w-[72ch] font-mono text-xs leading-relaxed text-muted-foreground">{users.note}</p>
                    </Section>

                    {/* Footer */}
                    <footer className="py-20 md:py-28">
                        <div className="wr-display text-[clamp(3rem,11vw,9.5rem)] leading-[0.82]">
                            {footer.end}
                            <br />
                            <span className="text-accent-text">{footer.endYear}</span>
                        </div>
                        <div className={`mt-7 flex flex-wrap justify-between gap-3 border-t-[3px] pt-5 font-mono text-[13px] tracking-wide text-muted-foreground ${RULE}`}>
                            <span>{footer.signoff}</span>
                            <LocaleLink href="/" className="hover:text-foreground">
                                tablepro.app
                            </LocaleLink>
                            <span className="wr-tnum">
                                {stats.releases.first.version} → {stats.releases.latest.version} · 2026
                            </span>
                        </div>
                    </footer>
                </div>
            </div>
        </LandingLayout>
    );
}

const LOC_FILL = ['bg-foreground', 'bg-accent', 'bg-muted-foreground'];

function Section({ children }: { children: ReactNode }) {
    return <section className={`border-b-[3px] py-12 md:py-20 ${RULE}`}>{children}</section>;
}

function ArcCell({ label, value, first = false }: { label: string; value: string; first?: boolean }) {
    return (
        <div className={`py-4.5 ${first ? '' : `border-t-[3px] pt-4.5 sm:border-t-0 sm:border-l-[3px] sm:pl-4.5 ${RULE}`}`}>
            <div className="font-mono text-[11px] tracking-wider text-muted-foreground uppercase">{label}</div>
            <div className="mt-1.5 font-mono text-[19px] font-medium">{value}</div>
        </div>
    );
}

function StatCell({ value, label, note, accent = false }: { value: ReactNode; label: string; note?: string; accent?: boolean }) {
    return (
        <div className={`border-r-[3px] border-b-[3px] px-4.5 py-5.5 ${RULE}`}>
            <div className={`wr-grotesk wr-tnum text-[clamp(2.125rem,5vw,4rem)] leading-[0.95] font-black tracking-[-0.03em] ${accent ? 'text-accent' : ''}`}>
                {value}
            </div>
            <div className="mt-3 font-mono text-[11px] tracking-wider text-muted-foreground uppercase">{label}</div>
            {note ? <div className="mt-1 text-xs text-muted-foreground/80">{note}</div> : null}
        </div>
    );
}

function BandCell({ value, label, first = false }: { value: ReactNode; label: string; first?: boolean }) {
    return (
        <div className={`py-9 md:py-16 ${first ? '' : 'border-t-[3px] border-white/40 pt-9 sm:border-t-0 sm:border-l-[3px] sm:pt-16 sm:pl-7'}`}>
            <div className="wr-display wr-tnum text-[clamp(3.75rem,10vw,8rem)] leading-[0.82]">{value}</div>
            <div className="mt-2.5 font-mono text-xs tracking-widest uppercase">{label}</div>
        </div>
    );
}

function MetricCard({
    tag,
    value,
    label,
    source,
    tagSolid = false,
    hatch = false,
}: {
    tag: string;
    value: string;
    label: string;
    source: string;
    tagSolid?: boolean;
    hatch?: boolean;
}) {
    return (
        <div className={`${hatch ? 'wr-hatch ' : ''}border-r-[3px] border-b-[3px] p-6 ${RULE}`}>
            <span
                className={`inline-block px-1.5 py-1 font-mono text-[10px] tracking-widest uppercase ${tagSolid ? 'bg-accent text-accent-foreground' : 'border border-accent text-accent-text'}`}
            >
                {tag}
            </span>
            <div className="wr-display wr-tnum mt-4 text-[clamp(2.5rem,6vw,4.75rem)] leading-[0.85]">{value}</div>
            <div className="wr-grotesk mt-3 text-sm font-bold">{label}</div>
            <div className="mt-1 font-mono text-[11px] text-muted-foreground">{source}</div>
        </div>
    );
}

function Histogram({ data, max, peak }: { data: number[]; max: number; peak: number }) {
    const [ref, inView] = useInView<HTMLDivElement>();

    return (
        <figure className={`border-b-[3px] border-l-[3px] pl-0.5 ${RULE}`} aria-label="Commits per month in 2026">
            <div ref={ref} className={`wr-bars flex h-[clamp(150px,22vw,260px)] items-end gap-[clamp(4px,1vw,12px)] ${inView ? 'is-in' : ''}`}>
                {data.map((value, i) => (
                    <div key={i} className="flex h-full flex-1 flex-col items-center justify-end" title={`${String(i + 1).padStart(2, '0')}: ${nf.format(value)}`}>
                        <span className="wr-tnum mb-1.5 font-mono text-[10.5px] text-muted-foreground">{nf.format(value)}</span>
                        <span
                            className={`wr-bar w-full ${i === peak ? 'bg-accent' : 'bg-foreground'}`}
                            style={{ height: `${Math.max(4, Math.round((value / max) * 100))}%`, transitionDelay: `${i * 45}ms` }}
                        />
                    </div>
                ))}
            </div>
            <div className="mt-2 flex gap-[clamp(4px,1vw,12px)]">
                {data.map((_, i) => (
                    <span key={i} className="wr-tnum flex-1 text-center font-mono text-[10px] text-muted-foreground">
                        {String(i + 1).padStart(2, '0')}
                    </span>
                ))}
            </div>
        </figure>
    );
}
