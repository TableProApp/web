import type { FeatureLabels, FeaturePageContent, Facts } from '@/components/features/types';
import type { LinuxDistributionProp } from '@/components/download/types';
import type { Requirements } from '@/lib/data/platforms';

export type DesktopPlatform = 'mac' | 'windows' | 'linux';

export interface PlatformContent extends FeaturePageContent {
    // `more` links the databases page, where the list above it is not the whole one.
    databases: { title: string; notes: string[]; more?: string };
    closing: { title: string; text: string };
}

export interface PlatformPageProps {
    platform: {
        id: DesktopPlatform;
        deviceNames: string[];
        requirements: Requirements | null;
        architectures: string[];
        distributions: LinuxDistributionProp[];
        storeUrl: string | null;
    };
    content: PlatformContent;
    // The download page's line, with a `{requirement}` or `{distributions}` slot.
    requirement: string;
    labels: FeatureLabels;
    engines: { id: string; name: string; href: string | null }[];
    facts: Facts;
    license: string | null;
    organizationProfiles: string[];
    heroSizes: string;
}
