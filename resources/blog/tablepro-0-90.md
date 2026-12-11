---
slug: tablepro-0-90
title: "TablePro 0.90: Less Memory for Large Results and a Grouped Connections Strip"
seoTitle: "TablePro 0.90: Less Memory and a Grouped Connections Strip"
description: A 1,000,000-row result takes 496 MB instead of 759 MB, and the connections strip lists each connection once, its databases under it.
date: 2026-12-11
release: "TablePro 0.90"
author: TablePro Team
tags: [release, connections, postgresql]
---

TablePro 0.90 holds a 1,000,000-row query result in 496 MB instead of 759 MB. The connections strip lists each connection once, with its open databases under it, and connection windows no longer join macOS window tabs. 30 changes, 9 of them fixes.

<asset-slot id="blog-tablepro-0-90-1"></asset-slot>

## Large results in less memory {#memory}

Run a query that returns 1,000,000 rows of 20 columns, and TablePro 0.90 holds it in 496 MB, where 0.89.0 took 759 MB. The result itself takes 407 MB instead of 669 MB. Results now live as typed columns in TablePro's shared core, instead of one value object per cell in the Mac app.

<asset-slot id="blog-tablepro-0-90-2"></asset-slot>

A query tab stops at 10,000 rows by default, so the difference is largest past that limit: with **Execute Query Without Limit** (`Command-Option-Return`) or a higher **Settings > Data > Query result limit**. Opening a PostgreSQL, MySQL, SQLite, SQL Server or DuckDB table writes its rows straight into those columns, with no object per cell on the way.

Results you are not looking at now have a budget of their own: background tabs, a run's other results and pinned results, across every window. When you switch tabs and they pass it, the results you looked at least recently move to a file in TablePro's caches folder. Going back to one reads its rows from that file, without running the query again.

The budget follows the Mac's memory: 128 MB under 8 GB, 256 MB from 8 GB, 512 MB from 16 GB and 1 GB from 32 GB. Staged edits never move to disk, and neither does a result that is still loading or holds a value with no typed column, such as an array. There is no setting for the budget.

## The connections strip {#connections-strip}

The strip on the leading edge of the window lists each connection once, with its tile, name and environment. A connection with two or more databases open lists them under it, and one with a single database names it on a second line. In 0.89 every open database was a tile of its own. Clicking a connection's row opens the database you last used on it.

<asset-slot id="blog-tablepro-0-90-3"></asset-slot>

Narrow the strip below 160 points, at the medium sidebar icon size, and it shows tiles only, one per database, with a connection's tiles closer together than the next connection's. The **+** button under the strip offers **Open Connection…**, **New Connection…** and **Welcome to TablePro**. **View > Focus > Focus Connections** (`Control-Option-Command-0`) moves the keyboard to the strip.

Dragging a connection's row moves it with all its databases, and dragging a row out of the window opens it in a window of its own. The strip shows once a second connection or database is open, and **View > Hide Connections** (`Command-Option-0`) hides it. [Connections strip](https://docs.tablepro.app/features/workspace-rail) in the docs covers the rest.

## Connection windows no longer join window tabs {#window-tabs}

In 0.89, a connection window could join another as a macOS window tab, through **Window > Merge All Windows** or the macOS setting that prefers tabs. In 0.90 every connection window stays a window of its own. The connections strip switches connections, and the tab strip above the editor switches tabs. There is no setting for the old behavior. Data file windows still join window tabs.

## Also new

- **Table tabs** open and switch without rebuilding the table view, and a change in one tab no longer refreshes every other tab in the window.
- **Copying rows**: a large selection no longer blocks the window while it copies, and no longer stops at 50,000 rows.
- The **Raw SQL** filter field closes brackets and quotes as you type, and `Tab` accepts the first completion when none is highlighted.
- **Find** in the SQL editor searches in the background while you type, and highlights only the matches on screen.
- The PostgreSQL **Server Dashboard** refreshes in two statements instead of seven, and keeps a pending **Commit** or **Rollback** confirmation valid.

## Fixes

- Undo and redo did nothing in the Filters bar text fields.
- The first Run on a restored query tab with saved parameter values reopened the parameter panel instead of running.
- Create Team Keys failed with "This Mac can't do that right now" for a team made on the web a moment before.
- TablePro Sync said it could not be reached while the server only asked this Mac to wait.
- A Mac waiting for its approval ran into TablePro Sync's request limit, which held its sync for a minute.
- Moving to or from iCloud gave the wrong reason when iCloud asked this Mac to wait, was not ready or had no space left.
- Pasting a connection URL skipped a password field that sync had cleared, so the password had to be typed again.
- Undo of a pasted connection URL brought back a password that no longer applied after sync moved the connection.
- A password you cleared on a connection another device had moved came back once you pointed the connection back.

## Security

- An AWS SSM target or a Secrets Manager secret ID starting with `file://` made the AWS CLI read that file and send its contents to AWS. One starting with `http://` made AWS CLI version 1 fetch that address and send what it got. TablePro 0.90 refuses a target or secret ID starting with `file://`, `fileb://`, `http://` or `https://` before it runs the AWS CLI.
- Approval prompts for a synced or team connection showed a password or token typed into its URL or host. The Team Library conflict sheet did the same for a URL, host or driver field. Both now name a server by its scheme, host, port and path only.

## How it was measured {#how-it-was-measured}

- A Mac mini with an M4 Pro and 24 GB of memory, on macOS 27.0.1.
- The notarized arm64 builds of 0.89.0 and 0.90.0, in fresh sandboxes with default settings.
- PostgreSQL 17 on the same Mac, with a `trips_1m` table of 1,000,000 rows and 20 columns (numeric, double precision, integer, text and timestamp), filled with `generate_series`.
- One query tab ran `SELECT * FROM trips_1m;` with **Execute Query Without Limit**.
- The number is the app's physical footprint, the Memory column in Activity Monitor, once it stopped changing. "The result alone" subtracts the footprint before the run. Each value is the median of 3 runs, which were within 2% of each other.
- Other work was running on the Mac. That moves timings more than memory, so this post quotes no timings.

## Getting it

TablePro updates itself, or choose **TablePro > Check for Updates…**, or download it from [tablepro.app](https://tablepro.app/download). A driver installed from the plugin registry, such as DuckDB, fetches its 0.90 build at the first launch and switches to it the next time TablePro starts.
