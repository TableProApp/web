# The release post

One file, `resources/blog/<slug>.md`, in English. `BlogService` globs the directory, so there is no
index or route to edit. The page around the post already adds the date, the byline, a table of
contents past four sections, the docs changelog and GitHub release links, the feature pages for its
tags, a download line and related posts. The post does not repeat any of them.

## 1. Pick what to feature

Read the version's section of the platform's changelog (`references/platforms.md`), its lead lines
under the heading first: the maintainer wrote them as what a reader would change their behavior
over. Then the `### Added`, `### Changed` and `### Removed` bullets, and the pull requests behind
the big ones (`gh pr view <n> -R TableProApp/TablePro`).

- **Featured, with a section and a figure**: two to four changes a reader will notice or act on.
  Order by how many readers touch it, not by how much work it took.
- **Changed behavior**: anything that moved, was removed, or changed a default people rely on. It
  gets its own section, never a bullet, so it cannot be skimmed past.
- **Also new**: one bullet each for the rest of `Added` and the `Changed` entries a user would see.
- **Fixes**: from `### Fixed` (section 6).
- **Security**: every `### Security` entry (section 6).
- Leave out internal work (refactors, tests, CI) unless the reader can feel it; then it is a
  numbers section (`references/numbers.md`).

## 2. Shape

```
---
frontmatter
---

Opening paragraph: the version and the two or three headline changes, with their numbers.

<asset-slot id="blog-<slug>-1"></asset-slot>     the first figure, inside the first 150 words

## <Featured change>                               two to four of these, biggest first
## <Changed behavior>                              only when something moved or was removed
## Also new
## Fixes
## Security                                        only when the changelog has a Security section
## How it was measured                             only when the post quotes a measurement
## Getting it
```

No summary list under the opening: the page builds a table of contents from the headings. No
"What it will not do" section: a limit goes inside the section of the feature it limits.

## 3. Title and frontmatter

```yaml
---
slug: tablepro-0-90                 # equals the filename: tablepro-<major>-<minor>
title: "TablePro 0.90: Less Memory for Large Results and a Grouped Connections Strip"
seoTitle: "TablePro 0.90: Less Memory and a Grouped Connections Strip"   # only when title > 60 chars
description: One or two sentences of what changed, 155 characters at most.
date: 2026-12-11                    # the publish date, never changed later
release: "TablePro 0.90"            # marks a release post; iPhone: "TablePro for iPhone and iPad 1.3"
author: TablePro Team
tags: [release, sql-editor, postgresql]
---
```

- **Title**: `TablePro <major.minor>: ` then at most two named changes, in title case, the biggest
  first. No "is out", "biggest", "huge", "finally", "and more". The part after `: ` never contains
  `TablePro ` (the roadmap's Recently shipped uses it, and `RoadmapTest` fails): write "Sync", not
  "TablePro Sync".
- **seoTitle**: only when the title runs past 60 characters, the same two changes said shorter.
- **description**: what changed, in plain nouns, at most 155 characters. No privacy or security
  claim ("end-to-end encrypted", "secure") in the description: it shows up without the body's
  caveats.
- **Names**: call a surface what the docs page and earlier posts call it, not the changelog's or
  the code's name for it. 0.90's changelog says "connections rail"; the docs page and four posts say
  "connections strip", so the post does too.
- **tags**: `release` first, then keys of `PostTopics::PAGES` or engine ids from
  `resources/data/engines.json`. `BlogTest` fails on any other.
- **No `ogPunchline`**: nothing reads it. The OG card draws the title, split at the colon.
- The byline stays `TablePro Team`. No person's name in a release post.

## 4. The opening paragraph

At most 60 words. The first sentence names the version and the headline changes as concrete
nouns, with the numbers that make them headline changes. The second, when needed, gives the count.

> TablePro 0.90 holds a 1,000,000-row query result in 496 MB instead of 759 MB. The connections
> strip lists each connection once, with its open databases under it, and connection windows no
> longer join macOS window tabs. 30 changes, 9 of them fixes.

Not: "TablePro 0.90 is out!", "This release is all about…", "We've been busy…", a question, or a
sentence about the team.

## 5. A featured section

The heading is the change as a noun phrase or a short statement, front-loaded, at most 7 words:
"Large results in less memory", "The connections strip". No questions, slogans, gerund stacks or
colons.

Then, in this order:

1. **The effect for the reader**, first sentence, present tense: what they see or can do now that
   they could not before.
2. **The figure** (`references/visuals.md`), right after the paragraph that names what it shows.
3. **How to reach it**: the menu path in bold (`**View > Focus > Focus Connections**`), the
   shortcut in backticks (`Control-Option-Command-0`), the setting by its pane and label. Labels come
   from the app source at the release tag, not from the docs (`references/fact-checks.md` §5).
4. **Numbers and limits**: the measured before and after (`references/numbers.md`), what it costs,
   where it does not apply, what a free user gets when the feature is paid.
5. **A docs link** on a few words that say where it goes: `[Connections strip](https://docs.tablepro.app/features/workspace-rail) in the docs`.

### By kind of change

- **New feature**: the pattern above. One figure of the feature in use, on sample data whose values
  match the example in the text.
- **Redesigned surface**: before and after as one side-by-side figure, captured from the two
  release builds with the same data. The caption names which side is new. Say what moved where,
  then the one thing it fixes for the reader ("a connection with three databases took three tiles;
  it now takes one row with the databases under it"). Never "refreshed", "modern", "cleaner".
- **Performance or memory**: the before and after numbers in the first sentence, with units, the
  old version, the scenario and the Mac. One sentence of cause. What it costs or where nothing
  changes, such as a default that keeps the case small (a query tab stops at 10,000 rows). A chart
  when there are two or more before and after pairs. Describe a mechanism you could not trigger from
  the source at the tag, with no number on it. `references/numbers.md` has the rules and the method
  section.
- **Changed or removed behavior**: its own section. Old behavior, new behavior, the reason in one
  clause, and what to do now: where the control went, the setting that brings the old behavior
  back, or "there is no setting for the old behavior" when there is none.
- **Shortcut or command**: written in the text with its menu path. No figure needed.
- **Paid feature**: one plain sentence in its own section: "Needs a Pro license" or "Part of the
  Team plan", plus what free users still get. No lock icons, no "upgrade" call, no price.
- **Plugin or driver change**: a driver installed from the plugin registry fetches its new build at
  the first launch after the app updates and switches to it at the next start (the docs' plugins
  page, "Updates"). Say so when the release changes a driver. A plugin feature needs its published
  binary (`references/fact-checks.md` §3).
- **New requirement** (macOS version, a driver's minimum server version): changed behavior.

## 6. Also new, Fixes, Security

**Also new**: one bullet per change, each starting with the thing that changed, under 25 words,
starts varied (not five bullets that begin with "You can"). Present tense.

**Fixes**: past tense, written as what went wrong, the area first: "Undo and redo did nothing in the
Filters bar fields." Never "Fixed a bug where…".
- 12 fixes or fewer: list them all.
- More than 12: the ones a reader most likely hit, at most 8, then one line with the count: "And
  157 other fixes, in the changelog." The page links the changelog under the post.

**Security**: every Security entry, as who could do what before, in plain words, then that it is
fixed in this version. No severity label unless the changelog gives one, no CVE unless one was
assigned. Security is never folded into Fixes.

## 7. Getting it

The platform's update path from `references/platforms.md`, once. Then only what this release adds
to it: drivers with updates, a new minimum OS, a one-time migration and what it does not touch.

## 8. Voice

- Second person, present tense, active. Fixes in past tense. No "we", "our", "I".
- One idea per sentence, 25 words at most outside a list after a colon. Paragraphs of one to four
  sentences.
- Numbers instead of degree words. "faster", "less", "smaller", "more responsive" only with a
  number in the same sentence.
- "now" only beside the old behavior it contrasts with.
- Backticks for shortcuts, SQL, identifiers, paths and setting keys. Bold for menu paths and UI
  labels, as the app spells them. Not for emphasis or run-in headlines.
- Bullets for parallel items, tables only for data with columns.
- US spelling, no em dashes, no exclamation marks, no emoji, no banned words
  (`../TablePro/scripts/banned-words.txt`).
- State a limit flatly. Never name or compare a competitor in a release post.

## 9. Budgets

- 500 to 1,100 words for a Mac release, 350 to 800 for an iPhone and iPad or Linux release.
- The lead featured section is the longest. A post whose sections all weigh the same reads as
  generated: the longest section is at least twice the shortest.
- Three to five figures per 1,000 words, at least one per featured section that shows something on
  screen or a measurement. A changed-behavior section is text.

## 10. Wire it up

```bash
php artisan og:generate --type=blog --slug=<slug>     # Chromium: references/visuals.md §9
php artisan assets:generate
git -C ../TablePro show v<version>:apple/CHANGELOG.md > <scratchpad>/CHANGELOG-v<version>.md
python3 .claude/skills/announce/scripts/lint-draft.py --blog resources/blog/<slug>.md \
  --changelog <scratchpad>/CHANGELOG-v<version>.md --version <version> --docs-ref origin/main
../TablePro/scripts/check-banned-words.sh resources/blog/<slug>.md
php artisan test --compact
```

Look at the OG card (`public/og/blog/<slug>.png`): a long title wraps to three lines. The card
prints the title, so rerun `og:generate` after any title edit and look again. "Generated 0 OG
image(s)" means Chromium was not found, not that the card is current.

The pull request body, as bullets: what the post covers, each figure and where it came from, the
numbers and how they were measured, the test edits, and the blockers still open (the docs
changelog). Do not merge until the blockers clear.
