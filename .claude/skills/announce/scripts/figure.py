#!/usr/bin/env python3
"""Put a release post's figure on the site: the image ladder and its assets.json entry.

  figure.py --slug tablepro-0-90 --n 1 --light pair-light.png [--dark pair-dark.png] \
    --alt "..." --caption "..." --description "..."

Scales each master to 1408 and 704 px wide (or to its own width when narrower), writes
public/images/blog/blog-<slug>-<n>-<light|dark>-<width>.<avif|webp>, each under --max-bytes,
lowering the quality until it fits, and adds or replaces blog-<slug>-<n> in
resources/data/assets.json. Run `php artisan assets:generate` after it.
"""
import argparse
import json
import subprocess
import sys
from pathlib import Path


def web_root():
    # The checkout you run it from, so a post in a worktree gets its own files.
    here = Path.cwd()
    return here if (here / "resources" / "data" / "assets.json").is_file() else Path(__file__).resolve().parents[4]


ROOT = web_root()

WIDTHS = (704, 1408)
MIN_ASPECT, MAX_ASPECT = 0.75, 2.0


def size(path):
    out = subprocess.run(["magick", "identify", "-format", "%w %h", str(path)], check=True,
                         capture_output=True, text=True).stdout.split()
    return int(out[0]), int(out[1])


def encode(master, target, width, max_bytes):
    for quality in (70, 62, 55, 48, 42, 36, 30):
        command = ["magick", str(master), "-resize", "%dx" % width, "-strip", "-quality", str(quality)]
        if target.suffix == ".webp":
            command += ["-define", "webp:method=6"]
        subprocess.run(command + [str(target)], check=True)
        if target.stat().st_size <= max_bytes:
            return quality
    raise SystemExit("%s stays over %d bytes at quality 30: crop the master or simplify it" % (target, max_bytes))


def main():
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument("--slug", required=True)
    parser.add_argument("--n", type=int, required=True)
    parser.add_argument("--light", type=Path, required=True)
    parser.add_argument("--dark", type=Path)
    parser.add_argument("--type", default="screenshot", choices=["screenshot", "detail"])
    parser.add_argument("--alt", required=True)
    parser.add_argument("--caption", required=True)
    parser.add_argument("--description", required=True)
    parser.add_argument("--max-bytes", type=int, default=200_000)
    options = parser.parse_args()

    masters = {"light": options.light}
    if options.dark:
        masters["dark"] = options.dark
    dims = {variant: size(path) for variant, path in masters.items()}
    if len(set(dims.values())) != 1:
        raise SystemExit("light and dark masters differ in size: %s" % dims)
    width, height = dims["light"]
    if not MIN_ASPECT <= width / height <= MAX_ASPECT:
        raise SystemExit("aspect %d:%d is outside 3:4 to 2:1; frame it again (references/visuals.md §4)" % (width, height))
    if width < 1200:
        raise SystemExit("master is %d px wide; a figure needs at least 1200" % width)

    base = "blog-%s-%d" % (options.slug, options.n)
    top = min(width, WIDTHS[-1])
    widths = [w for w in WIDTHS if w < top] + [top]
    out_height = round(top * height / width)
    public = ROOT / "public" / "images" / "blog"
    for variant, master in masters.items():
        for w in widths:
            for fmt in ("avif", "webp"):
                target = public / ("%s-%s-%d.%s" % (base, variant, w, fmt))
                quality = encode(master, target, w, options.max_bytes)
                print("%s %d bytes (q%d)" % (target.relative_to(ROOT), target.stat().st_size, quality))

    source = {"widths": widths, "formats": ["avif", "webp"], "width": top, "height": out_height}
    entry = {
        "kind": "figure", "type": options.type, "family": "blog", "ownerRepo": "web", "slot": True,
        "handoffPriority": "P3",
        "usedOn": [{"path": "/blog/%s" % options.slug, "section": "figure-%d" % options.n}],
        "aspect": "%d:%d" % (width, height), "priority": False,
        "theme": "both" if "dark" in masters else "single", "locale": "shared", "mobile": None,
        "description": {"en": options.description, "vi": None},
        "alt": {"en": options.alt, "vi": None},
        "caption": {"en": options.caption, "vi": None},
        "replacement": {"dir": "public/images/blog", "base": base},
        "status": "supplied",
        "src": {variant: dict(source) for variant in masters},
        "legacySource": None,
    }
    manifest_path = ROOT / "resources" / "data" / "assets.json"
    manifest = json.loads(manifest_path.read_text(encoding="utf-8"))
    assets = manifest["assets"]
    if base in assets:
        assets[base] = entry
    else:
        keys = list(assets)
        last_blog = max((i for i, k in enumerate(keys) if k.startswith("blog-")), default=len(keys) - 1)
        rebuilt = {}
        for i, key in enumerate(keys):
            rebuilt[key] = assets[key]
            if i == last_blog:
                rebuilt[base] = entry
        manifest["assets"] = rebuilt
    # The post's figures sit together, in slot order.
    keys = list(manifest["assets"])
    own = sorted((k for k in keys if k.startswith("blog-%s-" % options.slug)), key=lambda k: int(k.rsplit("-", 1)[1]))
    first = min(keys.index(k) for k in own)
    others = [k for k in keys if k not in own]
    manifest["assets"] = {k: manifest["assets"][k] for k in others[:first] + own + others[first:]}
    manifest_path.write_text(json.dumps(manifest, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print("assets.json: %s (%s, %s)" % (base, entry["aspect"], entry["theme"]))
    print('in the post: <asset-slot id="%s"></asset-slot>' % base)
    return 0


if __name__ == "__main__":
    sys.exit(main())
