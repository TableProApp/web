import { useEffect, useState } from 'react';
import { useApi } from '@/hooks/use-api';
import { parseVotes, type VoteCounts } from '@/lib/roadmap-votes';

// Null on the server and the first render, so the cached HTML carries no count, and after any failure, so the page
// reads the same as it did before tablepro-cloud served the endpoint.
export function useRoadmapVotes(ids: readonly string[]): VoteCounts | null {
    const api = useApi();
    const [counts, setCounts] = useState<VoteCounts | null>(null);
    const key = ids.join(' ');

    useEffect(() => {
        let active = true;

        fetch(api('/v2/roadmap/votes'), { credentials: 'omit', headers: { Accept: 'application/json' } })
            .then((res) => (res.ok ? res.json() : null))
            .then((body: unknown) => parseVotes(body, key.split(' ')))
            .catch(() => null)
            .then((answer) => {
                if (active) {
                    setCounts(answer);
                }
            });

        return () => {
            active = false;
        };
    }, [api, key]);

    return counts;
}
