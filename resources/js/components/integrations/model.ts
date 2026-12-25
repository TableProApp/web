import type { Category, IntegrationSummary, Tier } from './types.ts';

export const TIERS: readonly Tier[] = ['official', 'partner', 'community'];

export interface IntegrationGroup {
    category: Category;
    also: Category[];
    integrations: IntegrationSummary[];
}

// One band per category, in the order the sorted list first reaches it, so the band of the first entry leads. The
// categories with a single entry share one last band; `also` keeps their anchors.
export function groupIntegrations(entries: readonly IntegrationSummary[]): IntegrationGroup[] {
    const groups = new Map<Category, IntegrationSummary[]>();

    for (const entry of entries) {
        groups.set(entry.group, [...(groups.get(entry.group) ?? []), entry]);
    }

    const all = [...groups].map(([category, integrations]) => ({ category, also: [] as Category[], integrations }));
    const single = all.filter((group) => group.integrations.length === 1);

    if (single.length < 2) {
        return all;
    }

    return [
        ...all.filter((group) => group.integrations.length > 1),
        {
            category: 'other',
            also: single.map((group) => group.category).filter((category) => category !== 'other'),
            integrations: single.flatMap((group) => group.integrations),
        },
    ];
}

export function relFor(tier: Tier): string | undefined {
    return tier === 'community' ? 'ugc nofollow' : undefined;
}

export function reportUrl(registry: string, slug: string): string {
    return `${registry}/issues/new?template=report-integration.yml&slug=${encodeURIComponent(slug)}`;
}
