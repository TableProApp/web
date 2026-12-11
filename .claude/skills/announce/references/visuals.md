# Figures, charts and clips

A release post never ships without its figures. Every figure is captured or rendered for the post,
from the release build, on sample data. A figure that will not pass this file is a blocker: report it,
do not ship a placeholder, an old shot or a thin crop.

## 1. Plan the figures first

Before capturing anything, write one line per featured section: the change, the kind of figure, the
scene. The post needs:

| The change | The figure |
|---|---|
| The headline change, whatever it is | the first figure, inside the first 150 words |
| A new pane, sheet, window or control | a screenshot of it in use |
| A redesigned surface | a before and after pair, side by side, same data, from both release builds |
| A measurement with two or more before and after pairs | a bar chart, plus every number in the text |
| A measurement with one before and after pair | the numbers in the text; no chart |
| An interaction a still cannot show (dragging, an animation, typing that completes) | a muted clip of at most 15 s |
| Speed a reader can see (a list that fills, a page that appears) | a side-by-side clip of both builds |
| A shortcut, a setting, a behavior change, a fix | text only |

Three to five figures per 1,000 words, at least one per featured section that shows something on
screen or a measurement. The first figure can be the whole window of the new release with the
headline change in it, which also serves the X posts. No hero illustration, no title card, no stock
art, no generated imagery, no mascot.

## 2. Scenes and sample data

A scene is a JSON file for `scripts/capture.py`: the connections, their restored tabs, the window
size and the appearances. The same scene runs on every version you capture, so a before and after
pair shows the same data.

```json
{
  "window": [1216, 684],
  "appearances": ["light", "dark"],
  "tableLoads": 1,
  "settle": 6,
  "connections": [
    {"name": "Shop", "type": "PostgreSQL", "host": "127.0.0.1", "port": 5432, "database": "shop",
     "environment": "staging", "shown": true, "selected": 0,
     "tabs": [{"table": "orders", "database": "shop"}, {"table": "daily_revenue", "database": "analytics"}]},
    {"name": "Billing", "type": "PostgreSQL", "host": "127.0.0.1", "port": 5432, "database": "billing",
     "environment": "production", "tabs": [{"table": "invoices"}]},
    {"name": "Chinook", "type": "SQLite", "database": "/Users/Shared/TablePro Demo/Chinook.sqlite",
     "environment": "local", "tabs": [{"table": "Track"}]}
  ]
}
```

- `shown` names the connection the window opens on (`LastSession.json`), and `selected` the index
  of its tab. Only the shown connection restores its tabs at launch, so a connection whose tabs
  hold two databases lists both only when it is the shown one.
- `keys` (optional): `[{"key": 36, "modifiers": ["command"], "wait": 1}]`, pressed after the loads.

- **Data**: a demo schema you seed for the post on a local PostgreSQL (a shop's orders, users and
  products, addresses on `example.com`), the bundled Chinook SQLite file
  (`TablePro.app/Contents/Resources/Chinook.sqlite`, copied to `/Users/Shared/TablePro Demo/` so no
  home folder shows in a path), or tables you seed for the post. Never a real host, customer, email,
  key, user name or machine name.
- **Names**: connection names a reader would use (Shop, Billing, Analytics, Chinook). An
  `environment` (`production`, `staging`, `development`, `local`) shows the label under the name.
- Create scratch databases for a scene and drop them when the post merges.

## 3. Capture

```bash
python3 .claude/skills/announce/scripts/capture.py <scratchpad>/strip.json \
  --versions 0.89.0,0.90.0 --out <scratchpad>/shots
```

It downloads each notarized release build once, runs it in a `TABLEPRO_UI_TEST_SANDBOX` with
`TABLEPRO_SCREENSHOT_FRAME` (the window size in points) and `TABLEPRO_SCREENSHOT_APPEARANCE`
(`light`, `dark`), waits for the tables to load, presses the scene's `keys` and captures the window
with `screencapture -o -l`: 2x pixels, no shadow, rounded corners kept as alpha. The Mac's own
appearance and the real TablePro data are never touched. It raises the window right before each
shot, since a window that is not key draws gray traffic lights and a dimmed selection; look anyway
(§10) and capture again when one slipped through.

- **Release builds only.** Never a Debug build, a pull request's screenshot or a docs image: a
  Debug build shows developer state, a pull request shot can predate the last change to the view,
  and the docs track `main`, which can already show the next version's UI.
- **Account features** (Sync, Team Library, a company server) need a signed-in paid account that the
  sandbox does not have. Ask the maintainer for the capture, or use a docs image only after
  checking it against the release tag (`references/fact-checks.md` §4).
- **iPhone and iPad**: the App Store build in the Simulator, `xcrun simctl io <device> screenshot`,
  native size, no device frame, light and dark from `xcrun simctl ui <device> appearance`.
- **Linux**: the released Flatpak in a GNOME session, the window only.

## 4. Frame

Look at every capture at the size the post shows it: 704 CSS pixels wide on a desktop, 343 on a
phone.

- **A whole window** when the change is about layout or where something lives. 1216 x 684 points is
  the default; a smaller window (960 x 600) keeps the text larger when the change is small.
- **A crop** when the change is one control or one pane. Crop at native 2x pixels to at most 704
  points wide, so the app's text shows at its real size. Keep enough around the control to say where
  it lives: the window's edge, the sidebar, the toolbar.
- **Never a sliver.** Every figure's aspect is between 2:1 and 3:4, and its master is at least 1,200
  pixels wide. A strip of a pane header is unreadable and was sent back (web#205).
- One annotation at most, and only when the crop cannot point by itself: an outline in the accent
  color around the control. No arrows, no blur, no dimming, no drawn UI, no filters.
- Crop out what dates or identifies a shot: a version label, a home folder path, a license or
  account name, a notification.

## 5. Before and after

A redesigned surface is one figure: the two captures side by side, left the old release, right the
new, cropped to the same region of the same scene. Two whole windows side by side shrink the text
past reading, so crop each side to the part that changed (about 310 points wide) and join them with
a transparent 32-pixel gutter, which shows the page behind it:

```bash
magick before.png -crop 620x720+0+0 +repage before-crop.png
magick after.png  -crop 620x720+0+0 +repage after-crop.png
magick before-crop.png after-crop.png +append -background none -splice 32x0+620+0 +repage pair.png
```

The last `+repage` matters: without it the file keeps the half-width page geometry of the splice.

Do this for the light and the dark capture. The caption names the sides:
"Left, 0.89: every database is a tile. Right, 0.90: one row per connection, its databases under it."
No labels drawn into the image.

## 6. Charts

```bash
python3 .claude/skills/announce/scripts/chart.py <scratchpad>/memory.json --out <scratchpad>/charts
```

The spec names the unit and the rows, each with a before and an after value:

```json
{"name": "memory", "unit": "MB", "before": "0.89.0", "after": "0.90.0",
 "rows": [{"label": "TablePro holding a 1,000,000-row result", "before": 759, "after": 496},
          {"label": "The result alone", "before": 669, "after": 407}]}
```

It renders horizontal bars from zero on one scale in the site's Inter, the old version in gray and
the new in the accent color, each bar labeled with its value and unit, on the page's own background,
1408 pixels wide and at most 2:1 (a short chart is centered in a 1408 x 704 frame), light and dark.
No gridlines, no axis: a key of two colored squares names the versions above the bars. It needs
chrome-headless-shell (`PUPPETEER_EXECUTABLE_PATH`) and the Inter TTFs from
`scripts/assets/prepare_fonts.py` (`--fonts`). A chart never replaces the numbers in the text; the
text gives every value the chart shows. Pass it to `figure.py` with `--type detail`.

## 7. Clips

For an interaction or visible speed. Muted, looped, at most 15 s, one interaction per clip, no
cursor highlight, no zoom effect, no title card.

```bash
# record the sandboxed window's rectangle (from capture.py's log, in points)
screencapture -v -V 15 -R <x>,<y>,<w>,<h> clip.mov
ffmpeg -i clip.mov -an -vf scale=1408:-2 -c:v libvpx-vp9 -crf 34 -b:v 0 -row-mt 1 {base}-light.webm
ffmpeg -i clip.mov -an -vf scale=1408:-2 -c:v libx264 -crf 23 -preset slow -pix_fmt yuv420p -movflags +faststart {base}-light.mp4
ffmpeg -i clip.mov -frames:v 1 -vf scale=1408:-2 {base}-light-poster.png
magick {base}-light-poster.png -quality 80 {base}-light-1408.webp
```

Each clip at most 8 MB, the poster at most 200 KB, one appearance (a clip is `theme: single`). A
side-by-side speed clip runs both builds at once, left old and right new, started by one keystroke
sent to both. The page plays a clip while half of it is on screen, never under reduced motion, and
shows the native controls. The text says what the clip shows, since a screen reader cannot watch it.

## 8. Alt text and captions

- **Alt**: what is on screen, the important part first, one sentence of at most 250 characters. No
  "screenshot of", "image of". Name what the text needs: the connections, the values, the state.
- **Caption**: what the figure proves, one sentence that stands alone, never a repeat of the alt.
  For a before and after, the caption names the sides.
- **Chart alt**: "Bar chart: memory TablePro uses holding one 1,000,000-row result, 759 MB on 0.89.0
  and 496 MB on 0.90.0." Every value the chart shows is also in the post's text.
- **description** (the `assets.json` field shown on the placeholder outside production): what the
  figure must show, one line.

## 9. Into the site

```bash
python3 .claude/skills/announce/scripts/figure.py --slug tablepro-0-90 --n 1 \
  --light <scratchpad>/pair-light.png --dark <scratchpad>/pair-dark.png \
  --type screenshot --alt "…" --caption "…" --description "…"
php artisan assets:generate
php artisan test --compact --filter='AssetManifestTest|BlogTest|OgCardsTest'
```

`figure.py` scales each master to 1408 and 704 pixels wide (a master narrower than 1408 keeps its
own width as the top size), writes
`public/images/blog/blog-<slug>-<n>-{light,dark}-{704,<top>}.{avif,webp}` under 200 KB each (it
lowers the quality until they fit, and stops when it cannot), and adds or replaces the
`blog-<slug>-<n>` entry in `resources/data/assets.json`: kind `figure`, the aspect from the master,
`theme: both` when there is a dark master, `status: supplied`, kept in slot order next to the post's
other figures. Run it from the checkout the post's branch is in. Then the post gets
`<asset-slot id="blog-<slug>-<n>"></asset-slot>` on its own line, with blank lines around it.

A clip's entry is kind `video` with `formats: ["webp", "webm", "mp4"]` and widths `[1408]`; write it
by hand from `blog-tablepro-0-88-performance-3`.

**OG card**: `php artisan og:generate --type=blog --slug=<slug>` writes `public/og/blog/<slug>.png`.
It needs Chromium: `PUPPETEER_EXECUTABLE_PATH` pointing at a chrome-headless-shell (install one with
`npx -y @puppeteer/browsers install chrome-headless-shell@stable --path <durable dir>`). Look at the
card: the title wraps at about 30 characters a line.

## 10. Look before you commit

Open every figure at 704 and at 343 pixels wide, in light and in dark, and answer each:

- Does it show the change the caption names, on the release build of this version?
- Can a reader make out the text that matters at 704 wide?
- Is any name, path, email, host, key, version label or notification in it?
- Does the dark file show the same frame as the light one?
- Is the aspect between 2:1 and 3:4?
- Are the traffic lights in color, and the selection in the accent color? Gray means the window was
  not key when it was captured.
- Does the scene show what the text says, such as a connection listing two databases?
