---
slug: tablepro-0-89
title: "TablePro 0.89: Sync and Rebuilt Settings"
description: Sync connections, passwords, settings and history through your account. Team Library passwords, a rebuilt Settings, and company servers.
date: 2026-12-04
release: "TablePro 0.89"
author: TablePro Team
tags: [release, icloud-sync, licensing, connections]
ogPunchline: Your connections, passwords and history on every Mac you sign in to.
---

TablePro 0.89 is out: 321 changes, 165 of them fixes.

TablePro Sync keeps your connections, passwords, settings and query history on every Mac you sign in to, through your TablePro account. Team Library connections now carry their passwords. Settings and the connection editor are rebuilt as native macOS sidebar windows, and connecting, paging and exporting all got faster.

<asset-slot id="blog-tablepro-0-89-1"></asset-slot>

## TablePro Sync

TablePro Sync is a second way to sync, beside iCloud, through your TablePro account. It carries your connections, groups and tags, SSH and credential profiles, saved queries, favorites and settings, and, unlike iCloud, your passwords and query history. Passwords are on by default.

Your Mac seals each item before it leaves, and only the devices you approve open it. The server stores ciphertext under ids that name nothing, so it never sees a host, a password, a setting's value or a query you ran. It does see the number of items of each kind, their sizes, your devices and the time of each sync.

Setup lives in **Settings > Account > End-to-End Encryption**, which makes your keys and a recovery key, and approves a new device when it shows the same five words as one you already trust. **Settings > Sync** moves your data between iCloud and TablePro Sync in either direction. TablePro Sync needs a paid plan, and it opens offline, showing **Waiting to Retry** until it reconnects. [TablePro Sync](https://docs.tablepro.app/features/sync) has the rest.

## Settings and the connection editor

Settings is now a native macOS sidebar window, with search and real Back and Forward across its 14 panes and their pages. A setting you change updates only the views that read it, so it no longer redraws the sidebar, the grid and the editor with it.

The connection editor is its own window too, with a sidebar of sections instead of one long form. **New Connection** asks for the database type first, and a section with a problem shows a mark that jumps the bottom bar to the field. **Test Connection** reports the server version and time, or names the step that failed. Paste a connection URL into **Host** to fill the form, or copy one out without its passwords. Typing in the editor dropped from 32 ms to 9 ms a keystroke.

<asset-slot id="blog-tablepro-0-89-2"></asset-slot>

## Team Library passwords

Team Library connections now carry their passwords, encrypted for the team, so a teammate connects without typing them. The password stays in memory and is never written to disk. A team's owner, admins and editors publish and edit a connection and push the change, and everyone else reads it. When two of you change the same item, TablePro shows only the fields you both touched, with **Review**.

A Team Library connection is not sealed the way your own data is. The server reads its host, user and SQL, and only its passwords are encrypted, with the team's key. [Team Library](https://docs.tablepro.app/features/team) covers the roles and the keys.

<asset-slot id="blog-tablepro-0-89-3"></asset-slot>

## Company server

Your organization can sign in to its own TablePro server instead of tablepro.app. Choose **Use a Company Server** in the sign-in window and enter its address, or set it with a configuration profile for a managed Mac. On a company server your account data stays on the organization's server, and the Mac drops billing, plans and shared links. **Settings > Account** shows the server, its license and its seats. [Company server](https://docs.tablepro.app/features/company-server) has the setup.

<asset-slot id="blog-tablepro-0-89-4"></asset-slot>

## Also new

- Projects keep one product's connections, saved queries and history apart, and the list, search and Recent follow the project
- A connection can carry an Environment label, and a Production connection starts at Safe Mode Alert
- Updating TablePro now updates your plugins in the same relaunch
- ER diagram lines run from each foreign key's row to the referenced row, and hovering one names the columns it joins

## Faster

- SQL exports run about 10 times faster, and XLSX files export at about a tenth of their old size
- Next, Previous and Last page on a large table with a primary key load about as fast as the first page
- Switching to a table with hundreds of columns is more than twice as fast

## Fixes worth knowing about

- Saving an SSH profile while the Keychain was locked deleted its stored password, passphrase or TOTP secret
- A connection took up to two minutes to come back after Wi-Fi or a VPN reconnected
- Pressing Stop just before a statement started did not stop it, on 15 engines including MySQL, PostgreSQL and Redis

## What it will not do

- A Team Library connection's host, user and SQL are stored for the team to read, and only its passwords are encrypted
- Lose your recovery key with no approved device left, and your synced data cannot be read back
- iCloud still does not carry passwords by default, and it does not carry projects at all

**A license key from an older version no longer unlocks TablePro on its own. The first time 0.89 reaches the server it trades the key for a sign-in to the account it belongs to, and your plan works again. Until then the Mac is signed out, or paste the key under Settings > Account > Offline File and License Key.**

## Getting it

TablePro updates itself, or choose **TablePro > Check for Updates…**, or download it from [tablepro.app](https://tablepro.app). Drivers you downloaded, such as Oracle, DuckDB and MongoDB, have updates in **Settings > Extensions**.
