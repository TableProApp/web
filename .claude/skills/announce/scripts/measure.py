#!/usr/bin/env python3
"""Measure how much memory TablePro release builds use holding a large result, in a sandbox.

  measure.py result --versions 0.89.0,0.90.0 --database tp_bench --sql 'SELECT * FROM trips_1m;'
  measure.py tabs   --versions 0.89.0,0.90.0 --database tp_bench --sql 'SELECT * FROM trips_1m;' --tabs 3

result: one query tab runs the statement with Execute Query Without Limit (Command-Option-Return);
the footprint is read before the run and once it settles, then sampled for --hold seconds.
tabs: the same statement in --tabs tabs, run one after another, then held idle for --hold seconds.
Each sample also counts the spill files in ~/Library/Caches/com.TablePro/ResultSpill, so a drop
can be told apart from a spill (references/numbers.md).

The metric is phys_footprint (proc_pid_rusage), what Activity Monitor's Memory column shows.
Versions are interleaved run by run. Prints JSON with every run and the medians.
"""
import argparse
import json
import os
import platform
import statistics
import subprocess
import sys
import tempfile
import time
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))
import appsandbox as sb  # noqa: E402

RETURN = 36
SPILL = Path.home() / "Library" / "Caches" / "com.TablePro" / "ResultSpill"


def spilled():
    # Results moved to disk since 0.90 (#4881); the files go when the app quits.
    files = list(SPILL.glob("tablepro-result-*.spill")) if SPILL.is_dir() else []
    return {"files": len(files), "mb": round(sum(f.stat().st_size for f in files) / 2**20, 1)}


def settle(running, floor, timeout=300):
    deadline, history = time.monotonic() + timeout, []
    while time.monotonic() < deadline:
        history.append(running.footprint_mb())
        window = history[-6:]
        if len(window) == 6 and window[-1] > floor + 50 and max(window) - min(window) < max(5.0, 0.01 * window[-1]):
            return window[-1]
        time.sleep(1)
    raise sb.Failure("the footprint never settled: %s" % history[-10:])


def one_run(app, options, version, index, work):
    spec = {"name": "Bench", "type": "PostgreSQL", "host": options.host, "port": options.port,
            "user": options.user, "database": options.database,
            "tabs": [{"sql": options.sql, "title": "Query %d" % (n + 1), "database": options.database}
                     for n in range(options.tabs)]}
    sandbox = sb.Sandbox(work, "%s-%s-%d" % (options.mode, version, index), [spec]).build()
    try:
        with sb.RunningApp(app, sandbox, work / ("%s-%s-%d.log" % (options.mode, version, index))) as running:
            running.launched()
            running.bring_forward()
            time.sleep(10)
            idle = running.footprint_mb()
            steps = [idle]
            for n in range(options.tabs):
                if n:
                    running.keystroke("]", ("command", "shift"))
                    time.sleep(3)
                running.keystroke(RETURN, ("command", "option"))
                steps.append(settle(running, steps[-1]))
            series, spills = [], []
            for _ in range(max(1, options.hold // 5)):
                time.sleep(5)
                series.append(running.footprint_mb())
                spills.append(spilled())
            return {"idle": idle, "steps": steps[1:], "held": series[-1], "result": round(series[-1] - idle, 1),
                    "series": series, "spilled": spills[-1], "spillSeries": spills}
    finally:
        sandbox.remove()


def machine():
    def sysctl(name):
        return subprocess.run(["sysctl", "-n", name], capture_output=True, text=True).stdout.strip()
    return {"model": sysctl("hw.model"), "chip": sysctl("machdep.cpu.brand_string"),
            "memoryGB": int(sysctl("hw.memsize")) // 2**30, "macOS": platform.mac_ver()[0]}


def main():
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument("mode", choices=["result", "tabs"])
    parser.add_argument("--versions", required=True)
    parser.add_argument("--database", required=True)
    parser.add_argument("--sql", required=True)
    parser.add_argument("--host", default="127.0.0.1")
    parser.add_argument("--port", type=int, default=5432)
    parser.add_argument("--user", default=os.environ.get("USER", ""))
    parser.add_argument("--tabs", type=int)
    parser.add_argument("--hold", type=int)
    parser.add_argument("--runs", type=int, default=3)
    parser.add_argument("--cache", type=Path, default=Path(tempfile.gettempdir()) / "tablepro-releases")
    options = parser.parse_args()
    options.tabs = options.tabs or (1 if options.mode == "result" else 3)
    options.hold = options.hold or (30 if options.mode == "result" else 300)

    sb.require_accessibility()
    versions = [v.strip() for v in options.versions.split(",") if v.strip()]
    apps = {v: sb.release_app(v, options.cache) for v in versions}
    work = Path(tempfile.mkdtemp(prefix="tablepro-measure-"))
    runs = {v: [] for v in versions}
    for index in range(options.runs):
        for version in versions:
            row = one_run(apps[version], options, version, index, work)
            runs[version].append(row)
            sb.log("%s run %d: idle %.1f MB, held %.1f MB, %d spill files (%.1f MB)" % (
                version, index + 1, row["idle"], row["held"], row["spilled"]["files"], row["spilled"]["mb"]))
    load = os.getloadavg()[0]
    print(json.dumps({
        "mode": options.mode, "sql": options.sql, "tabs": options.tabs, "hold": options.hold,
        "machine": machine(), "loadAverage": round(load, 1), "runs": runs,
        "median": {v: {k: statistics.median(r[k] for r in rows) for k in ("idle", "held", "result")}
                   for v, rows in runs.items()},
    }, indent=2))
    return 0


if __name__ == "__main__":
    try:
        sys.exit(main())
    except sb.Failure as error:
        sb.log("measure stopped: %s" % error)
        sys.exit(2)
