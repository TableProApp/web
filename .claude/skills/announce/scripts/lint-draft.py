#!/usr/bin/env python3
"""Mechanical checks for a release announcement: the post, the newsletter or the X posts.

  lint-draft.py --blog resources/blog/<slug>.md [--changelog ../TablePro/apple/CHANGELOG.md --version 0.90.0]
  lint-draft.py --newsletter <scratchpad>/newsletter-v<version>.md
  lint-draft.py --x <scratchpad>/x-posts-v<version>.md

Exits 1 on anything under "Fix". Banned words are ../TablePro/scripts/check-banned-words.sh;
whether a sentence is true is references/fact-checks.md.
"""
import argparse
import json
import re
import subprocess
import sys
from pathlib import Path


def web_root():
    # The checkout you run it from, so a post in a worktree gets its own files.
    here = Path.cwd()
    return here if (here / "resources" / "data" / "assets.json").is_file() else Path(__file__).resolve().parents[4]


WEB_ROOT = web_root()

HARD, SOFT = "hard", "soft"
ASSETS = WEB_ROOT / "resources" / "data" / "assets.json"
PUBLIC = WEB_ROOT / "public"
DEFAULT_DOCS = WEB_ROOT.parent / "tablepro-docs"

FRONTMATTER = re.compile(r"\A---\n(.*?)\n---\n", re.S)
ASSET_SLOT = re.compile(r'<asset-slot id="([^"]*)"></asset-slot>')
URL = re.compile(r"https?://\S*[^\s.,;:!?'\")\]]")
DOCS_URL = re.compile(r"https://docs\.tablepro\.app/([A-Za-z0-9_./-]*)")
THREAD_HEADER = re.compile(r"^##\s+(\d+)/(\d+)\b")
MARKDOWN = re.compile(r"\*\*|`|\[[^\]]+\]\([^)]+\)")
FIRST_PERSON = re.compile(r"(?<![\w'’])(?:(?i:we|us|our|ours|my|mine)|I|me)(?:['’](?i:m|ve|ll|d|re))?(?![\w'’])")
EMOJI = re.compile("[\U0001F300-\U0001FAFF\u2600-\u27BF\U0001F1E6-\U0001F1FF\u2B00-\u2BFF]")
EMOJI_BASE = "[\U0001F300-\U0001FAFF\u2600-\u27BF\u2B00-\u2BFF][\uFE0F\U0001F3FB-\U0001F3FF]?"
# X counts a flag, a skin-toned emoji or a joined sequence (U+200D) as one emoji of weight 2.
EMOJI_SEQUENCE = re.compile(f"[\U0001F1E6-\U0001F1FF]{{2}}|{EMOJI_BASE}(?:\u200D{EMOJI_BASE})*")
BRITISH = re.compile(r"colour|behaviour|honour|recognis|organis|favourite|licence\b", re.I)
DIGIT = re.compile(r"\d")
WORD = re.compile(r"[A-Za-z0-9][\w'’.,/-]*")

STANDARD_SECTIONS = {"also new", "fixes", "security", "how it was measured", "getting it"}
HYPE = ["is out", "is here", "excited", "thrilled", "biggest", "huge", "finally", "game-changer", "game changer",
        "and much more", "and more", "you asked, we listened", "worth your time", "you will notice", "blazing",
        "supercharge", "seamless", "effortless", "powerful", "revolutionary", "best-in-class"]
# The X voice is a developer talking ("is out" is fine there); these stay out of every draft.
X_HYPE = {"and much more", "and more", "game-changer", "game changer", "you asked, we listened", "blazing",
          "supercharge", "revolutionary", "best-in-class"}
INTENSIFIERS = ["much", "significantly", "dramatically", "greatly", "massively", "vastly", "hugely", "way faster",
                "a lot", "tons of", "many", "several", "various", "numerous", "a number of"]
COMPARATIVES = ["faster", "slower", "quicker", "smaller", "lighter", "less memory", "more responsive",
                "snappier", "smoother", "leaner"]
PRIVACY = re.compile(r"end-to-end|encrypt|secure|privacy|private|zero-knowledge", re.I)
ALT_OPENERS = re.compile(r"^(screenshot|image|picture|photo) of\b", re.I)
NUMBER_WITH_UNIT = re.compile(r"\d[\d,.]*\s?(MB|GB|KB|ms|s|seconds|minutes)\b")

DESCRIPTION_MAX = 155
TITLE_SEO_MAX = 60
OPENING_MAX_WORDS = 60
FIRST_FIGURE_WORDS = 150
SENTENCE_SOFT, SENTENCE_HARD = 25, 35
ALT_MAX = 250
MIN_ASPECT, MAX_ASPECT = 0.75, 2.0
SUBJECT_FIRST_ITEM = 40
PREVIEW_MIN, PREVIEW_MAX = 40, 90
NEWSLETTER_WORDS = (150, 250)
MAIL_IMAGE = re.compile(r"<img\b[^>]*>")
MAIL_IMAGE_HOST = "https://tablepro.app/images/blog/"
MAIL_IMAGE_SRC = re.compile(re.escape(MAIL_IMAGE_HOST) + r"(?P<file>(?P<slot>[a-z0-9-]+?)-light-\d+\.webp)$")
X_POST_MAX, X_LINK = 280, 23
X_LIGHT = ((0x0000, 0x10FF), (0x2000, 0x200D), (0x2010, 0x201F), (0x2032, 0x2037))
PLACEHOLDER_SIZE = (1560, 960)


def lines_of(text):
    return text.split("\n")


def word_count(text):
    # Words only: list markers, heading marks and {#anchors} are not words.
    return len(WORD.findall(re.sub(r"\{#[^}]*\}", "", text)))


def blank_frontmatter(text):
    return FRONTMATTER.sub(lambda m: "\n" * m.group(0).count("\n"), text, count=1)


def strip_code(text):
    text = re.sub(r"```.*?```", lambda m: "\n" * m.group(0).count("\n"), text, flags=re.S)
    return re.sub(r"`[^`\n]*`", "``", text)


def strip_links(text):
    return URL.sub("", re.sub(r"\[([^\]]*)\]\([^)\s]*\)", r"\1", text))


def find_term(text, term):
    # "how much" and "how many" ask a question, they claim no amount.
    guard = r"(?<!how )" if term in ("much", "many") else ""
    pattern = re.compile(guard + r"(?<![\w-])" + re.escape(term) + r"(?![\w-])", re.I)
    return [i for i, line in enumerate(lines_of(text), 1) if pattern.search(line)]


def sentences(text):
    out = []
    for i, line in enumerate(lines_of(text), 1):
        stripped = line.strip()
        if not stripped or stripped.startswith(("#", ">", "|", "---", "<", "**Subject:", "**Preview")):
            continue
        stripped = re.sub(r"^[-*]\s+", "", stripped)
        for sentence in re.split(r"(?<=[.!?])\s+(?=[A-Z0-9`*])", stripped):
            if sentence.strip():
                out.append((i, sentence.strip()))
    return out


def unquote(value):
    value = value.strip()
    if len(value) >= 2 and value[0] == value[-1] and value[0] in "\"'":
        return value[1:-1]
    return value


def check_prose(clean, kind, add):
    for i, line in enumerate(lines_of(clean), 1):
        if "\u2014" in line:
            add(HARD, "em dash", "rewrite the sentence without it", i)
        for match in BRITISH.finditer(line):
            add(HARD, "British spelling", '"%s"' % match.group(0), i)
        if kind == "x":
            continue
        for match in FIRST_PERSON.finditer(line):
            if match.group(0) != "US":
                add(HARD, "first person", '"%s": the subject is the product or "you"' % match.group(0), i)
        for match in EMOJI.finditer(line):
            add(HARD, "emoji", repr(match.group(0)), i)
        if re.search(r"!(?!\[)", line) and not line.lstrip().startswith("<!"):
            add(HARD, "exclamation mark", "state it plainly", i)
        if ";" in line and "&#" not in line:
            add(HARD if kind == "newsletter" else SOFT, "semicolon", "split the sentence", i)
        if re.search(r"\bfixed a (bug|crash|issue)\b", line, re.I):
            add(HARD, "fix wording", 'write what went wrong, not "Fixed a bug"', i)
        if re.match(r"^\*\*[^*]{1,40}\.\*\*\s+\S", line.strip()):
            add(SOFT, "bold run-in headline", "bold is for menu paths and UI labels", i)
    for phrase in HYPE:
        for line in find_term(clean, phrase):
            add(HARD if kind != "x" or phrase in X_HYPE else SOFT, "hype", '"%s"' % phrase, line)
    for word in INTENSIFIERS:
        for line in find_term(clean, word):
            add(HARD if kind != "x" else SOFT, "vague quantity", '"%s": write the number' % word, line)
    for i, sentence in sentences(clean):
        lowered = sentence.lower()
        for word in COMPARATIVES:
            if re.search(r"(?<![\w-])" + re.escape(word) + r"(?![\w-])", lowered) and not DIGIT.search(sentence):
                add(HARD if kind == "blog" else SOFT, "degree without a number",
                    '"%s" needs its number in the same sentence' % word, i)
        if re.search(r"\bup to\b", lowered) and DIGIT.search(sentence):
            add(SOFT, '"up to"', "name the case that produced the top value", i)
        count = len(sentence.split())
        if kind != "x" and count > SENTENCE_HARD and ":" not in sentence:
            add(HARD, "long sentence", "%d words, split it" % count, i)
        elif kind != "x" and count > SENTENCE_SOFT and ":" not in sentence:
            add(SOFT, "long sentence", "%d words" % count, i)


def load_assets():
    try:
        return json.loads(ASSETS.read_text(encoding="utf-8")).get("assets", {})
    except (OSError, ValueError):
        return None


def body_sections(body):
    # [(heading, text)], the opening first with no heading.
    parts = re.split(r"(?m)^## (.+)$", body)
    sections = [(None, parts[0])]
    for n in range(1, len(parts), 2):
        sections.append((re.sub(r"\s*\{#[^}]+\}\s*$", "", parts[n]).strip(), parts[n + 1]))
    return sections


def check_blog(text, path, options, add):
    front = FRONTMATTER.match(text)
    if not front:
        add(HARD, "frontmatter", "no --- block at the top")
        return
    fields = dict(re.findall(r"^(\w+):\s*(.*)$", front.group(1), re.M))
    news = fields.get("kind") == "news"
    for name in ("slug", "title", "description", "date", "author", "tags") + (() if news else ("release",)):
        if not fields.get(name):
            add(HARD, "frontmatter", "missing %s" % name)
    if fields.get("slug") and fields["slug"] != Path(path).stem:
        add(HARD, "frontmatter", "slug %s is not the filename %s" % (fields["slug"], Path(path).stem))
    if "ogPunchline" in fields:
        add(SOFT, "frontmatter", "ogPunchline: nothing reads it, drop it")

    raw_title = fields.get("title", "")
    title = unquote(raw_title)
    if ":" in raw_title and not raw_title.startswith(('"', "'")):
        add(HARD, "title", "a title with a colon must be quoted")
    if not news:
        if ": " not in title:
            add(HARD, "title", 'write "<release>: <one or two changes>"')
        elif "TablePro " in title.split(": ", 1)[1]:
            add(HARD, "title", 'the part after ": " must not contain "TablePro " (RoadmapTest)')
    for phrase in HYPE:
        if find_term(title, phrase):
            add(HARD, "title", 'hype: "%s"' % phrase)
    if len(title) > TITLE_SEO_MAX and not fields.get("seoTitle"):
        add(HARD, "title", "%d chars: add a seoTitle of %d or fewer" % (len(title), TITLE_SEO_MAX))
    if fields.get("seoTitle") and len(unquote(fields["seoTitle"])) > TITLE_SEO_MAX:
        add(HARD, "seoTitle", "over %d chars" % TITLE_SEO_MAX)
    description = unquote(fields.get("description", ""))
    if len(description) > DESCRIPTION_MAX:
        add(HARD, "description", "%d chars, at most %d" % (len(description), DESCRIPTION_MAX))
    if PRIVACY.search(description) or PRIVACY.search(title):
        add(HARD, "privacy claim", "no privacy or security claim in the title or description")
    if fields.get("author") and unquote(fields["author"]) != "TablePro Team":
        add(HARD, "author", "release posts are signed TablePro Team")

    body = text[front.end():]
    clean_body = strip_links(strip_code(body))
    sections = body_sections(body)
    opening = ASSET_SLOT.sub("", sections[0][1]).strip()
    first_paragraph = opening.split("\n\n")[0] if opening else ""
    version = re.search(r"(\d+\.\d+)", fields.get("release", ""))
    if not news:
        if not first_paragraph:
            add(HARD, "opening", "no paragraph before the first heading")
        else:
            first_sentence = re.split(r"(?<=[.!?])\s", first_paragraph, maxsplit=1)[0]
            if version and version.group(1) not in first_sentence:
                add(HARD, "opening", "the first sentence names the version %s" % version.group(1))
            if word_count(first_paragraph) > OPENING_MAX_WORDS:
                add(SOFT, "opening", "%d words, aim for %d" % (word_count(first_paragraph), OPENING_MAX_WORDS))

    for heading, _ in sections[1:]:
        if heading.endswith("?") or ":" in heading:
            add(HARD, "heading", '"%s": a statement or a noun phrase, no question or colon' % heading)
        if len(heading.split()) > 7:
            add(SOFT, "heading", '"%s": 7 words at most' % heading)

    slots = [(i, s) for i, line in enumerate(lines_of(text), 1) for s in ASSET_SLOT.findall(line)]
    for i, line in enumerate(lines_of(text), 1):
        if re.search(r"<figure\b|<img\b|<video\b|!\[", line):
            add(HARD, "raw image", "a figure is an <asset-slot> with an assets.json entry", i)
    if not news:
        if not slots:
            add(HARD, "figures", "no <asset-slot>: a release post ships with its figures")
        else:
            before = body.split('<asset-slot id="%s">' % slots[0][1], 1)[0]
            words = word_count(strip_links(strip_code(before)))
            if words > FIRST_FIGURE_WORDS:
                add(HARD, "first figure", "%d words before it, at most %d" % (words, FIRST_FIGURE_WORDS))
        for heading, content in sections[1:]:
            if heading.lower() not in STANDARD_SECTIONS and not ASSET_SLOT.search(content):
                add(SOFT, "section without a figure", '"%s": a featured change gets a figure' % heading)
        lengths = [word_count(ASSET_SLOT.sub("", c)) for h, c in sections[1:] if h.lower() not in STANDARD_SECTIONS]
        if len(lengths) >= 2 and min(lengths) and max(lengths) / min(lengths) < 2:
            add(SOFT, "section spread", "featured sections of %d to %d words: lead with the longest" % (min(lengths), max(lengths)))
        words = word_count(ASSET_SLOT.sub("", clean_body))
        if not 350 <= words <= 1100:
            add(SOFT, "length", "%d words, aim for 500 to 1,100 (Mac) or 350 to 800" % words)
        if slots:
            per_thousand = len(slots) * 1000 / max(words, 1)
            if per_thousand < 2.5:
                add(SOFT, "figures", "%.1f per 1,000 words, aim for 3 to 5" % per_thousand)

    check_slots(slots, add)

    headings = {h.lower() for h, _ in sections[1:]}
    if NUMBER_WITH_UNIT.search(clean_body) and "how it was measured" not in headings and not news:
        add(HARD, "method", 'a measured number needs a "## How it was measured" section')
    if options.changelog and options.version:
        check_against_changelog(text, headings, options, add)


def check_slots(slots, add):
    if not slots:
        return
    assets = load_assets()
    if assets is None:
        add(HARD, "asset slot", "cannot read %s" % ASSETS)
        return
    for i, slot in slots:
        entry = assets.get(slot)
        if entry is None:
            add(HARD, "asset slot", "%s has no entry in assets.json" % slot, i)
            continue
        if entry.get("status") != "supplied":
            add(HARD, "asset slot", "%s is a placeholder, which renders nothing in production" % slot, i)
        alt = (entry.get("alt") or {}).get("en") or ""
        caption = (entry.get("caption") or {}).get("en") or ""
        if not alt:
            add(HARD, "alt", "%s has no alt text" % slot, i)
        elif len(alt) > ALT_MAX:
            add(SOFT, "alt", "%s: %d chars, at most %d" % (slot, len(alt), ALT_MAX), i)
        if ALT_OPENERS.search(alt):
            add(HARD, "alt", '%s: start with what is on screen, not "screenshot of"' % slot, i)
        if not caption:
            add(HARD, "caption", "%s has no caption" % slot, i)
        elif caption.strip().rstrip(".") == alt.strip().rstrip("."):
            add(HARD, "caption", "%s repeats its alt text" % slot, i)
        if entry.get("kind") == "figure":
            try:
                w, h = (float(n) for n in entry.get("aspect", "1:1").split(":"))
                if not MIN_ASPECT <= w / h <= MAX_ASPECT:
                    add(HARD, "aspect", "%s is %s, outside 3:4 to 2:1" % (slot, entry["aspect"]), i)
            except ValueError:
                add(HARD, "aspect", "%s has no readable aspect" % slot, i)
            if entry.get("type") == "screenshot" and entry.get("theme") != "both":
                add(SOFT, "dark", "%s has no dark file" % slot, i)


def check_against_changelog(text, headings, options, add):
    sys.path.insert(0, str(Path(__file__).resolve().parent))
    content = Path(options.changelog).read_text(encoding="utf-8")
    match = re.search(r"^## \[%s\].*?(?=^## \[|\Z)" % re.escape(options.version), content, re.M | re.S)
    if not match:
        add(HARD, "changelog", "no section for %s" % options.version)
        return
    counts, section = {}, None
    for line in match.group(0).splitlines():
        if line.startswith("### "):
            section = line[4:].strip()
            counts.setdefault(section, 0)
        elif line.startswith("- ") and section:
            counts[section] += 1
    total, fixes = sum(counts.values()), counts.get("Fixed", 0)
    stated = re.search(r"([\d,]+) changes, ([\d,]+) of them fixes", text)
    if stated and (int(stated.group(1).replace(",", "")), int(stated.group(2).replace(",", ""))) != (total, fixes):
        add(HARD, "count", "the changelog has %d changes and %d fixes" % (total, fixes))
    if counts.get("Security") and "security" not in headings:
        add(HARD, "security", "the changelog has %d Security entries: add a Security section" % counts["Security"])
    if counts.get("Removed") and not any(h not in STANDARD_SECTIONS for h in headings):
        add(SOFT, "removed", "the changelog removes something: give it a section")


def check_newsletter(text, add):
    subject = re.search(r"^\*\*Subject:\*\*\s*(.+)$", text, re.M)
    if not subject:
        add(HARD, "subject", "no **Subject:** line")
    else:
        value = subject.group(1).strip()
        first = value.split(",")[0]
        if len(first) > SUBJECT_FIRST_ITEM:
            add(HARD, "subject", "first item ends at %d chars; Gmail on iOS cuts near %d" % (len(first), SUBJECT_FIRST_ITEM))
        items = [p for p in value.split(":", 1)[-1].split(",") if p.strip()]
        if len(items) > 3:
            add(SOFT, "subject", "%d items, use two or three" % len(items))
        if PRIVACY.search(value):
            add(HARD, "subject", "no privacy or security claim in the subject")
    preview = re.search(r"^\*\*Preview text:\*\*\s*(.+)$", text, re.M)
    if not preview:
        add(HARD, "preview", "no **Preview text:** line")
    elif not PREVIEW_MIN <= len(preview.group(1).strip()) <= PREVIEW_MAX:
        add(SOFT, "preview", "%d chars, aim for %d to %d" % (len(preview.group(1).strip()), PREVIEW_MIN, PREVIEW_MAX))
    body = text.split("\n---\n", 1)[-1]
    bullets = [l for l in lines_of(body) if l.startswith("- ")]
    if not 3 <= len(bullets) <= 5:
        add(HARD, "bullets", "%d bullets, three to five" % len(bullets))
    if re.search(r"(?m)^##+ ", body):
        add(HARD, "headings", "the title is the only heading")
    if re.search(r"!\[", body):
        add(HARD, "image", "write a mail image as <img>, not markdown")
    images = MAIL_IMAGE.findall(body)
    if not 1 <= len(images) <= 2:
        add(HARD, "image", "%d images, one or two figures from the post" % len(images))
    assets = load_assets() or {}
    for tag in images:
        attributes = dict(re.findall(r'(\w+)="([^"]*)"', tag))
        src = attributes.get("src", "")
        match = MAIL_IMAGE_SRC.match(src)
        if not match:
            add(HARD, "image", "src must be a light .webp on %s" % MAIL_IMAGE_HOST)
        elif not (WEB_ROOT / "public" / "images" / "blog" / match.group("file")).is_file():
            add(HARD, "image", "%s is not in public/images/blog" % match.group("file"))
        elif attributes.get("alt") != ((assets.get(match.group("slot")) or {}).get("alt") or {}).get("en"):
            add(HARD, "image", "alt of %s is not its assets.json alt" % match.group("slot"))
        if attributes.get("width") != "570":
            add(HARD, "image", 'width="570", the mail column')
    words = word_count(strip_links(MAIL_IMAGE.sub("", body)))
    if not NEWSLETTER_WORDS[0] <= words <= NEWSLETTER_WORDS[1]:
        add(SOFT, "length", "%d words, aim for %d to %d" % (words, *NEWSLETTER_WORDS))


def x_length(text):
    text = EMOJI_SEQUENCE.sub("xx", URL.sub("x" * X_LINK, text))
    return sum(1 if any(lo <= ord(c) <= hi for lo, hi in X_LIGHT) else 2 for c in text)


def check_x(text, add):
    posts = []
    for i, line in enumerate(lines_of(text), 1):
        if line.startswith("## "):
            posts.append((i, line, []))
        elif posts:
            posts[-1][2].append(line)
    if not posts:
        add(HARD, "posts", "no `## 1/4` headers, one per post")
        return
    thread = [p for p in posts if THREAD_HEADER.match(p[1])]
    if thread and not 2 <= len(thread) <= 6:
        add(SOFT, "thread", "%d posts, three to six" % len(thread))
    for i, header, body_lines in posts:
        body = "\n".join(body_lines).strip()
        if x_length(body) > X_POST_MAX:
            add(HARD, "length", "%d chars, X allows %d" % (x_length(body), X_POST_MAX), i)
        if MARKDOWN.search(body):
            add(HARD, "markdown", "X renders none of it", i)
        match = THREAD_HEADER.match(header)
        if match and int(match.group(1)) < int(match.group(2)) and URL.search(body):
            add(HARD, "early link", "links go in the last post and the standalone", i)
        if re.search(r"(?<!\w)#\w", body):
            add(SOFT, "hashtag", "drop it", i)
        attach = re.search(r"attach:\s*([^;)]+)", header)
        if attach:
            name = attach.group(1).strip()
            if not list(PUBLIC.rglob(name)):
                add(HARD, "attachment", "%s is not in public/" % name, i)
            if "alt:" not in header:
                add(HARD, "attachment", "give the image its alt text in the header", i)


def check_docs(text, docs, ref, add):
    links = [(i, m) for i, line in enumerate(lines_of(text), 1) for m in DOCS_URL.findall(line)]
    if not links:
        return
    if not docs.is_dir():
        add(SOFT, "docs links", "%s not found; pass --docs" % docs)
        return

    def read(relative):
        # From the docs' main branch when --docs-ref is given: a local checkout can sit on an old branch.
        if ref:
            out = subprocess.run(["git", "-C", str(docs), "show", "%s:%s" % (ref, relative)], capture_output=True)
            return out.stdout if out.returncode == 0 else None
        target = docs / relative
        return target.read_bytes() if target.is_file() else None

    for i, path in links:
        path = path.rstrip("./").split("#")[0]
        if path.startswith("images/"):
            image = read(path)
            if image is None:
                add(HARD, "missing image", path, i)
            elif png_size(image) == PLACEHOLDER_SIZE:
                add(HARD, "placeholder image", "%s is a 1560x960 placeholder card" % path, i)
        elif all(read(p) is None for p in ("%s.mdx" % (path or "index"), "%s/index.mdx" % path)):
            add(HARD, "missing docs page", path or "/", i)


def png_size(data):
    header = data[:24]
    if header[:8] != b"\x89PNG\r\n\x1a\n":
        return None
    return int.from_bytes(header[16:20], "big"), int.from_bytes(header[20:24], "big")


def main():
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument("draft", type=Path)
    kind = parser.add_mutually_exclusive_group(required=True)
    kind.add_argument("--blog", action="store_true")
    kind.add_argument("--newsletter", action="store_true")
    kind.add_argument("--x", action="store_true")
    parser.add_argument("--changelog", type=Path, help="the platform's CHANGELOG.md, to check counts and sections")
    parser.add_argument("--version", help="the version's changelog heading, e.g. 0.90.0")
    parser.add_argument("--docs", type=Path, default=DEFAULT_DOCS)
    parser.add_argument("--docs-ref", help="read docs pages from this git ref, e.g. origin/main, after a fetch")
    options = parser.parse_args()

    try:
        text = options.draft.read_text(encoding="utf-8")
    except OSError as error:
        print("lint-draft.py: %s" % error, file=sys.stderr)
        return 2

    findings = []

    def add(level, rule, detail, line=None):
        findings.append((level, rule, detail, line))

    kind = "blog" if options.blog else "x" if options.x else "newsletter"
    clean = strip_links(strip_code(blank_frontmatter(text)))
    check_prose(ASSET_SLOT.sub("", clean), kind, add)
    if kind == "blog":
        check_blog(text, options.draft, options, add)
    elif kind == "x":
        check_x(text, add)
    else:
        check_newsletter(text, add)
    check_docs(text, options.docs, options.docs_ref, add)

    hard = [f for f in findings if f[0] == HARD]
    soft = [f for f in findings if f[0] == SOFT]
    words = word_count(ASSET_SLOT.sub("", clean))
    print("%s: %d words, %d to fix, %d to look at\n" % (options.draft, words, len(hard), len(soft)))
    for label, group in (("Fix", hard), ("Look at", soft)):
        if group:
            print("%s:" % label)
            for _, rule, detail, line in sorted(group, key=lambda f: (f[3] or 0, f[1])):
                print("  %10s  %s: %s" % ("line %d" % line if line else "header", rule, detail))
            print()
    if not findings:
        print("Nothing mechanical to report. The factual pass is references/fact-checks.md.")
    return 1 if hard else 0


if __name__ == "__main__":
    sys.exit(main())
