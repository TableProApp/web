<?php

use Symfony\Component\Process\Process;

const LINT_DRAFT_POST = <<<'MD'
---
slug: a-post
title: "TablePro 9.9: Tabs per Database"
description: Each database on a connection keeps its own tabs.
date: 2026-10-16
release: "TablePro 9.9"
author: TablePro Team
tags: [release, connections]
---

TablePro 9.9 gives each database on a connection its own tabs. 12 changes, 8 of them fixes.

<asset-slot id="blog-tablepro-0-81-1"></asset-slot>

## Tabs per database

Each database in the connections strip keeps its own tabs, and the tab bar shows the tabs of the one you're on. Switching database brings back that database's last tab, and a query tab stays on the database it was opened in.

## Getting it

Choose **TablePro > Check for Updates…**.
MD;

const LINT_DRAFT_NEWSLETTER = <<<'MD'
**Subject:** TablePro 9.9: tabs per database, eight fixes

**Preview text:** Query tabs remember their database, and switching brings back your last tab.

---

# TablePro 9.9

Each database on a connection keeps its own tabs.

{image}

- **Tabs per database**: the tab bar shows the tabs of the database you are on.
- **Query tabs**: a query tab stays on the database it was opened in.
- **Fixes**: eight of them, listed in the post.

[Read the full post](https://tablepro.app/blog/a-post)
MD;

function lintNewsletter(string $from = '', string $to = ''): array
{
    $alt = json_decode(file_get_contents(base_path('resources/data/assets.json')), true)['assets']['blog-tablepro-0-81-1']['alt']['en'];
    $image = '<img src="https://tablepro.app/images/blog/blog-tablepro-0-81-1-light-1408.webp" width="570" alt="' . $alt . '">';
    $draft = str_replace('{image}', $image, LINT_DRAFT_NEWSLETTER);

    return lintDraft($from === '' ? $draft : str_replace($from, $to, $draft), '--newsletter');
}

const LINT_DRAFT_X = <<<'MD'
## 1/2

TablePro 9.9 is out. We finally made tabs follow the database you're on.

## 2/2

Full post: https://tablepro.app/blog/a-post
MD;

function lintDraft(string $text, string ...$options): array
{
    $directory = sys_get_temp_dir() . '/lint-draft-' . bin2hex(random_bytes(4));
    mkdir($directory);
    $draft = "{$directory}/a-post.md";
    file_put_contents($draft, $text);

    $process = new Process(['python3', base_path('.claude/skills/announce/scripts/lint-draft.py'), ...$options, $draft], base_path());
    $process->run();

    unlink($draft);
    rmdir($directory);

    return [$process->getExitCode(), $process->getOutput()];
}

it('passes a release post in the house shape, with a supplied figure', function (): void {
    [$exit, $output] = lintDraft(LINT_DRAFT_POST, '--blog');

    expect($exit)->toBe(0, $output);
});

it('fails a release post that would not ship', function (string $from, string $to, string $finding): void {
    [$exit, $output] = lintDraft(str_replace($from, $to, LINT_DRAFT_POST), '--blog');

    expect($exit)->toBe(1)
        ->and($output)->toContain($finding);
})->with([
    'no figure' => ['<asset-slot id="blog-tablepro-0-81-1"></asset-slot>', '', 'no <asset-slot>'],
    'a slot with no manifest entry' => ['blog-tablepro-0-81-1', 'blog-no-such-slot', 'has no entry in assets.json'],
    'a raw image' => ['<asset-slot id="blog-tablepro-0-81-1"></asset-slot>', "<asset-slot id=\"blog-tablepro-0-81-1\"></asset-slot>\n\n![Tabs](/images/blog/tabs.png)", 'raw image'],
    'a description over the SEO budget' => ['keeps its own tabs.', 'keeps its own tabs. ' . str_repeat('Long. ', 30), 'at most 155'],
    'no release' => ["release: \"TablePro 9.9\"\n", '', 'missing release'],
    'a slug that is not the filename' => ['slug: a-post', 'slug: another-post', 'is not the filename'],
    'hype in the opening' => ['TablePro 9.9 gives', 'TablePro 9.9 is out and gives', 'hype'],
    'a degree word with no number' => ['Switching database brings', 'Switching database is faster and brings', 'degree without a number'],
    'TablePro after the colon of the title' => ['9.9: Tabs per Database', '9.9: TablePro Tabs', 'must not contain'],
    'a measured number with no method section' => ['## Getting it', "A tab opens in 120 ms instead of 300 ms.\n\n## Getting it", 'a measured number needs'],
    'the first figure past 150 words' => ['8 of them fixes.', '8 of them fixes. ' . str_repeat('More words here. ', 55), 'words before it'],
]);

it('holds the newsletter to no first person', function (string $sentence, bool $flagged): void {
    [$exit, $output] = lintNewsletter('Each database on a connection keeps its own tabs.', $sentence);

    expect($exit)->toBe($flagged ? 1 : 0, $output)
        ->and(str_contains($output, 'first person'))->toBe($flagged);
})->with([
    'we' => ['We fixed eight bugs.', true],
    'a contraction' => ["We'll ship more next week.", true],
    'I' => ['I fixed eight bugs.', true],
    'my' => ['My latest release keeps tabs per database.', true],
    'a US App Store link' => ['Get it from [the App Store](https://apps.apple.com/us/app/tablepro/id6761621829).', false],
    'US spelling' => ['Colors follow US spelling.', false],
]);

it('fails a newsletter outside its envelope', function (string $from, string $to, string $finding): void {
    [$exit, $output] = lintNewsletter($from, $to);

    expect($exit)->toBe(1)
        ->and($output)->toContain($finding);
})->with([
    'two bullets' => ["- **Fixes**: eight of them, listed in the post.\n", '', 'three to five'],
    'a heading in the body' => ['- **Tabs per database**', "## Tabs\n\n- **Tabs per database**", 'the title is the only heading'],
    'a subject whose first item runs long' => ['tabs per database, eight', 'tabs per database and every query tab, eight', 'Gmail on iOS'],
    'no figure' => ['<img src', '<span src', '0 images'],
    'a markdown image' => ['<img src="https://tablepro.app/images/blog/blog-tablepro-0-81-1-light-1408.webp" width="570" alt="', '![', 'not markdown'],
    'an image the site does not serve' => ['0-81-1-light-1408.webp', '0-81-1-light-9999.webp', 'is not in public/images/blog'],
    'a dark image' => ['-light-1408.webp', '-dark-1408.webp', 'light .webp'],
    'an alt that is not the slot\'s' => ['width="570" alt="', 'width="570" alt="A window. ', 'is not its assets.json alt'],
    'no mail width' => ['width="570"', 'width="1408"', 'the mail column'],
]);

it('passes a newsletter with a figure from the post', function (): void {
    [$exit, $output] = lintNewsletter();

    expect($exit)->toBe(0, $output);
});

it('passes X posts that speak as the developer and fit the limit', function (string $posts): void {
    [$exit, $output] = lintDraft($posts, '--x');

    expect($exit)->toBe(0, $output);
})->with([
    'the thread' => [LINT_DRAFT_X],
    'a joined emoji, which X counts as two' => ["## 1/1\n\n" . str_repeat('a', 278) . "\u{1F469}\u{200D}\u{1F4BB}"],
]);

it('fails an X post that X would cut or print as markdown', function (string $from, string $to, string $finding): void {
    [$exit, $output] = lintDraft(str_replace($from, $to, LINT_DRAFT_X), '--x');

    expect($exit)->toBe(1)
        ->and($output)->toContain($finding);
})->with([
    'over 280 characters' => ['is out.', 'is out. ' . str_repeat('More words here. ', 20), 'X allows 280'],
    'CJK text, which X counts double' => ['is out.', 'is out. ' . str_repeat('表', 110), 'X allows 280'],
    'a link that ends a sentence' => ['Full post: https://tablepro.app/blog/a-post', str_repeat('a', 256) . ' https://tablepro.app/download.', 'X allows 280'],
    'bold text' => ['tabs follow', '**tabs** follow', 'markdown'],
    'a link before the last post' => ["you're on.", "you're on. https://tablepro.app/download", 'links go in the last post'],
    'an attachment that is not on the site' => ['## 1/2', '## 1/2 (attach: no-such-figure.webp; alt: A window.)', 'is not in public/'],
]);
