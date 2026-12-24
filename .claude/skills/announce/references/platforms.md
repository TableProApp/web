# Platforms

Platforms are always listed Mac, Windows, Linux, then iPhone and iPad.

## Mac

- **Version and tag**: `vX.Y.Z`, betas `vX.Y.0-beta.N`. The post names `<major>.<minor>`
  ("TablePro 0.90"); a patch release (0.90.1) gets no post of its own unless it is `[CRITICAL]`.
- **Changelog**: `../TablePro/apple/CHANGELOG.md`, the `## [X.Y.Z]` section, its lead lines first.
  The file also holds iPhone and iPad entries ("On iPhone and iPad, …", "On iOS, …"): a Mac post
  leaves those out of its prose but keeps them in the count, since the section is the release.
- **Is it live**: `php artisan release:check`, rows GitHub `releases/latest` and Sparkle appcast
  `version`. Homebrew lags by hours and is not a blocker.
- **Docs changelog**: `https://docs.tablepro.app/changelog` carries `v<version>` after the docs
  deploy; the post links it only after that.
- **Release builds**: `TablePro-<version>-arm64.tar.xz` on the GitHub release, notarized.
  `scripts/appsandbox.py` downloads and caches them.
- **Plugins**: registry plugins ship as assets of the same release; `plugins/v3.json` lists their
  versions.
- **Update path**: "TablePro updates itself, or choose **TablePro > Check for Updates…**, or
  download it from [tablepro.app](https://tablepro.app/download)." A driver installed from the
  plugin registry fetches its new build at the first launch after the update and switches to it at
  the next start; say so when the release changes a driver.
- **Betas**: X posts only, linking `https://github.com/TableProApp/TablePro/releases/tag/v<beta>`,
  with **Settings > General > Get beta updates**. No fix count: about a third of a beta's fixes are
  iPhone and iPad. Beta tags sit on `release/X.Y`, so `git merge-base --is-ancestor` fails for a
  feature that is in the build; prove inclusion by content instead (`references/fact-checks.md` §3).

## iPhone and iPad

- **Version and tag**: App Store versions `X.Y.Z`, tags `ios-vX.Y.Z`. The post's `release` is
  "TablePro for iPhone and iPad X.Y", its slug `tablepro-for-iphone-X-Y`.
- **Changelog**: no file of its own. The changes are the `apple/CHANGELOG.md` entries that name
  iPhone, iPad or iOS, plus the commits under `apple/TableProMobile/` between the two tags:
  `git -C ../TablePro log --oneline ios-v<previous>..ios-v<version> -- apple/TableProMobile`.
- **Is it live**: `release:check`, App Store (us) `version`. Apple releases by region over hours.
- **Release build**: the App Store build, never a development build. Capture in the Simulator
  (`references/visuals.md` §3) only after checking the Simulator build is the tag.
- **What the phone lacks**: read the app before writing a Mac sentence on the phone. The phone has
  no license gating, no plugins (every driver is built in), and fewer tools. A sentence copied from a
  Mac post is wrong more often than not.
- **Update path**: "Update from the App Store." Free, no in-app purchases.

## Linux

- **Version and tag**: `linux-vX.Y.Z`, betas `linux-vX.Y.Z-beta.N` (packages spell a beta
  `X.Y.Z~beta.N`). The post's `release` is "TablePro for Linux X.Y", its slug
  `tablepro-for-linux-X-Y`.
- **Changelog**: `../TablePro/linux/CHANGELOG.md`. A beta has no section; its notes are the GitHub
  prerelease body, built from `linux/changelog.d/` at the tag.
- **Is it live**: `release:check`, the Launchpad PPA, COPR and Flatpak rows.
- **Release build**: the published Flatpak (`app.tablepro.TablePro`) or the PPA package, never a
  local build.
- **Update path**: "Update through your package manager (`apt`, `dnf`) or `flatpak update`."
  The download page has the install commands; link it instead of repeating them.
- **First public beta of a new platform**: one `kind: news` post (the Linux beta had one). Later
  betas: X only.

## Windows

- **Version and tag**: a Microsoft Store build is `X.Y.Z`. The Store is the only channel, so there is
  no `windows-v` tag or GitHub release to link; the post links the Store listing in
  `platforms.json`. The post's `release` is "TablePro for Windows X.Y", its slug
  `tablepro-for-windows-X-Y`.
- **Changelog**: `../TablePro/windows/CHANGELOG.md`; until a release assembles a section, the
  fragments in `windows/changelog.d/` at the commit the Store build came from.
- **Is it live**: `release:check`, the Microsoft Store rows. Certification takes about three
  business days, so update `windows.release` in `platforms.json` once the new version is live, never
  when it is submitted.
- **Release build**: the Store install, never a Debug build.
- **Requirements**: Windows 10 version 1809 or later, x64 and Arm64. The app is in English only.
- **What Windows lacks**: read its engines and features in `../tablepro-docs/windows/` before
  writing a Mac sentence on it. It has no Oracle and no CockroachDB, and SAP HANA is browse only.
- **Update path**: "The Microsoft Store updates it, or update it on TablePro's page in
  the Store."
