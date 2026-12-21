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

TablePro 0.92 edits cells, the inspector and value windows in standard macOS controls, with each column's database type and the system date field. Structure shows a PostgreSQL table's owner and privileges. TablePro for Linux 0.2 brings terminal tabs to the .deb and .rpm packages. 88 changes on the Mac, 31 of them fixes, and 19 on Linux.

## Editors in standard macOS controls {#editors}

Every inspector field names the column's database type, such as `integer`, `numeric`, `timestamptz` or `text[]`, where 0.91 said "number" or "string". Fields size to their value instead of a tall box each.

<asset-slot id="blog-tablepro-0-92-1"></asset-slot>

Open the inspector with **View > Show Inspector** (`Command-Option-I`). Each field's **Value Options** menu holds **Expand** and **Open in Window**.

The same controls edit cells in the grid:

- Date and time cells edit in the system date field, with seconds, in the value's own time zone.
- Arrays edit as a list you reorder by dragging, with NULL per element on its right-click menu.
- Value popovers name the column and its type. A JSON or SVG value opens in its own window when you drag the popover out or choose **Open in Window**.
- **Set Cells to Value** and **Fill Column** open one **Set Value** sheet with the column's own editor.

The **Edit Comment** sheet is gone. **Edit Comment** moves the focus to the comment field in the inspector. [Inspector](https://docs.tablepro.app/features/data-grid#inspector) in the docs.

## PostgreSQL owner and privileges {#privileges}

Structure has a **Privileges** tab for a PostgreSQL table: every grant on it, one row each, with **Column** for a grant on one column and **With Grant Option**. The inspector shows the table's **Owner** under **Metadata**.

<asset-slot id="blog-tablepro-0-92-2"></asset-slot>

The tab is read-only. Right-click a role and choose **Show in Users & Roles** to edit its grants there. Users & Roles now shows and edits `MAINTAIN` on PostgreSQL 17 and later.

The DDL tab follows `pg_dump`. It keeps constraint names, the owner, grants, row-level security and its policies, rules, inheritance and the replica identity, which 0.91 dropped. **View > Include Owner and Privileges** leaves the owner and grants out, for a copy you run on a server with other roles. [Privileges tab](https://docs.tablepro.app/features/table-structure#privileges-tab) in the docs.

## Assistant suggestions {#assistant}

A new Assistant conversation suggests three questions built from the connection's tables once they load: what each table holds, the latest rows of the first table, and how the first two relate. Clicking one puts it in the message field.

<asset-slot id="blog-tablepro-0-92-3"></asset-slot>

**View > Show Assistant** (`Command-Option-A`) opens the pane, and the suggestions need a provider in **Settings > AI**. The conversation is a transcript in standard macOS controls. Typing `@` lists the names that start with what you typed first, and attaches the pick as a token. [AI Assistant](https://docs.tablepro.app/features/ai-assistant#chat) in the docs.

## Find in the SQL editor {#find}

The SQL editor's **Find…** (`Command-F`) opens the macOS find bar. It counts matches, and replacing all of them is one undo step. The find field takes no typed regular expression anymore: its **Insert Pattern** menu covers common patterns. There is no setting for the old regular expression search.

## Triggers wait for Save Changes {#triggers}

In 0.91, creating, editing or dropping a trigger on the Structure view ran on the server at once. In 0.92 the change waits with the table's other changes until you choose **Save Changes**, and discarding drops it. There is no setting for the old behavior.

## TablePro for Linux 0.2 {#linux}

The .deb and .rpm packages have terminal tabs, as the Flatpak had in 0.1. Turn on **Preferences > General > Terminal Tabs**, then press `` Ctrl+` `` or choose **New Terminal Tab** in the session menu.

**Run File in Client**, in the SQL editor's **Editor Options** menu, runs a query tab's whole text through the connection's own client. Use it for `\copy`, `\echo` and anything else only the client understands. **Run Again** runs the text again.

<asset-slot id="blog-tablepro-0-92-4"></asset-slot>

- **Open SSH Shell** in the session menu opens a shell on the SSH server a connection tunnels through. It uses the tunnel's own session, with no second sign-in.
- **Open in Command-Line Client** opens MongoDB, ClickHouse and SQL Server connections in their own clients, and works through an SSH tunnel.

[Terminal](https://docs.tablepro.app/linux/terminal) in the docs.

## DuckDB file access on Linux {#duckdb}

A DuckDB connection added in 0.2 reaches only its own database. To read CSV or Parquet files, turn on **Allow File Access** under **Database file**, or choose **Allow File Access…** on the refused statement. With it on, views and triggers stored in the database reach your files too. Turn it on only for a database you trust. Connections saved before 0.2 keep reading files.

## Also new

- **Failure alerts** name what failed, offer a fix as a button when there is one, and keep codes and SQLSTATE under **Show Details**.
- The connect password prompt is a sheet with **Remember in Keychain**, and a wrong password asks again in place.
- **Quit** and **Disconnect** with unsaved edits ask **Save**, **Don't Save** or **Cancel**, as closing a window does.
- **Show All Tables** lists Name, Kind, Rows and Size, plus Indexes and Comment where the database has them.

## Fixes

- Clicking outside a JSON, date, binary or SVG cell editor threw away what you typed.
- A value picked for a `timestamptz` cell was saved in the server's session time zone, not the one it was picked in.
- A PostgreSQL table's DDL lost constraint names and foreign keys, and its `NOT VALID` checks broke a restore.
- Autocomplete showed sequences and materialized views as tables.
- The Assistant cut off a long statement it asked you to approve, and `Return` ran a destructive one.
- Logins to Oracle 11.2.0.1 failed with ORA-01017 even with the right password.

And 25 other fixes on the Mac, in the changelog. The 4 Linux fixes are in the [Linux 0.2.0 release notes](https://github.com/TableProApp/TablePro/releases/tag/linux-v0.2.0).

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

On the Mac, TablePro updates itself, or choose **TablePro > Check for Updates…**, or download it from [tablepro.app](https://tablepro.app/download). A driver from the plugin registry, such as Oracle, fetches its 0.92 build at the first launch and uses it from the next start. On Linux, update through your package manager (`apt`, `dnf`) or `flatpak update`.
