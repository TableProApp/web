---
slug: tablepro-for-windows-0-1
title: "TablePro for Windows 0.1: Microsoft Store and 13 Engines"
description: The first TablePro for Windows is in the Microsoft Store. Browse and edit tables, run SQL and draw ER diagrams on 13 database engines.
date: 2026-12-25
release: "TablePro for Windows 0.1"
author: TablePro Team
tags: [release, sql-editor, connections, mcp]
---

TablePro for Windows 0.1 is the first release of the WinUI 3 app, and it installs from the [Microsoft Store](https://apps.microsoft.com/detail/9NP29CB9L13X). It opens 13 database engines, edits rows in place and runs SQL. It runs on Windows 10 version 1809 or later, on Intel, AMD and Arm PCs.

<asset-slot id="blog-tablepro-for-windows-0-1-1"></asset-slot>

## Tables and edits on 13 engines {#tables}

Connect to PostgreSQL, MySQL, MariaDB, SQL Server, SQLite, DuckDB, ClickHouse, MongoDB, Redis, Valkey, Cassandra, ScyllaDB and SAP HANA. The tabs of all your open connections share the title bar, and any tab can move to its own window.

Click a table to see its rows. Sort by a column header, filter with `Ctrl+Shift+F`, and open **Details** to read one row from top to bottom.

Press `F2` to edit a cell. Changed cells turn yellow, new rows green and deleted rows red, and none of it reaches the database until `Ctrl+S`. Before that, **Query > Preview SQL** (`Ctrl+Shift+P`) lists the statements a save will run.

If the server refuses one row, nothing is saved and your edits stay in the grid. MongoDB, ClickHouse and Cassandra differ: the rows before the refused one are already saved, and TablePro says so. SAP HANA tables are for browsing, and Redis keys change with commands in a query tab.

Truncate and drop wait for **Save** too, so you can take them back. The docs cover [browsing](https://docs.tablepro.app/windows/browse) and [editing](https://docs.tablepro.app/windows/edit).

## SQL editor and query plans {#sql}

The editor completes table and column names, formats, and gives each `SELECT` in a script its own result. `Ctrl+Enter` runs everything, and `Ctrl+Shift+Enter` runs only the statement you are in. Vim mode is a switch in **Settings > Editor**.

<asset-slot id="blog-tablepro-for-windows-0-1-2"></asset-slot>

**Query > Explain plan** shows the plan as a tree on PostgreSQL, MySQL, SQL Server and SQLite. A result stops at 10,000 rows, a limit you can raise in **Settings > Data**. See [Run a query](https://docs.tablepro.app/windows/query).

## Safe Mode on each connection {#safe-mode}

**Confirm writes** shows the SQL and waits for your answer before anything changes. **Read only** refuses every change. With Safe Mode off, TablePro still asks before `DROP`, `TRUNCATE`, and an `UPDATE` or `DELETE` without a `WHERE`. The setting is in the form of each connection: see [Safe Mode](https://docs.tablepro.app/windows/safe-mode).

<asset-slot id="blog-tablepro-for-windows-0-1-3"></asset-slot>

## ER diagrams {#er-diagram}

**Database > ER diagram** draws a schema's tables and the foreign keys between them. Drag the tables to rearrange them, then export the picture as PNG or SVG.

<asset-slot id="blog-tablepro-for-windows-0-1-4"></asset-slot>

## Also new {#also-new}

- **File > Import from another app...** brings connections from TablePlus, DBeaver, DataGrip, Beekeeper Studio, Navicat and DBX. TablePlus passwords do not come along.
- SSH tunnels sign in with a key, a password or the SSH agent, Pageant included, and go through jump hosts.
- The Structure view adds columns, indexes and foreign keys, and shows the SQL before it runs.
- Results export to CSV, Excel, JSON, JSON Lines, Markdown, HTML, XML and SQL. **Database > Export database...** writes a whole database to one `.sql` file, on PostgreSQL, MySQL, SQL Server, SQLite, DuckDB and ClickHouse.
- Terminal tabs open `psql`, `mysql`, `sqlite3` and other clients signed in to your connection. Turn them on in **Settings > General**.
- An assistant on Anthropic, OpenAI, Ollama or a compatible server writes, explains and fixes SQL.
- The MCP server lets AI clients on your PC use your saved connections, each at its own **External clients** level.
- The command palette (`Ctrl+Shift+O`) finds tables, connections, saved queries, commands and settings.
- TablePro Sync works between Windows and the Mac, with a Pro or Team plan.

## Fixes {#fixes}

The Store now has 0.1.1. Compared with 0.1.0, it fixes these and others:

- Dragging a tab into another window could close the app.
- Copying while another app held the clipboard could close TablePro, or fail without a message.
- Coming back to a query tab left its result blank until the query ran again.
- In a MongoDB query tab, `updateOne` and `replaceOne` ignored `sort` and could change the wrong document.
- SQL Server `varchar` columns in code page 437 or 850 collations failed to read and dropped the connection.
- Pressing `Enter` in **New database** canceled the dialog and lost the name.
- Closing the connection form dropped everything typed without asking.

## Limits in 0.1 {#limits}

- MongoDB Atlas, replica sets and `mongodb+srv://` addresses do not connect.
- There are no plugins on Windows, so engines such as Oracle and Snowflake need the Mac app.
- TablePro does not read `.ssh/config`: enter the real address of the SSH server.
- The app is in English only.

## Getting it {#getting-it}

Install TablePro from the [Microsoft Store](https://apps.microsoft.com/detail/9NP29CB9L13X), which also keeps it up to date. It works without an account. Version 0.1.1 sends no usage data. Later versions share it by default, never with your queries, rows or passwords, and you can turn it off in **Settings > General > Privacy**. **Help > Open the sample database** gives you a music store to try it on, and the [Quickstart](https://docs.tablepro.app/windows/quickstart) takes it from there.

If something goes wrong, **Help > Report an issue** opens the tracker on GitHub.
