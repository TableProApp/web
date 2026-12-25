# Social cards

**Current state.** The home page's card is bespoke artwork: `og-site` below, which the legal and integration pages
share. Every other `og:image` is a card that `php artisan og:generate` renders from `resources/views/og/card.blade.php`:
dark ground, the site's rails and join, the logo and section top left, one title sitting on the join. Database cards
add the engine's logo. No URL, date, price, lead or screenshot. Those cards are committed under `public/og/`; they are
generated, not drawn, so they are not part of your work.

- Page cards: `/og/{feature,database,compare}/{slug}.png`, with `index` for a hub; `/og/page/{name}.png` for the
  one-off pages (download, iOS, teams, FAQ, about, security, sponsors, blog index); `/og/pricing/pricing.png`;
  `/og/campaign/black-friday.png`; `/og/blog/{slug}.png`. Other languages sit under `/og/{locale}/`.
- A release post's title splits at its first colon: the version is the title, the rest the line under it.
- `App\Support\Seo\OgImages` picks, in order: the page's own card, the bespoke `og-site` card, the generated generic
  card for the page's language, and otherwise no `og:image` at all. The URL carries `?v=` and a hash of the file, so
  a regenerated card replaces the one a client cached.
- The cards are rendered with `php artisan og:generate --type=all --locale=all` (Chromium is required: set
  `PUPPETEER_EXECUTABLE_PATH`; for ja, ko and zh set `OG_CJK_FONTS` to a directory filled by
  `python3 scripts/assets/prepare_fonts.py <dir>`), or by the `og cards` workflow (`.github/workflows/og.yml`), which
  opens a pull request with them.

The one bespoke card is `og-site` below. To redesign it, replace its two files with new ones of the same name and
size, and update its `alt` in `resources/data/assets.json` if the words change.

Các trang có ảnh OG riêng dùng ảnh do `og:generate` tạo từ template, nên bạn không cần vẽ các ảnh đó; trước khi ra
mắt chỉ cần chạy lại lệnh để mọi ảnh trong `public/og/` dùng template mới. Các trang còn lại dùng ảnh `og-site` (có
từ 2026-10-03). Phần dưới mô tả ảnh OG mặc định 1200 × 630 này, để bạn thiết kế lại sau nếu muốn.

## og-site

### Purpose
A designed default social card, one per language, that replaces the generated generic card on every page without a
card of its own.

### Scene
- The logo with its wordmark, the homepage H1 in the card's language (`og.title` in
  `resources/data/content/{locale}/home.json`), and the hero's five devices in their dark captures.
- Redraw every language when the H1 or a dark hero capture changes, and update the `alt`.
- Leave out version numbers, engine or feature counts, prices, and speed or size claims.
- Palette and type: white on the site's dark ground, Inter for the text. The Vietnamese card must render every diacritic in
  Inter, not in a fallback font.

### Framing
- Exactly 1200 × 630 px, opaque PNG in sRGB, at most 300 KB.
- Safe area: the logo and all text at least 64 px from every edge. X crops the card to 2:1, and small link previews
  scale it to about 500 px wide, so the sentence must stay legible at that width: about 52 px type or larger, at most
  three lines in either language (the Vietnamese sentence is longer; check it).
- Some messengers show only a centred square; keep the logo inside the central 630 × 630.
- No arrows, no fine print, no URL other than an optional `tablepro.app`.

### Light and dark
One dark image. Link previews have no theme and sit on the host app's own background, so do not rely on transparency.

### Locale
One file per language with the same layout: `public/og.png` for English, `public/og/bespoke/og-site-{locale}.png` for
the rest. Only the title changes.

### Open evidence
None. The page head already reads this entry: `App\Support\Seo\OgImages` asks
`AssetManifest::ogCard('og-site', $locale)` before it falls back to the generated card. Setting the entry to `supplied`
(with its `src`) and adding `public/og/bespoke/og-site-{en,vi}.png` switches every page without a card of its own to
the bespoke card. Each locale switches only once its own file exists, so a missing Vietnamese file leaves
`/og/vi/default.png` in use.

### Manifest changes
None.

### Tóm tắt cho chủ sở hữu
Ảnh chia sẻ mặc định 1200 × 630 cho các trang không có ảnh riêng, mỗi ngôn ngữ một ảnh. Nội dung gồm logo, câu H1 của
trang chủ và năm thiết bị của hero ở nền tối. Khi H1 hoặc ảnh hero tối thay đổi thì vẽ lại cả 12 ảnh.
