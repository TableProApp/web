// The roadmap's vote counts, as tablepro-cloud's GET /v2/roadmap/votes answers them: `{votes: [{item, count}]}`,
// listing only the items that have votes. No imports, so `node --test` loads it directly.

export type VoteCounts = Readonly<Record<string, number>>;

function record(value: unknown): Record<string, unknown> {
    return typeof value === 'object' && value !== null && !Array.isArray(value) ? (value as Record<string, unknown>) : {};
}

// Null for an answer that is not the contract's shape, so a changed or broken endpoint hides the counts instead of
// showing wrong ones. An entry for an item this page does not list, or with a count that is not a whole number, is
// dropped on its own.
export function parseVotes(body: unknown, ids: readonly string[]): VoteCounts | null {
    const { votes } = record(body);

    if (!Array.isArray(votes)) {
        return null;
    }

    const counts: Record<string, number> = {};

    for (const entry of votes.map(record)) {
        const { item, count } = entry;

        if (typeof item === 'string' && ids.includes(item) && typeof count === 'number' && Number.isSafeInteger(count) && count >= 0) {
            counts[item] = count;
        }
    }

    return counts;
}

// The number a vote control shows: one or more votes. Before the answer, after a failed one, and for an item with no
// votes yet (the answer leaves it out), there is none, and the control reads "Vote". "0 votes" is never shown.
export function voteCount(counts: VoteCounts | null, id: string): number | null {
    const count = counts?.[id] ?? 0;

    return count >= 1 ? count : null;
}
