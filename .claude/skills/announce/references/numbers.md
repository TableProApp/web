# Counts and measurements

A number in an announcement is a claim. It is measured on the release builds, stated with its
before value, and reproducible from the method section.

## 1. Counts

```bash
python3 .claude/skills/announce/scripts/count-changes.py ../TablePro/apple/CHANGELOG.md 0.90.0
```

- **Changes** = every bullet of the version's section: Added, Changed, Deprecated, Removed, Fixed,
  Security.
- **Fixes** = the `### Fixed` bullets only. Write "9 fixes", never "9 bugs fixed": one bullet can
  cover several issues.
- Never count issues, commits or pull requests.
- A Mac post counts the whole `apple/CHANGELOG.md` section. An iPhone and iPad post counts only the
  entries that name iPhone, iPad or iOS between the two `ios-v*` tags (`references/platforms.md`).

## 2. When a release claims speed or memory

The changelog says "much less memory" or "faster"; the post says how much. Pull request numbers
are not enough: they measure one piece (a buffer, a proxy test) on a development build. Measure the
two release builds, the previous stable against this one, on the same Mac, the same data and the
same steps.

### Memory

```bash
python3 .claude/skills/announce/scripts/measure.py result --versions 0.89.0,0.90.0 \
  --database <scratch db> --sql 'SELECT * FROM trips_1m;' --runs 3
python3 .claude/skills/announce/scripts/measure.py tabs --versions 0.89.0,0.90.0 \
  --database <scratch db> --sql 'SELECT * FROM trips_1m;' --tabs 3 --hold 300
```

- `result`: one query tab runs the statement with **Execute Query Without Limit**
  (`Command-Option-Return`), then the app's footprint is read once it settles. Reported: the
  footprint before the run, with the result held, and the difference.
- `tabs`: the same statement in N tabs, one after another, then held idle for `--hold` seconds,
  sampling every 5 s. Report the value it settles at.
- **Prove the mechanism fired before you credit it.** A drop in the footprint is not proof: in
  0.90 three tabs never reached the off-screen budget, and the drop that run showed came from
  something else. Read the threshold from the source at the tag (the budget by RAM, the row cap),
  size the scenario past it, and check the side effect while it runs: spill files in
  `~/Library/Caches/com.TablePro/ResultSpill`, a log line, a trace. `measure.py` reports the spill
  files with each sample.
- **Three runs that disagree are not a median.** When one run differs by more than 10 %, find out
  why before quoting any of them.
- The metric is `phys_footprint` from `proc_pid_rusage`: the number Activity Monitor shows in its
  Memory column. Say so in the method section.
- Seed the data with SQL in the post's method section, so a reader can repeat it: the 1M x 20
  `trips_1m` table of issue #4521 is the reference workload.

### Time

The app's own harness times launch, opening a table and switching tabs, from the app's traces:

```bash
../TablePro/apple/scripts/benchmark-app-paths.sh --app <release TablePro.app> \
  --paths table-sqlite,tabs-next,tabs-recent --runs 10
```

Run it on both release builds (`scripts/appsandbox.py` downloads them to the cache
`capture.py` uses), interleaved: old, new, old, new. Timing needs an idle Mac: when the load
average is over half the core count the harness says so, and the numbers say more about the load
than the app. Wait, or quote memory only and say timing was not measured.

## 3. Stating a number

- **Before and after, with units, in one sentence, both versions named**: "496 MB instead of 759 MB
  on 0.89.0". A percentage or a multiple only after the absolute values, never alone.
- **The scenario in the same sentence**: what was held, how many rows and columns, which engine.
- **The statistic**: the median of N runs. Timing gives the median and the 95th percentile.
- **What it costs**, when anything: "Going back to a tab whose result moved to disk reads it back
  from the file first." Measure that too when you can, and give the number.
- **Where nothing changes**: "A table page of 1,000 rows was already small; you will not see a
  difference there." Readers who see no change otherwise distrust the rest.
- **One sentence of cause**, without internals the reader cannot use: "Results are kept as columns
  in TablePro's shared core instead of one object per cell."
- **No "up to"** unless the sentence names the case that produced the top value.
- Round to what the method can tell apart: MB to the unit, seconds to two significant digits.
- Bars in a chart start at zero (`scripts/chart.py` does).

## 4. The method section

`## How it was measured`, at the end, before Getting it. Bullets:

- The Mac: model, chip, memory, macOS version (`sysctl -n hw.model`, `sw_vers`).
- The builds: the two notarized release builds, by version.
- The data: the engine and version, the table, and the SQL that seeded it.
- The steps and the metric: what was run, how long it was held, `phys_footprint`.
- The runs and the statistic.
- Anything that ran beside it ("other apps were running; memory numbers are not sensitive to that,
  timing is").

Short. The reader needs enough to repeat it, not a paper.

## 5. When nothing can be measured

When the claim cannot be measured on this Mac (a server-side change, an account feature, a device
you do not have), say what changed in behavior instead and quote no number. Never quote a pull
request's development-build number as the release's.
