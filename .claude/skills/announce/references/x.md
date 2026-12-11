# The X posts

A thread of three to six posts, one change per post, plus one standalone post. Written from the
finished post, with its figures.

**Voice: an indie developer telling other developers what shipped.** Casual and plain, the way a dev
types on X: "you can now", "handy when", contractions, short lines. First person is fine here, and so
is a question opener or a little humor. Humble, not promotional: no PR or AI phrasing, no thread hooks
("a thread", "here's why this matters"), no engagement bait, no "and much more", no hashtags, emoji
only when one really fits.

## Rules

1. **Order by reach**: the changes most readers touch first, niche ones in the round-up.
2. **The first post works alone**: the version and the biggest change in its first two lines, with
   its number when it has one, and the post's first figure attached.
3. **280 characters at most** per post; a link counts 23. A post that needs 279 is too dense.
4. **No markdown**: X renders none of it. Write shortcuts as `Cmd-Option-Return` in plain text.
5. **Links in the last post and the standalone only.**
6. **One attachment per post at most**, named in the post's header, and only a file that exists in
   the post's figures. X shows a single image uncropped between 2:1 and 3:4. Use the light file. A
   clip goes as MP4, under 15 s; say in the text what it shows.
7. **Alt text on every image**: the figure's `alt` from `assets.json`, pasted into X's image
   description.
8. **Numbers as in the post.**
9. **The standalone** is the version, three or four changes in plain nouns, then the post's link. It
   is the one that gets reposted, so it needs no context.

```markdown
## 1/4 (attach: blog-tablepro-0-90-1-light-1408.webp; alt: <alt>)

TablePro 0.90: <the headline change, in plain words>.

<The headline change with its number, two sentences.>

## 4/4

Also in 0.90: <three or four items, comma separated>

Full post: <post url>
Download: https://tablepro.app/download

## Standalone

TablePro 0.90: <three or four changes>. <post url>
```

For a beta: two or three posts, the prerelease link
(`https://github.com/TableProApp/TablePro/releases/tag/v<beta>`) and **Settings > General > Get beta
updates** in the last one.
