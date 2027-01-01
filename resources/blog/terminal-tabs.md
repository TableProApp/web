---
slug: terminal-tabs
title: "Fixing a dead database without leaving TablePro"
description: "Get a shell on the server when PostgreSQL is down, open psql already signed in, and run scripts that use \\copy, each in a tab next to your tables."
date: 2027-01-02
kind: news
author: Ngô Quốc Đạt
tags: [ssh, postgresql, mysql, sql-editor]
---

I filled the disk of a test server until PostgreSQL stopped. Then I fixed it from the same TablePro window that told me it couldn't connect.

<asset-slot id="blog-terminal-tabs-1"></asset-slot>

The terminal came with TablePro 0.93. It's there for the three times a query editor can't help you: the database is down, you want `psql`, or your script needs it.

## The database is down {#database-down}

If your connection goes through SSH, the error window has an **Open SSH Shell** button. TablePro signs in to the server the way it does when you connect, so you don't have to look up the host or find the key.

My server took four commands:

```bash
df -h /data              # 100% full
ls -lh /data/backups     # there they are
sudo rm /data/backups/shop-2026-12-30.dump
sudo pg_ctlcluster 17 main start
```

Then I clicked **Try Again** above the shell. The tables came back, and the shell moved to a tab of its own.

When nothing is broken, the same shell is in **Database > Open SSH Shell**. It uses the SSH connection your tunnel already has, so you don't sign in a second time.

<asset-slot id="blog-terminal-tabs-2"></asset-slot>

## psql, already signed in {#psql}

**Database > Open in psql** opens `psql` on the database you're looking at. This is what TablePro ran for my test server:

```bash
psql --host=localhost --port=62599 --username=shop_app --dbname=shop
```

Port 62599 is my end of the tunnel. The password isn't there because anyone on the same Mac can read a command line with `ps`. It goes in a file only your account can open, and the file is deleted when `psql` exits.

<asset-slot id="blog-terminal-tabs-3"></asset-slot>

`\crosstabview` turned the statuses into columns, and `\gx` printed one order field by field. They're `psql` commands, not SQL, so the server wouldn't understand them from a query editor.

MySQL, MariaDB, SQLite, Redis, MongoDB, ClickHouse, SQL Server and Oracle open in their own clients. You install the client, TablePro finds it. If it's missing, you're told which one to get.

## Scripts that only run in psql {#scripts}

`\copy` is another one. It saves a query's result to a file on your Mac:

```sql
\set ON_ERROR_STOP on
\pset border 2
\pset linestyle unicode

select c.name, count(*) as refunds, sum(o.total) as amount
from orders o join customers c on c.id = o.customer_id
where o.status = 'refunded'
group by c.name order by amount desc limit 8;

\copy (select * from orders where status = 'refunded') to '/tmp/refunds.csv' csv header
```

Open the script in a query tab and choose **Query > Run File in psql**. The output stays after `psql` exits, and **Run Again** repeats it.

<asset-slot id="blog-terminal-tabs-4"></asset-slot>

Keep the first line. Without `ON_ERROR_STOP`, `psql` carries on after an error and still exits with code 0.

## This is the second terminal {#second-terminal}

The first one shipped in April 2026, and I removed it a month later. It mixed up keys, and it [couldn't find `psql`](https://github.com/TableProApp/TablePro/issues/1393) for someone with fish and Homebrew's `libpq`. Then [somebody asked where it had gone](https://github.com/TableProApp/TablePro/issues/1729), because I'd left it on the website.

The new one asks your login shell for its `PATH`, so it finds what you'd find. The screen is drawn from [libghostty-vt](https://github.com/ghostty-org/ghostty), the part of Ghostty that keeps track of what a terminal shows.

## Before you turn it on {#before}

- It's off by default. Turn on **Terminal** in **Settings > Plugins**, under **Modules**.
- Safe Mode asks once, when the client opens. It can't see what you type after that.
- A Read-Only connection can't open a client or a shell on the server.
- If you close a tab with `psql` waiting for input, an open transaction is lost without a question.
- Through a tunnel, ClickHouse and MongoDB replica sets don't open in their clients.
- Tabs don't come back after you quit.
- Linux and Windows have terminal tabs too. The button in the error window is only on the Mac.

Keys and everything else are in [the docs](https://docs.tablepro.app/mac/terminal).
