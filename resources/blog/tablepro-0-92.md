---
slug: tablepro-0-92
title: "TablePro 0.92: Standard macOS Editors and Terminal Tabs on Linux"
seoTitle: "TablePro 0.92: macOS Editors and Linux Terminal Tabs"
description: Cell editors and the inspector use standard macOS controls, Structure shows PostgreSQL privileges, and the Linux .deb and .rpm get terminal tabs.
date: 2026-12-22
release: "TablePro 0.92"
author: TablePro Team
tags: [release, postgresql, sql-editor, ssh]
---

TablePro 0.92 edits cells, the inspector and value windows in standard macOS controls, with database type names and the system date field. Structure shows a PostgreSQL table's owner and privileges. TablePro for Linux 0.2 brings terminal tabs to the .deb and .rpm packages. 88 changes on the Mac, 31 of them fixes, and 19 on Linux.

## Editors in standard macOS controls {#editors}

Inspector fields name the column's type as the database reports it, such as `integer`, `timestamptz` or `text[]`. 0.91 showed generic names like number and string. Fields size to their value instead of a tall box each.

<asset-slot id="blog-tablepro-0-92-1"></asset-slot>

Open the inspector with **View > Show Inspector** (`Option-Command-I`). For longer values, the field's **Value Options** menu holds **Expand** and **Open in Window**.

The same controls edit cells in the grid:

- Date and time cells edit in the system date field, with seconds, in the value's own time zone.
- A one-dimensional array edits as a list you reorder by dragging.

[Inspector](https://docs.tablepro.app/features/data-grid#inspector) in the docs.

## PostgreSQL owner and privileges {#privileges}

Structure has a **Privileges** tab for a PostgreSQL table: every grant on it, one row each, with **Column** for a grant on one column and **With Grant Option**. The inspector shows the table's **Owner** under **Metadata**.

<asset-slot id="blog-tablepro-0-92-2"></asset-slot>

The tab is read-only: right-click a role such as `app_reader` and choose **Show in Users & Roles** to edit its grants. Users & Roles also shows and edits `MAINTAIN` on PostgreSQL 17 and later.

The DDL tab follows `pg_dump`, with the owner, grants, constraint names, policies and inheritance. Turn off **View > Include Owner and Privileges** to leave the owner and grants out. [Privileges tab](https://docs.tablepro.app/features/table-structure#privileges-tab) in the docs.

## Assistant suggestions {#assistant}

A new Assistant conversation suggests three questions built from the connection's tables once they load. With two or more tables, they ask what each table holds, for the latest rows of the first, and how the first two relate. A click puts one in the message field.

<asset-slot id="blog-tablepro-0-92-3"></asset-slot>

**View > Show Assistant** (`Option-Command-A`) opens the pane, and the suggestions need a provider in **Settings > AI**. [AI Assistant](https://docs.tablepro.app/features/ai-assistant#chat) in the docs.

## Find in the SQL editor {#find}

**Edit > Find > Find…** (`Command-F`) in the SQL editor opens the macOS find bar. It counts matches, and replacing every match is one undo step. The find field takes no typed regular expression anymore: its **Insert Pattern** menu covers common patterns. No setting brings it back.

## Triggers save with the table {#triggers}

In 0.91, creating, editing or dropping a trigger on the Structure view ran on the server at once. In 0.92 it waits with the table's other changes for **File > Save** (`Command-S`), and discarding them cancels it. There is no setting for the old behavior.

## Undo instead of a question {#undo}

Deleting a column in a data file no longer asks first, and **Edit > Undo** brings it back. **Apply to Editor** in an Assistant walkthrough applies at once, and Undo takes it back. The **Edit Comment** sheet is gone: **Database > Object > Edit Comment…** moves the focus to the inspector's comment field.

## Checks in the sidebar filters {#filters}

In 0.92, a check in **Filter Schemas** and **Filter Databases** means the sidebar shows that name, as in **Filter by Value**. **Select All** replaces **Show All**.

## TablePro for Linux 0.2 {#linux}

The .deb and .rpm packages have terminal tabs, as the Flatpak had in 0.1. Turn on **Preferences > General > Terminal Tabs**, then press `` Ctrl+` `` or choose **New Terminal Tab** in the session menu.

**Run File in Client**, in the SQL editor's **Editor Options** menu, runs a query tab's whole text through the connection's own client. With `psql`, that covers `\copy`, `\echo` and other commands only the client understands. At **Confirm Writes** it asks once for the whole file.

<asset-slot id="blog-tablepro-0-92-4"></asset-slot>

- **Open SSH Shell** in the session menu opens a shell on the SSH server a connection tunnels through, with no second sign-in.
- **Open in Command-Line Client** opens MongoDB, ClickHouse and SQL Server connections in their own clients. A connection through an SSH tunnel opens there too, apart from ClickHouse and a MongoDB connection with more than one host.

[Terminal](https://docs.tablepro.app/linux/terminal) in the docs.

## DuckDB file access on Linux {#duckdb}

A DuckDB connection added in 0.2 reaches only its own database. To read or write CSV or Parquet files, turn on **Allow File Access** under **Database file**, or choose **Allow File Access…** on the refused statement.

With it on, views and triggers stored in the database can read and write your files too. Turn it on only for a database you trust. Connections saved before 0.2 keep their file access.

## Also new

- Failure alerts name what failed, offer a fix as a button when there is one, and keep codes and SQLSTATE under **Show Details**.
- **Show All Tables** lists **Name**, **Kind**, **Rows** and **Size**, plus **Indexes** and **Comment** where the database has them.

## Fixes

- Clicking outside a JSON, date, binary or SVG cell editor threw away what you typed.
- A value picked for a `timestamptz` cell was saved in the server's session time zone, not the one it was picked in.
- A PostgreSQL table's DDL lost constraint names and foreign keys, and its `NOT VALID` checks broke a restore.
- The Assistant cut off a long statement it asked you to approve, and `Return` ran a destructive one.
- Logins to Oracle 11.2.0.1 failed with ORA-01017 even with the right password.

And 26 other fixes on the Mac, in the changelog. On Linux:

- A terminal client refused at **Verify full** on a local host said the server name differed from the host.
- **Open in Command-Line Client** opened the `test` database for a MongoDB connection that names no database.
- **Open in Command-Line Client** logged in to ClickHouse as the username with its surrounding spaces removed.
- In a terminal tab, **Reopen** left the keyboard on a hidden button when the shell could not start again.

## Security

TablePro for Linux 0.2.0 fixes these:

- MCP clients could reach files or change DuckDB settings through statements the safety check read as harmless.
- MCP clients could run writes or reach files on SQL Server, MySQL, DuckDB or ClickHouse with SQL the check misread.
- Redis Safe Mode did not confirm search index drops, `REPLICAOF`, `CLUSTER RESET` or command names holding a NUL byte.
- Opening a DuckDB file could run its macros in place of built-in functions, and its views could log to any file.
- A DuckDB file's views and triggers could read and write other files when its tables were browsed or saved.
- Importing a SQL file into a DuckDB database could write other files on the computer.
- An imported SSH jump host could make `ssh` sign in to another server and run a command there.

## Getting it

On the Mac, TablePro updates itself, or choose **TablePro > Check for Updates…**, or download it from [tablepro.app](https://tablepro.app/download). Registry drivers, such as Oracle, update with it. On Linux, update through your package manager (`apt`, `dnf`) or `flatpak update`.
