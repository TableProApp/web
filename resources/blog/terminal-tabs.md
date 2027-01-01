---
slug: terminal-tabs
title: "TablePro's new terminal is built on libghostty"
description: "The core of the Ghostty terminal, in a tab next to your tables. Get into a server, use psql without signing in, and run .sql files that need it."
date: 2027-01-01
kind: news
author: Ngô Quốc Đạt
tags: [ssh, postgresql, mysql, sql-editor]
---

Some jobs can't be done with a query, like starting a database that has stopped. For those you need a terminal, a window where you type commands for a computer to run.

Since version 0.93, TablePro for Mac opens one in a tab. It's built on [libghostty](https://ghostty.org/docs/about), the core of the Ghostty terminal app. It's off at first, and [the last section](#turn-on) shows how to turn it on.

## What libghostty does {#libghostty}

<asset-slot id="blog-terminal-tabs-6"></asset-slot>

A program like `psql` sends back more than text. It also sends codes that set colors and move the cursor. libghostty reads those codes and keeps track of what's on screen.

That's the hard part of a terminal, and the people behind Ghostty have already done it. TablePro does the rest: it draws the screen, signs you in and gets you to your server.

## Fix a database that stopped {#database-down}

<asset-slot id="blog-terminal-tabs-1"></asset-slot>

A database usually runs on another computer, called a server. When the database stops, the server is still running, so you can still get in and fix it.

<asset-slot id="blog-terminal-tabs-2"></asset-slot>

Click **Open SSH Shell** under the error and you're on the server. SSH is a way to sign in to a server from your own computer. TablePro uses the SSH details saved in your connection, so you don't type them again. Once it's fixed, click **Try Again**.

If you don't see the button, the terminal is still off or your connection doesn't use [SSH](https://docs.tablepro.app/mac/ssh). And if you don't know your way around the server, ask whoever runs it before you delete anything.

## Use psql without signing in {#psql}

<asset-slot id="blog-terminal-tabs-3"></asset-slot>

`psql` is PostgreSQL's own program for typing commands. Tutorials often use it, for example `\dt` to list your tables. Commands like that aren't SQL, so you get an error if you type them where you write queries.

Choose **Database > Open in psql** and start typing. MySQL, SQLite, Redis and MongoDB have their own programs too. For MySQL, the menu says **Open in mysql**. If yours isn't installed, TablePro tells you what to get.

## Run a .sql file that needs psql {#scripts}

<asset-slot id="blog-terminal-tabs-4"></asset-slot>

Somebody sends you a `.sql` file and it fails when you run it. If it has lines that start with `\`, it was written for `psql`.

Open the file and choose **Query > Run File in psql**. The one in the picture finds products that are running out, then saves the `products` table as a CSV file you can open in Excel.

## Turn it on {#turn-on}

<asset-slot id="blog-terminal-tabs-5"></asset-slot>

Go to **Settings > Plugins** and turn on **Terminal** under **Modules**.

Two things to know before you type:

- A command runs as soon as you press Return. TablePro doesn't ask about each one.
- A Read-Only connection can't open `psql` or a terminal on the server.

The terminal is built on libghostty on Linux and Windows too. They just don't have the **Open SSH Shell** button under the error. Everything else is in [the docs](https://docs.tablepro.app/mac/terminal).
