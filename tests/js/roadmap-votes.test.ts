import { test } from 'node:test';
import assert from 'node:assert/strict';

import { parseVotes, voteCount } from '../../resources/js/lib/roadmap-votes.ts';

const IDS = ['team-everywhere', 'ios-app', 'new-engines'];

test('the counts merge onto the items by id, and an item the answer leaves out has no votes yet', () => {
    const counts = parseVotes({ votes: [{ item: 'ios-app', count: 12 }, { item: 'new-engines', count: 1 }] }, IDS);

    assert.deepEqual(counts, { 'ios-app': 12, 'new-engines': 1 });
    assert.equal(voteCount(counts, 'ios-app'), 12);
    assert.equal(voteCount(counts, 'new-engines'), 1);
    assert.equal(voteCount(counts, 'team-everywhere'), 0);
    assert.deepEqual(parseVotes({ votes: [] }, IDS), {});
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
