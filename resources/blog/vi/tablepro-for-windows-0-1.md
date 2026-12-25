---
slug: tablepro-for-windows-0-1
title: "TablePro cho Windows 0.1: Microsoft Store và 13 database"
description: Bản TablePro đầu tiên cho Windows đã có trên Microsoft Store. Xem và sửa bảng, chạy SQL, vẽ ER diagram trên 13 loại database.
date: 2026-12-25
release: "TablePro for Windows 0.1"
author: TablePro Team
tags: [release, sql-editor, connections, mcp]
---

TablePro cho Windows 0.1 là bản đầu tiên của app viết bằng WinUI 3, cài từ [Microsoft Store](https://apps.microsoft.com/detail/9NP29CB9L13X). App mở được 13 loại database, sửa dòng ngay trong grid và chạy SQL. Máy cần Windows 10 bản 1809 trở lên, chip Intel, AMD hay Arm đều được.

<asset-slot id="blog-tablepro-for-windows-0-1-1"></asset-slot>

## Xem và sửa bảng trên 13 loại database {#tables}

Bạn kết nối được PostgreSQL, MySQL, MariaDB, SQL Server, SQLite, DuckDB, ClickHouse, MongoDB, Redis, Valkey, Cassandra, ScyllaDB và SAP HANA. Tab của mọi connection đang mở nằm chung trên title bar, và tab nào cũng tách ra cửa sổ riêng được.

Bấm vào một bảng để xem các dòng. Bấm header của cột để sort, `Ctrl+Shift+F` để filter, và mở **Details** để đọc một dòng từ trên xuống dưới.

Bấm `F2` để sửa một cell. Cell đã sửa có màu vàng, dòng mới màu xanh lá, dòng sắp xóa màu đỏ, và database chưa thay đổi gì cho tới khi bạn bấm `Ctrl+S`. Trước đó, **Query > Preview SQL** (`Ctrl+Shift+P`) liệt kê các câu lệnh sẽ chạy khi lưu.

Nếu server từ chối một dòng thì không dòng nào được lưu, và phần bạn đã sửa vẫn còn trong grid. MongoDB, ClickHouse và Cassandra thì khác: các dòng trước dòng bị từ chối đã được lưu, và TablePro báo rõ điều đó. Bảng SAP HANA chỉ xem được, còn key của Redis thì sửa bằng lệnh trong query tab.

Truncate và drop cũng chờ **Save**, nên bạn vẫn đổi ý được. Chi tiết ở trang [Browse](https://docs.tablepro.app/windows/browse) và [Edit rows](https://docs.tablepro.app/windows/edit) trong docs.

## SQL editor và query plan {#sql}

Editor gợi ý tên bảng và cột, format query, và mỗi câu `SELECT` trong script có result riêng. `Ctrl+Enter` chạy tất cả, `Ctrl+Shift+Enter` chỉ chạy câu lệnh có con trỏ. Vim mode bật trong **Settings > Editor**.

<asset-slot id="blog-tablepro-for-windows-0-1-2"></asset-slot>

**Query > Explain plan** hiện plan dạng cây trên PostgreSQL, MySQL, SQL Server và SQLite. Một result dừng ở 10.000 dòng, bạn tăng giới hạn này trong **Settings > Data**. Chi tiết ở trang [Run a query](https://docs.tablepro.app/windows/query) trong docs.

## Safe Mode cho từng connection {#safe-mode}

**Confirm writes** hiện câu SQL và chờ bạn đồng ý rồi mới thay đổi dữ liệu. **Read only** từ chối mọi thay đổi. Khi tắt Safe Mode, TablePro vẫn hỏi trước `DROP`, `TRUNCATE`, và `UPDATE` hay `DELETE` không có `WHERE`. Bạn chọn mức này trong form của từng connection: xem trang [Safe Mode](https://docs.tablepro.app/windows/safe-mode).

<asset-slot id="blog-tablepro-for-windows-0-1-3"></asset-slot>

## ER diagram {#er-diagram}

**Database > ER diagram** vẽ các bảng của một schema và foreign key giữa chúng. Bạn kéo bảng để sắp xếp lại, rồi export hình ra PNG hoặc SVG.

<asset-slot id="blog-tablepro-for-windows-0-1-4"></asset-slot>

## Tính năng khác {#also-new}

- **File > Import from another app...** đưa connection từ TablePlus, DBeaver, DataGrip, Beekeeper Studio, Navicat và DBX sang. Password trong TablePlus thì không đọc được, bạn phải nhập lại.
- SSH tunnel đăng nhập bằng key, password hoặc SSH agent, kể cả Pageant, và đi qua được jump host.
- Phần Structure thêm cột, index và foreign key, và hiện câu SQL trước khi chạy.
- Result export ra CSV, Excel, JSON, JSON Lines, Markdown, HTML, XML và SQL. **Database > Export database...** ghi cả database ra một file `.sql`, với PostgreSQL, MySQL, SQL Server, SQLite, DuckDB và ClickHouse.
- Terminal tab mở `psql`, `mysql`, `sqlite3` và các client khác, đăng nhập sẵn vào connection của bạn. Bật trong **Settings > General**.
- Assistant dùng Anthropic, OpenAI, Ollama hoặc một server tương thích để viết, giải thích và sửa SQL.
- MCP server cho các AI client trên máy bạn dùng connection đã lưu, mỗi connection có mức **External clients** riêng.
- Command palette (`Ctrl+Shift+O`) tìm bảng, connection, query đã lưu, lệnh và setting.
- TablePro Sync chạy giữa Windows và Mac, cần gói Pro hoặc Team.

## Lỗi đã sửa {#fixes}

Trên Store hiện là bản 0.1.1. So với 0.1.0, bản này đã sửa các lỗi sau và một số lỗi khác:

- Kéo một tab sang cửa sổ khác có thể làm app tắt.
- Copy khi app khác đang giữ clipboard có thể làm TablePro tắt, hoặc không copy được mà không báo gì.
- Quay lại một query tab thì result bị trống cho tới khi chạy lại query.
- Trong query tab của MongoDB, `updateOne` và `replaceOne` bỏ qua `sort` và có thể sửa nhầm document.
- Cột `varchar` của SQL Server dùng collation code page 437 hoặc 850 không đọc được và làm rớt connection.
- Bấm `Enter` trong **New database** lại hủy hộp thoại và mất tên vừa gõ.
- Đóng form connection thì mất hết những gì đã nhập mà không hỏi.

## Những gì 0.1 chưa làm được {#limits}

- MongoDB Atlas, replica set và địa chỉ `mongodb+srv://` chưa kết nối được.
- Bản Windows không có plugin, nên những database như Oracle hay Snowflake cần app trên Mac.
- TablePro không đọc `.ssh/config`: bạn nhập địa chỉ thật của SSH server.
- App chỉ có tiếng Anh.

## Cài TablePro {#getting-it}

Cài TablePro từ [Microsoft Store](https://apps.microsoft.com/detail/9NP29CB9L13X), Store cũng lo luôn phần cập nhật. App dùng được mà không cần tài khoản. Bản 0.1.1 không gửi usage data. Các bản sau bật sẵn phần này, không bao giờ kèm query, dữ liệu trong bảng hay mật khẩu của bạn, và bạn tắt được trong **Settings > General > Privacy**. **Help > Open the sample database** mở một database mẫu về cửa hàng nhạc để bạn thử, rồi trang [Quickstart](https://docs.tablepro.app/windows/quickstart) hướng dẫn tiếp.

Nếu gặp lỗi, **Help > Report an issue** mở trang issue trên GitHub.
