#!/usr/bin/env python3
"""Capture TablePro windows from release builds, in a sandbox, for a release post's figures.

A scene file (JSON) names the connections, their restored tabs, the window size in points and the
appearances. Each version in --versions is captured with the same scene, so a before and after
pair shows the same data. Output: <out>/<scene>-<version>-<appearance>.png, 2x, rounded corners as
alpha, no shadow.

  capture.py scene.json --versions 0.89.0,0.90.0 --out <scratchpad>/shots
"""
import argparse
import json
import sys
import tempfile
import time
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))
import appsandbox as sb  # noqa: E402


def main():
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument("scene", type=Path)
    parser.add_argument("--versions", required=True, help="comma-separated release versions, e.g. 0.89.0,0.90.0")
    parser.add_argument("--out", type=Path, required=True)
    parser.add_argument("--cache", type=Path, default=Path(tempfile.gettempdir()) / "tablepro-releases",
                        help="where release builds are downloaded (default: %(default)s)")
    options = parser.parse_args()

    scene = json.loads(options.scene.read_text())
    name = options.scene.stem
    options.out.mkdir(parents=True, exist_ok=True)
    work = Path(tempfile.mkdtemp(prefix="tablepro-capture-"))
    sb.require_accessibility()

    for version in [v.strip() for v in options.versions.split(",") if v.strip()]:
        app = sb.release_app(version, options.cache)
        for appearance in scene.get("appearances", ["light", "dark"]):
            sandbox = sb.Sandbox(work, "%s-%s-%s" % (name, version, appearance),
                                 scene["connections"], scene.get("defaults")).build()
            try:
                with sb.RunningApp(app, sandbox, work / ("%s-%s-%s.log" % (name, version, appearance)),
                                   frame=scene.get("window", [1216, 684]), appearance=appearance) as running:
                    running.launched()
                    running.bring_forward()
                    wanted = scene.get("tableLoads", 1)
                    if wanted:
                        running.wait_for("%d table loads" % wanted,
                                         lambda: len(running.table_loads()) >= wanted or None, timeout=90)
                    for step in scene.get("keys", []):
                        running.keystroke(step["key"], tuple(step.get("modifiers", ())))
                        time.sleep(step.get("wait", 1.0))
                    time.sleep(scene.get("settle", 3))
                    path = options.out / ("%s-%s-%s.png" % (name, version, appearance))
                    running.capture(path)
                    sb.log("wrote %s" % path)
            finally:
                sandbox.remove()
    return 0


if __name__ == "__main__":
    try:
        sys.exit(main())
    except sb.Failure as error:
        sb.log("capture stopped: %s" % error)
        sys.exit(2)
