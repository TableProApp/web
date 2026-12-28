---
slug: tablepro-0-93
title: "TablePro 0.93: Terminal Tabs and Row-by-Row Review"
description: Open psql or an SSH shell in a tab, check each changed row with its own SQL before you save, and copy objects or rows from one sheet.
date: 2026-12-28
release: "TablePro 0.93"
author: TablePro Team
tags: [release, postgresql, ssh, sql-editor]
---

TablePro 0.93 opens `psql` or a shell in a tab, lists every row a save will write, and copies tables or rows from one sheet. Restoring a dump leaves other databases and schemas alone. 447 changes, 352 of them fixes.

## Terminal tabs and SSH shells {#terminal}

A connection opens in its own command-line client, in a tab next to your tables, already signed in. Choose **Database > Open in psql**, or whichever client your database has.

<asset-slot id="blog-tablepro-0-93-1"></asset-slot>

Terminal is off until you turn it on in **Settings > Plugins**, under **Modules**. The clients aren't included: TablePro uses the ones installed on your Mac and names the one that's missing.

- PostgreSQL, MySQL, MariaDB, SQLite, Redis, MongoDB, ClickHouse, SQL Server and Oracle each open in their own client.
- A connection through an SSH tunnel opens in its client through the same tunnel, except ClickHouse and a MongoDB replica set.
- **Query > Run File in psql** runs the whole query tab in the client, for scripts with `\copy` or `\i`.
- **File > New Terminal Tab** (`Control-Command-T`) opens a shell on your Mac.

**Database > Open SSH Shell** opens a shell on the server your connection tunnels through, with no second sign-in while you're connected. When the database is down, the window that says why it didn't connect has **Open SSH Shell** too. Restart the database there, then click **Try Again**.

Safe Mode asks once, when the client opens, and doesn't check what you type after that. A Read-Only connection can't open a client. Terminal tabs don't come back after you quit. [Terminal](https://docs.tablepro.app/mac/terminal) in the docs.

## Review each row before saving {#review}

**Data > Review Changes** (`Shift-Command-P`) lists each row you added, edited or deleted, in the order a save writes them. Select an edited row to see the old and new value of each cell, with that row's SQL below.

<asset-slot id="blog-tablepro-0-93-2"></asset-slot>

**All Changes** at the top shows the whole script. **Save Changes** runs it from the same sheet. When TablePro can't write the SQL for a change, the sheet gives the reason instead of a list.

BigQuery, Spanner, Teradata, Weaviate and Kafka don't report which statement writes which row, so each row there shows the SQL for all of them. [Editing data](https://docs.tablepro.app/mac/edit#check-your-changes-before-you-save) in the docs.

## One sheet for Copy To {#copy-to}

**Copy To…** in a table's right-click menu now covers objects and rows, where 0.92 had two sheets. Its table list has search and Select All.

<asset-slot id="blog-tablepro-0-93-3"></asset-slot>

**Choose Target…** lists every saved connection and opens the one you pick. A read-only connection is dimmed, with the reason. **Rows only, into existing tables** copies between any two connections, such as MongoDB to MySQL, and writes as soon as you click **Copy**. The other choices show a plan first. [Copy to another database](https://docs.tablepro.app/mac/copy) in the docs.

## Restores stay in their target {#restore}

Restoring a dump could change objects outside the database or schema you chose. Four of those cases are fixed:

- An SQL dump dropped or filled a table of the same name in another schema.
- A MySQL dump restored into a copy dropped triggers and routines in the source database.
- A PostgreSQL dump dropped columns of other tables that used the same enum type.
- A Snowflake, Trino or BigQuery dump created tables in the source database.

If you restored a MySQL dump next to its source in an earlier version, check the source's triggers and routines.

## Renamed and moved commands {#commands}

- Preview SQL is now **Review Changes**, in the **Data** menu. It's no longer a toolbar button, and its shortcut is the same.
- Clear Results is now **Close All Results**, and Close Result Tab is **Close Result**.
- Preview FK Reference is now **Preview Referenced Row**, in the **Navigate** menu.
- Right-click menus leave out commands that can't run. The menu bar still lists them, dimmed.
- **Click a table to** in **Settings > General** replaces Enable preview tabs. If you had turned preview tabs off, choose **Open in New Tab** again.
- Always Allow is gone from an outside MCP server's request. Those requests always ask.

## Also new

- **Data > Column** has the column header's commands, such as **Fill Column** and **Filter by Value**.
- **Navigate > Go to Referenced Row** opens the row a foreign key points to.
- **Close Connection** (`Control-Command-W`) and **Disconnect** (`Option-Command-.`) have default shortcuts.
- A MySQL or MariaDB `SET` column opens a checkbox list.
- Dameng connections can use TLS, and Users & Roles manages Dameng users.
- French, Korean, Turkish, Vietnamese and Chinese cover more of the app.

## Fixes

- In a MongoDB query tab, `updateOne` without an operator such as `$set` erased the rest of the document.
- In a MongoDB query tab, `dropIndexes` dropped every index even when you named the ones to drop.
- Copying more than 50,000 rows as CSV, JSON, Markdown or SQL left out the rest without saying so.
- Exporting a Kafka topic only saved its newest 100 messages.
- The Users & Roles review showed new passwords in plain text.
- Sorting a result by its header broke a query ending in `LIMIT` or a comment.
- Restore Dump on PostgreSQL failed when the dump named a tablespace the server doesn't have.

And 341 other fixes, in the changelog.

## Security

- The Dameng login sent the password readable on the network.
- An MCP subscription kept sending after its token expired.
- A database link could open another saved connection and send the link's password to that server.

## Getting it

TablePro updates itself, or choose **TablePro > Check for Updates…**, or download it from [tablepro.app](/download). Plugin drivers update with the app.
