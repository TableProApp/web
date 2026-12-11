#!/usr/bin/env python3
"""Count a version's changes and fixes in a Keep a Changelog file.

  count-changes.py ../TablePro/apple/CHANGELOG.md 0.90.0

Changes are every bullet of the version's section; fixes are the bullets under ### Fixed. With
--ios, only bullets that name iPhone, iPad or iOS count.
"""
import argparse
import json
import re
import sys
from pathlib import Path

HEADING = re.compile(r"^## \[(?P<version>[^\]]+)\]")
SECTION = re.compile(r"^### (?P<name>.+?)\s*$")
IOS = re.compile(r"\b(iPhone|iPad|iOS)\b")


def main():
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument("changelog", type=Path)
    parser.add_argument("version")
    parser.add_argument("--ios", action="store_true", help="count only entries that name iPhone, iPad or iOS")
    options = parser.parse_args()

    lines = options.changelog.read_text(encoding="utf-8").splitlines()
    inside, section, lead, counts = False, None, [], {}
    for line in lines:
        heading = HEADING.match(line)
        if heading:
            if inside:
                break
            inside = heading.group("version") == options.version
            continue
        if not inside:
            continue
        match = SECTION.match(line)
        if match:
            section = match.group("name")
            counts.setdefault(section, 0)
        elif line.startswith("- ") and section:
            if not options.ios or IOS.search(line):
                counts[section] += 1
        elif section is None and line.strip():
            lead.append(line.strip())

    if not inside and not counts:
        print("no section for %s in %s" % (options.version, options.changelog), file=sys.stderr)
        return 1
    total = sum(counts.values())
    fixes = counts.get("Fixed", 0)
    print(json.dumps({"version": options.version, "sections": counts, "changes": total, "fixes": fixes,
                      "lead": lead}, indent=2))
    print("%d changes, %d of them fixes" % (total, fixes), file=sys.stderr)
    return 0


if __name__ == "__main__":
    sys.exit(main())
