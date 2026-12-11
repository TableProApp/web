#!/usr/bin/env python3
"""Render a before/after bar chart for a release post, light and dark, at 1408 px wide.

  chart.py spec.json --out <dir>

The spec: {"name": "memory", "unit": "MB", "before": "0.89.0", "after": "0.90.0",
           "rows": [{"label": "One 1M-row result", "before": 759, "after": 496}, ...]}

Bars start at zero and share one scale. The old version is gray, the new one the site's accent.
Writes <dir>/<name>-light.png and <dir>/<name>-dark.png. Needs chrome-headless-shell
(PUPPETEER_EXECUTABLE_PATH or --chrome) and the Inter TTFs that scripts/assets/prepare_fonts.py
writes (--fonts).
"""
import argparse
import glob
import html
import json
import os
import subprocess
import sys
import tempfile
from pathlib import Path

WIDTH = 704
PAD = 32
HEAD = 40
LABEL = 26
BAR = 26
GAP = 6
ROW_GAP = 26

THEMES = {
    "light": {"bg": "oklch(1 0 0)", "fg": "oklch(0.145 0 0)", "muted": "oklch(0.5 0 0)",
              "before": "oklch(0.86 0 0)", "after": "oklch(0.72 0.178 55)"},
    "dark": {"bg": "oklch(0.18 0 0)", "fg": "oklch(0.97 0 0)", "muted": "oklch(0.72 0 0)",
             "before": "oklch(0.36 0 0)", "after": "oklch(0.72 0.178 55)"},
}


def number(value, unit):
    text = "{:,}".format(value) if float(value).is_integer() else "{:,.1f}".format(value)
    return "%s %s" % (text, unit) if unit else text


def page(spec, theme, fonts):
    colors = THEMES[theme]
    top = max(max(r["before"], r["after"]) for r in spec["rows"])
    track = WIDTH - 2 * PAD - 120
    rows = []
    for row in spec["rows"]:
        bars = []
        for side in ("before", "after"):
            width = max(2, round(track * row[side] / top))
            bars.append(
                '<div class="bar"><span class="fill %s" style="width:%dpx"></span>'
                '<span class="value">%s</span></div>' % (side, width, html.escape(number(row[side], spec.get("unit", "")))))
        rows.append('<div class="row"><div class="label">%s</div>%s</div>' % (html.escape(row["label"]), "".join(bars)))
    content = PAD * 2 + HEAD + len(spec["rows"]) * (LABEL + 2 * BAR + GAP) + (len(spec["rows"]) - 1) * ROW_GAP
    # A figure is at most 2:1 (references/visuals.md), so a short chart is centered in a taller frame.
    height = max(content, WIDTH // 2)
    style = """
@font-face { font-family: Inter; font-weight: 500; src: url("file://%(f)s/inter-latin-500.ttf"); }
@font-face { font-family: Inter; font-weight: 600; src: url("file://%(f)s/inter-latin-600.ttf"); }
* { margin: 0; box-sizing: border-box; }
html, body { width: %(w)dpx; height: %(h)dpx; background: %(bg)s; color: %(fg)s;
  font-family: Inter, -apple-system, sans-serif; font-weight: 500; -webkit-font-smoothing: antialiased; }
body { padding: %(pad)dpx; display: flex; flex-direction: column; justify-content: center; }
.head { height: %(head)dpx; display: flex; gap: 20px; font-size: 14px; color: %(muted)s; }
.key { display: flex; align-items: center; gap: 8px; height: 18px; }
.key i { width: 12px; height: 12px; border-radius: 3px; display: inline-block; }
.row + .row { margin-top: %(rowgap)dpx; }
.label { height: %(label)dpx; font-size: 15px; font-weight: 600; }
.bar { height: %(bar)dpx; display: flex; align-items: center; gap: 10px; }
.bar + .bar { margin-top: %(gap)dpx; }
.fill { height: 20px; border-radius: 4px; display: block; }
.before { background: %(before)s; } .after { background: %(after)s; }
.value { font-size: 14px; font-variant-numeric: tabular-nums; white-space: nowrap; }
""" % dict(f=fonts, w=WIDTH, h=height, pad=PAD, head=HEAD, label=LABEL, bar=BAR, gap=GAP, rowgap=ROW_GAP, **colors)
    head = ('<div class="head"><span class="key"><i class="before"></i>%s</span>'
            '<span class="key"><i class="after"></i>%s</span></div>'
            % (html.escape(spec["before"]), html.escape(spec["after"])))
    return "<!doctype html><meta charset=utf-8><style>%s</style><body>%s%s</body>" % (style, head, "".join(rows)), height


def chrome_path(given):
    if given:
        return given
    if os.environ.get("PUPPETEER_EXECUTABLE_PATH"):
        return os.environ["PUPPETEER_EXECUTABLE_PATH"]
    found = sorted(glob.glob(os.path.expanduser(
        "~/.cache/*/chrome-headless-shell/*/chrome-headless-shell-mac-arm64/chrome-headless-shell")))
    if not found:
        sys.exit("no chrome-headless-shell: set PUPPETEER_EXECUTABLE_PATH or pass --chrome")
    return found[-1]


def main():
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument("spec", type=Path)
    parser.add_argument("--out", type=Path, required=True)
    parser.add_argument("--chrome")
    parser.add_argument("--fonts", type=Path, default=Path("~/.cache/tablepro-og-fonts").expanduser())
    options = parser.parse_args()

    spec = json.loads(options.spec.read_text())
    if not (options.fonts / "inter-latin-500.ttf").is_file():
        sys.exit("no Inter in %s: run python3 scripts/assets/prepare_fonts.py %s" % (options.fonts, options.fonts))
    chrome = chrome_path(options.chrome)
    options.out.mkdir(parents=True, exist_ok=True)
    work = Path(tempfile.mkdtemp(prefix="tablepro-chart-"))
    for theme in THEMES:
        document, height = page(spec, theme, options.fonts)
        source = work / ("%s.html" % theme)
        source.write_text(document, encoding="utf-8")
        target = options.out / ("%s-%s.png" % (spec["name"], theme))
        subprocess.run([chrome, "--hide-scrollbars", "--force-device-scale-factor=2",
                        "--window-size=%d,%d" % (WIDTH, height), "--screenshot=%s" % target,
                        "--virtual-time-budget=2000", source.as_uri()],
                       check=True, capture_output=True)
        print(target)
    return 0


if __name__ == "__main__":
    sys.exit(main())
