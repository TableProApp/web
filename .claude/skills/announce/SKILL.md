---
name: announce
description: Writes the announcement for a TablePro release on any platform (Mac, iPhone and iPad, Linux) - the release post in resources/blog/ with its measured numbers, screenshots, charts and clips, then the newsletter and the X posts written from it, the roadmap update, and the checks that keep all of it true. Use when the user says "announce 0.91", "blog post for the release", "release post for 0.91", "newsletter for 0.91", "write the X thread", "X posts for the beta", "announce iOS 1.3", "announce Linux 0.1.0", hands over an X draft to polish, or asks whether a release is worth announcing. Not for cutting the release itself: that is the release skill in TableProApp/TablePro.
---

# Announce

The post is the announcement. The newsletter and the X posts are written from the finished post, so
the three cannot disagree. Order: post, newsletter, X, roadmap, docs link.

Every rule in `references/` is a yes or no against the draft. They come from measuring 24 release
posts by dev-tool makers (Zed, Ghostty, VS Code, Linear, Tower, Nova, Things, Sketch, DataGrip,
DBeaver and others), from W3C, NN/g, Google and GitLab guidance, and from every correction the
maintainer made to a past post. Follow them as written; do not copy the shape of an older post.

## Before anything

1. Confirm the paths with the user: `../TablePro` (the app) and `../tablepro-docs` (the docs). Read
   both at the release, not at their branch tips: `git -C ../TablePro fetch --tags` and
   `git -C ../tablepro-docs fetch`, then read files with `git show <ref>:<path>`.
2. Name the platform and the version. `references/platforms.md` says where each platform keeps its
   changelog, its tag, its update path and its betas.
3. Decide what this release gets, and say it before any work:

| Release | Post | Newsletter | X |
|---|---|---|---|
| Stable Mac release | yes | yes | yes |
| Stable iPhone and iPad or Linux release | yes, when `### Added` has something a reader would change their behavior over; otherwise none | with a post | yes |
| First public beta of a new platform | a news post (`kind: news`) | no | yes |
| Any other beta | no | no | yes, linking the prerelease |
| Security or data-loss patch (`[CRITICAL]`) | no | a short notice | yes |

   The maintainer can override any cell; ask when a release is borderline.

## Blockers

Nothing is published until each holds. Report them apart from the drafts.

- **The release is live.** `php artisan release:check` shows the new version live on the
  platform's rows (Mac: GitHub `releases/latest` and the Sparkle appcast; iPhone and iPad: the App
  Store row; Linux: the PPA, COPR and Flatpak rows). A DRIFT against an old `platforms.json` is the
  site's own follow-up, not a blocker.
- **The docs changelog carries the version** (Mac):
  `curl -s https://docs.tablepro.app/changelog | grep -c 'v<version>'` prints more than 0. Until it
  does, the post's pull request stays open, unmerged.
- **Every number was measured on the release builds** (`references/numbers.md`).
- **Every figure was captured from the release build** and passes `references/visuals.md`.
- **`references/fact-checks.md` holds** for every sentence, top to bottom.

`main` deploys itself on green tests, so merging the post publishes it. A post that says "update
now" before the build exists sends readers to the previous version.

## 1. The post

`references/post.md` for the words, `references/visuals.md` for the figures,
`references/numbers.md` for counts and measurements. One pull request: the markdown file, its
figures and their `assets.json` entries, the regenerated catalogs and the OG card.

## 2. The newsletter

`references/newsletter.md`. Drafts go in the session scratchpad as `newsletter-v<version>.md`,
never in this repository, which is public. It carries one or two of the post's figures, as hosted
images (rules 12 and 13 there).

Hand the newsletter and the X posts over as one private artifact page, not as a path: the user may
read the session from another machine. Per block a Copy button; the mail rendered with its images;
each X post with its count, its attachment embedded, a link to the image on tablepro.app and its alt
text.

Sending is out of scope. If the user asks to send it, warn them first: in the license backend the
`all` audience means verified subscribers only, a small fraction of the list, and `everyone` is
the real list.

## 3. The X posts

`references/x.md`. Draft in the scratchpad as `x-posts-v<version>.md`. When the user hands over
their own draft, keep its meaning, fix the wording, and reply with the final text only.

## 4. The roadmap

After every stable release, announced or not, bring `/roadmap` up to date in
`resources/data/content/en/roadmap.json`, through its own pull request.

- An item the release finished leaves the file. Recently shipped fills itself from the release
  posts.
- A Now item whose state changed gets its new `status` (`in-progress`, `beta`).
- An item that starts moves from `next` or `later` to `now`, with a `status` and `vote: false`.
- `updatedAt` becomes the release's publish date (the GitHub release's `publishedAt`), even when
  nothing else changed.
- Never rename an `id`: tablepro-cloud keeps votes by it.
- Moving an item between Next and Later, adding one, or dropping one that did not ship is the
  maintainer's call. Propose it in the pull request.

## 5. The docs link

Once the post is live, link it from the version's `<Update>` block in
`../tablepro-docs/changelog.mdx`: `[Read the announcement](https://tablepro.app/blog/<slug>)` on its
own line above the **All changes** link, committed as `docs(changelog): link the <version> announcement`.

## Checks on every draft

```bash
git -C ../TablePro show v<version>:apple/CHANGELOG.md > <scratchpad>/CHANGELOG-v<version>.md
python3 .claude/skills/announce/scripts/lint-draft.py --blog resources/blog/<slug>.md \
  --changelog <scratchpad>/CHANGELOG-v<version>.md --version <version>
python3 .claude/skills/announce/scripts/lint-draft.py --newsletter <scratchpad>/newsletter-v<version>.md
python3 .claude/skills/announce/scripts/lint-draft.py --x <scratchpad>/x-posts-v<version>.md
../TablePro/scripts/check-banned-words.sh resources/blog/<slug>.md <scratchpad>/*-v<version>.md
php artisan test --compact
```

`lint-draft.py` exits 1 on anything under "Fix". It checks what a script can: structure, budgets,
numbers next to degree words, figure wiring, alt and caption, docs links, and with `--changelog` the
stated change and fix counts and the Security section. Whether a sentence is
true is `references/fact-checks.md`.

## Scripts

| Script | Does |
|---|---|
| `scripts/count-changes.py` | counts a version's changes and fixes from its changelog |
| `scripts/capture.py` | captures windows from release builds in a sandbox, light and dark |
| `scripts/measure.py` | measures memory from release builds in a sandbox |
| `scripts/chart.py` | renders a before/after bar chart in the site's type and colors, light and dark |
| `scripts/figure.py` | turns PNG masters into the AVIF/WebP ladder and writes the `assets.json` entry |
| `scripts/lint-draft.py` | the mechanical checks above |

`capture.py` and `measure.py` run the notarized release builds with `TABLEPRO_UI_TEST_SANDBOX`, so
the real TablePro data on this Mac is never read or written. They drive the app through System
Events: the terminal needs Accessibility and Automation permission, and the Mac must stay unlocked.
Tell the user before a run that it will take the keyboard focus for a few minutes.
