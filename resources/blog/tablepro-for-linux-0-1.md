---
slug: tablepro-for-linux-0-1
title: "TablePro for Linux 0.1: Stable Packages and Terminal Tabs"
description: The first stable TablePro for Linux installs through apt, dnf or Flatpak, with 11 database engines and terminal tabs in the Flatpak.
date: 2026-12-16
release: "TablePro for Linux 0.1"
author: TablePro Team
tags: [release, sql-editor, connections, mcp]
---

TablePro for Linux 0.1 is the first stable release of the GTK 4 app: 11 database engines, installed through apt on Ubuntu 26.04 and 26.10, dnf on Fedora 44 and 45, or Flatpak on any distribution. The Flatpak adds terminal tabs. The release notes list 229 changes, 67 of them fixes.

<asset-slot id="blog-tablepro-for-linux-0-1-1"></asset-slot>

## Tables, SQL and 11 engines

Connect to PostgreSQL, MySQL, MariaDB, SQL Server, ClickHouse, Cassandra, ScyllaDB, SQLite, DuckDB, Redis and MongoDB. Connections open side by side in one window, each in the sidebar with its schemas, tables, views and routines.

The table grid filters, sorts, pages and edits in place. New rows, deleted rows and changed cells wait for **Save**, and undo works until then. The Structure view changes columns, indexes and foreign keys, and shows the SQL before it runs.

The SQL editor completes names, formats, finds and replaces, and gives each statement its own result. Vim keybindings are a switch in **Preferences**.

<asset-slot id="blog-tablepro-for-linux-0-1-2"></asset-slot>

Each connection has a Safe Mode level: **Off**, **Confirm Writes** or **Read-Only**. SSH tunnels go through your system's OpenSSH, with your agent, `~/.ssh/config` and jump hosts. Passwords stay in the system keyring.

The ER diagram draws a schema's tables and foreign keys, and exports to PNG or SVG.

The docs cover [connecting](https://docs.tablepro.app/linux/connect), the [data grid](https://docs.tablepro.app/linux/data-grid) and the [SQL editor](https://docs.tablepro.app/linux/sql-editor).

## Terminal tabs in the Flatpak

A terminal tab runs your shell, or opens a connection in its command-line client, signed in and on the session's database. Turn on **Preferences > General > Terminal Tabs**, then press `` Ctrl+` `` or choose **New Terminal Tab** in the session menu.

<asset-slot id="blog-tablepro-for-linux-0-1-3"></asset-slot>

**Open in Command-Line Client** starts `psql`, `mysql`, `mariadb`, `sqlite3` or `redis-cli` from your system's `PATH`. It is dimmed at **Read-Only** and through an SSH tunnel. The .deb and .rpm packages have no terminal tabs. [Terminal](https://docs.tablepro.app/linux/terminal) in the docs has the details.

## Moving from the beta

With only the beta repository added, apt and dnf keep the last beta: add `ppa:tablepro/tablepro` or `@tablepro/tablepro` too. In Flatpak, `flatpak make-current app.tablepro.TablePro stable` makes the app menu start the release instead of the beta branch.

The first start moves saved queries, favorites and table folders to `saved_queries.db` and keeps a copy of `history.db`. Your own snippets become saved queries with a keyword. PostgreSQL servers older than 10 are refused.

## Also new

- An AI assistant on Anthropic, OpenAI or Ollama answers, explains, reviews and fixes SQL, and can suggest as you type.
- The MCP server lets AI clients on this computer use your saved connections, each at its own **External Clients** level.
- The `tablepro` command runs a query, lists tables or exports rows from a shell while the app runs its MCP server.
- A setup guide on first launch imports connections from another app, or opens the sample or a new connection.
- Projects keep one product's connections apart, with their own search, Recent, saved queries and history.
- **Open Quickly** (`Ctrl+Shift+O`) finds tables, views and saved queries across the connection's schemas.
- TablePro is available in Vietnamese.

## Fixes

- Connecting with a saved password in the Flatpak hung when the keyring was locked or missing.
- Remember Password failed without a message when the keyring could not save the password.
- Connecting to a host whose first address did not answer timed out instead of trying the next address.
- Connecting to PostgreSQL 10, 11 or 12 failed on a catalog column those servers do not have.
- Typing NULL in a number, date, UUID, network or enum cell stored the text NULL instead of SQL NULL.
- A MySQL or MariaDB query that matched no rows showed no column headers.
- CSV export put a single quote before values starting with =, +, - or @ by default.
- Software centers showed no screenshots of TablePro from its Flatpak repository.

And 59 other fixes, in the [release notes](https://github.com/TableProApp/TablePro/releases/tag/linux-v0.1.0).

## Security

Each of these is fixed in 0.1:

- `tablepro export` passed control codes stored in a database to your terminal, which could act on them.
- While a connection was reconnecting, Safe Mode read SQL by PostgreSQL's rules and could miss a write it should ask about.
- A leaked MCP access token worked from another user account on the same computer. The server answers only programs running as your user.
- An MCP client could read or write any file through a DuckDB connection.
- Safe Mode missed a DuckDB statement hidden after a non-breaking or zero-width space.
- Safe Mode missed a PostgreSQL statement hidden after a routine named `begin`, or one that names a `begin` column.
- At **Read-Only**, a function a query called could make a MySQL or MariaDB connection writable for the next query.
- Reading a table's keys or structure in a crafted SQLite or DuckDB file could take gigabytes of memory.
- A crafted SQLite file could take gigabytes of memory or minutes of CPU when TablePro read its structure.
- A DuckDB file with deeply nested constraints, defaults or views could crash the app when opened or browsed.
- Sign-in accepted an answer that did not come from TablePro's account service.
- An entitlement that outlasted what TablePro issues, or named unknown extensions, unlocked features.
- An empty `PATH` entry let TablePro run an `ssh` found in its current folder.

## Getting it

The [download page](https://tablepro.app/download) has the commands for apt, dnf and Flatpak. Update through your package manager (`apt`, `dnf`) or `flatpak update`. TablePro works without an account. It shares usage data with its developers, which **Preferences > General > Privacy** turns off.

Two known issues: on KDE, the KDE Wallet unlock prompt can open behind the window ([#4099](https://github.com/TableProApp/TablePro/issues/4099)), and `flatpak list` names the app "Usage data" ([#4101](https://github.com/TableProApp/TablePro/issues/4101)).
