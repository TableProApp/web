# Fact checks

`lint-draft.py` checks how a sentence reads; this file checks whether it is true. Work it top to
bottom on the post, then on the newsletter and the X posts written from it. Read the app and the docs
at the release tag (`git show v<version>:<path>`), never at a branch tip: `main` already carries the
next version.

## 1. Every featured change is in the build

```bash
gh pr view <n> -R TableProApp/TablePro --json mergeCommit --jq .mergeCommit.oid
git -C ../TablePro merge-base --is-ancestor <merge commit> v<version> && echo included
```

On a beta tag (it sits on `release/X.Y`), prove it by content instead: the pull request's changelog
fragment exists at the tag (`git ls-tree v<tag> apple/changelog.d/ | grep /<pr>.`), or
`git diff <merge commit> v<tag> -- <the view's folder>` is empty.

## 2. A behavior change matches what the old code did

Read the diff before writing "X now does Y". Before grouping several things under one verb ("joins,
unions and CTEs are read-only now"), confirm each one changed. A fix is tied to a version only when
git agrees:

```bash
git -C ../TablePro log --oneline -S "<symbol the fix touched>" -- <path>
git -C ../TablePro show v<previous>:<path> | grep -n "<the old code>"
```

If the broken code is also at the tag before, it was never a regression: say what was wrong without
naming a version.

## 3. A plugin feature needs a published binary

```bash
gh release view v<version> -R TableProApp/TablePro --json assets --jq '.assets[].name' | grep '^<Target>-'
curl -s https://updates.tablepro.app/plugins/v3.json | python3 -c \
  'import json,sys; [print(p["id"], [r["version"] for r in p["releases"]]) for p in json.load(sys.stdin)["plugins"] if "<Target>" in p["id"]]'
```

`<Target>` is the plugin's key in `../TablePro/.github/plugin-registry.json`. If a check fails, the
plugin ships first or the sentence goes.

## 4. Every figure shows this release

- It was captured by `scripts/capture.py` from the notarized build of this version, or of the
  previous one for a "before".
- A docs image is used only when nothing else can show the feature (account features), and only
  after `git -C ../tablepro-docs log -1 --format='%ad %s' --date=short -- images/<file>.png` dates it
  after the change and before the next one, and the view's code did not change between the shot and
  the tag. A docs image at exactly 1560 x 960 is a "Screenshot coming soon" card.
- No Debug build, no pull request screenshot, no image from `main` after the tag.

## 5. Labels and shortcuts come from the app at the tag

The docs paraphrase and follow `main`, where a menu may already have moved (0.90's **View > Focus**
is **Navigate > Focus** in the docs a week later). Take the string from the source at the tag:

```bash
git -C ../TablePro grep -n 'String(localized: "<label>")' v<version> -- apple/TablePro/Core/Menu apple/TablePro/Views/Settings
git -C ../TablePro show v<version>:apple/TablePro/Models/UI/KeyboardShortcutModels.swift | grep -n "<command>"
```

A label the docs give may not exist at the tag at all: 0.90's docs named **Query > Fetch All Rows**,
which no 0.90 menu has. When the grep finds nothing, the sentence goes.

Name a surface as the docs page and earlier posts name it, not as the changelog or the code does
(`references/post.md` §3).

Watch labels that change by engine: "Close Tabs for Other Databases" reads "Other Schemas" on Oracle,
Dameng and BigQuery. Write shortcuts as the changelog does (`Control-Option-Command-0`).

## 6. Tiers, defaults and thresholds

```bash
git -C ../TablePro show v<version>:apple/TablePro/Models/Settings/ProFeature.swift | grep -n -A3 "case <feature>"
```

- `requiredTier` is the lowest tier that includes a feature, and Team includes Pro.
- Describe a gate as it behaves: a locked overlay is not a disabled menu item.
- Quote a number that decides a behavior (a budget, a default, a limit) only after reading every
  constant around it, including the range a comparison runs over and how it scales with the Mac.

## 7. Every number was measured

Each number in the post traces to a run of `scripts/measure.py` or the app's benchmark harness on
the two release builds (`references/numbers.md`), and the method section names the Mac, the builds,
the data, the steps, the metric and the runs. Counts come from `scripts/count-changes.py`.

A number credited to a mechanism (a spill, a cache, a cap) needs proof the mechanism ran in that
measurement, not only a drop in the total. In the 0.90 runs the footprint fell with three tabs open
while no spill file was ever written: the drop came from something else, and the post quotes no
number for the spill.

## 8. Every URL resolves

`lint-draft.py --docs-ref origin/main` resolves each `docs.tablepro.app` page and image against the
docs' main branch, after `git -C ../tablepro-docs fetch`: the local checkout may sit on an old
branch. For an anchor, read the headings at the docs' deployed commit:

```bash
git -C ../tablepro-docs show origin/main:<section>/<page>.mdx | grep -n "^## "
```

The docs page for a feature may describe `main`'s behavior. Link the page, and take the post's
words from the app at the tag (§5).

## 9. Privacy, money and promises

- No privacy or security claim in the title, description or newsletter subject. In the body, state
  it with its mechanism and its limit.
- No price. Paid features name their plan only.
- Nothing promised for a future version. "Coming in 0.91" is never written.
- No person's name, no city, no competitor.
