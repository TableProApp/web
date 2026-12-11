# The newsletter

150 to 250 words, one phone screen. It tells a subscriber the version exists, names the headline
changes one line each, carries anything that would hurt a reader who does not click, and links the
post. Write it from the finished post.

```markdown
**Subject:** TablePro <major.minor>: <two or three plain items>

**Preview text:** <what the subject left out, 40 to 90 characters>

---

# TablePro <major.minor>

<One sentence naming what the release is about, in different words from the subject. It has to work
as the whole summary: Apple Mail can show it in place of the preview.>

<img src="https://tablepro.app/images/blog/<slot>-light-1408.webp" width="570" alt="<the slot's alt>">

- **<Change>**: <one line, what it does for you, with its number.>
- **<Change>**: <one line.>
- **<Change>**: <one line.>

<img src="https://tablepro.app/images/blog/<slot>-light-<top width>.webp" width="570" alt="<the slot's alt>">

<One line on the rest: the change and fix count, or the one breaking change.>

[Read the full post](<post url>)

Update from **TablePro > Check for Updates…**, or [download it](https://tablepro.app/download).
```

## Rules

Each is a yes or no against the draft.

1. **Subject**: `TablePro <major.minor>: ` plus two or three plain items, lowercase after the colon,
   comma separated, no adjectives. The first item ends inside 40 characters, where Gmail on iOS
   cuts. Every item in the subject is a bullet.
2. **Preview text**: 40 to 90 characters adding what the subject did not say. Nothing load-bearing
   lives only there.
3. **Opener**: names what the release is about in different words from the subject.
4. **Bullets are the body**: three to five, in the post's order, one line each. No headings or
   tables. A bullet that needs a second sentence belongs in the post.
5. **In the mail itself**, because the readers who do not click are the ones it hurts: a changed or
   removed behavior, a security fix that needs action, a one-time migration and what it does not
   touch.
6. **Numbers as in the post**: the same values, the same versions, nothing rounded differently.
7. No first person, no em dashes, no semicolons, no exclamation marks, no emoji.
8. Nothing tells the reader what is worth their time or how they will feel.
9. No sentence over 35 words, outside an enumeration after a colon.
10. Second person, present tense, active. Backticks on shortcuts and SQL, bold for menu paths and a
    bullet's lead noun.
11. One link to the post, one to download.
12. **One or two figures from the post**, never one made for the mail: the figure of the headline
    change after the opener, and a second, for the next bullet that shows on screen, after the
    bullets. Pick figures that read at 570 pixels: a chart, a before and after, a pane. A whole
    window shrinks to unreadable text; leave it to the post.
13. **How an image is written**: the raw `<img>` above, never markdown `![]()`. `width="570"` is
    the mail column, and the only width classic Outlook obeys. `src` is the slot's light WebP on
    `https://tablepro.app/images/blog/`, live before the send: mail has no dark variant to swap
    to, and the backend turns markdown into HTML with `Str::markdown`, which keeps the tag. `alt`
    is the slot's alt in `assets.json`, word for word: many clients block images until the reader
    allows them, and the alt is what they read instead. Classic Outlook for Windows shows no WebP,
    only the alt; a Mac app's readers are not there.
