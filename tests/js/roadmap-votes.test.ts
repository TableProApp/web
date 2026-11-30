import { test } from 'node:test';
import assert from 'node:assert/strict';

import { parseVotes, voteCount } from '../../resources/js/lib/roadmap-votes.ts';

const IDS = ['team-everywhere', 'ios-app', 'new-engines'];

test('the counts merge onto the items by id, and an item with no votes shows no number', () => {
    const counts = parseVotes({ votes: [{ item: 'ios-app', count: 12 }, { item: 'new-engines', count: 1 }] }, IDS);

    assert.deepEqual(counts, { 'ios-app': 12, 'new-engines': 1 });
    assert.equal(voteCount(counts, 'ios-app'), 12);
    assert.equal(voteCount(counts, 'new-engines'), 1);
    assert.equal(voteCount(counts, 'team-everywhere'), null);
    assert.deepEqual(parseVotes({ votes: [] }, IDS), {});

    // An explicit zero reads like no votes: the control says "Vote", never "0 votes".
    assert.equal(voteCount(parseVotes({ votes: [{ item: 'ios-app', count: 0 }] }, IDS), 'ios-app'), null);
});

test('an entry for an item the page does not list, or with a count that is not a whole number, is dropped alone', () => {
    const counts = parseVotes(
        {
            votes: [
                { item: 'ios-app', count: 3 },
                { item: 'sync', count: 40 },
                { item: 'team-everywhere', count: '7' },
                { item: 'new-engines', count: 2.5 },
                { item: 'new-engines', count: -1 },
                { count: 9 },
                null,
            ],
        },
        IDS,
    );

    assert.deepEqual(counts, { 'ios-app': 3 });
});

test('no answer, a failed one or one in another shape shows no count at all', () => {
    for (const body of [null, undefined, '', 'Not Found', [], { votes: null }, { votes: {} }, { items: [] }, { title: 'Not Found', status: 404 }]) {
        const counts = parseVotes(body, IDS);

        assert.equal(counts, null, JSON.stringify(body));
        assert.equal(voteCount(counts, 'ios-app'), null);
    }
});
