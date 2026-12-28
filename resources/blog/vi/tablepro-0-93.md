---
slug: tablepro-0-93
title: "TablePro 0.93: Terminal tab và review từng dòng"
description: Mở psql hoặc SSH shell trong một tab, xem từng dòng thay đổi kèm SQL của nó trước khi lưu, copy bảng hoặc dữ liệu từ một sheet.
date: 2026-12-28
release: "TablePro 0.93"
author: TablePro Team
tags: [release, postgresql, ssh, sql-editor]
---

TablePro 0.93 mở `psql` hoặc shell ngay trong một tab, liệt kê từng dòng sẽ được ghi khi bạn lưu, và copy bảng hay dữ liệu từ cùng một sheet. Restore một file dump không còn đụng tới database và schema khác. Bản này có 447 thay đổi, trong đó 352 lỗi được sửa.

## Terminal tab và SSH shell {#terminal}

Mỗi connection mở được bằng chính command-line client của database, trong một tab cạnh các bảng, đã đăng nhập sẵn. Chọn **Database > Open in psql**, tên client thay đổi theo database của bạn.

<asset-slot id="blog-tablepro-0-93-1"></asset-slot>

Terminal mặc định tắt, bật nó ở **Settings > Plugins**, mục **Modules**. TablePro không kèm sẵn client mà dùng bản đã cài trên máy, thiếu client nào thì báo tên client đó.

- PostgreSQL, MySQL, MariaDB, SQLite, Redis, MongoDB, ClickHouse, SQL Server và Oracle đều mở bằng client riêng.
- Connection đi qua SSH tunnel thì client cũng đi qua tunnel đó, trừ ClickHouse và MongoDB replica set.
- **Query > Run File in psql** chạy toàn bộ query tab bằng client, dành cho script có `\copy` hay `\i`.
- **File > New Terminal Tab** (`Control-Command-T`) mở shell trên máy bạn.

**Database > Open SSH Shell** mở shell trên server mà connection dùng để tạo tunnel, đang kết nối thì không phải đăng nhập lần hai. Khi database chết, cửa sổ báo lý do không kết nối được cũng có nút **Open SSH Shell**. Bạn vào khởi động lại database, rồi bấm **Try Again**.

Safe Mode hỏi một lần khi client mở, sau đó không kiểm tra những gì bạn gõ. Connection Read-Only thì không mở được client. Terminal tab không mở lại sau khi bạn thoát app. Chi tiết ở trang [Terminal](https://docs.tablepro.app/mac/terminal) trong docs.

## Review từng dòng trước khi lưu {#review}

**Data > Review Changes** (`Shift-Command-P`) liệt kê từng dòng bạn đã thêm, sửa hay xóa, theo đúng thứ tự sẽ được ghi. Chọn một dòng đã sửa để xem giá trị cũ và mới của từng cell, bên dưới là SQL của riêng dòng đó.

<asset-slot id="blog-tablepro-0-93-2"></asset-slot>

**All Changes** ở trên cùng hiện toàn bộ script. **Save Changes** chạy script ngay trong sheet. Nếu TablePro không viết được SQL cho một thay đổi, sheet sẽ nói lý do thay vì hiện danh sách.

BigQuery, Spanner, Teradata, Weaviate và Kafka không cho biết câu lệnh nào ghi dòng nào, nên mỗi dòng ở đó hiện SQL của tất cả. Chi tiết ở trang [sửa dữ liệu](https://docs.tablepro.app/mac/edit#check-your-changes-before-you-save) trong docs.

## Copy To gom về một sheet {#copy-to}

**Copy To…** trong menu chuột phải của bảng giờ copy được cả object lẫn dữ liệu, ở 0.92 là hai sheet khác nhau. Danh sách bảng có ô tìm kiếm và **Select All**.

<asset-slot id="blog-tablepro-0-93-3"></asset-slot>

**Choose Target…** liệt kê mọi connection đã lưu và tự mở connection bạn chọn. Connection read-only bị mờ đi, kèm lý do. **Rows only, into existing tables** copy được giữa hai connection bất kỳ, như MongoDB sang MySQL, và ghi ngay khi bạn bấm **Copy**. Các lựa chọn còn lại cho xem plan trước. Chi tiết ở trang [Copy sang database khác](https://docs.tablepro.app/mac/copy) trong docs.

## Restore không đụng ra ngoài {#restore}

Trước đây, restore một file dump có thể sửa cả object nằm ngoài database hoặc schema bạn chọn. Bốn trường hợp đã được sửa:

- File dump SQL xóa hoặc ghi vào bảng trùng tên ở schema khác.
- Dump MySQL restore vào một bản copy lại xóa trigger và routine ở database gốc.
- Dump PostgreSQL xóa cột của bảng khác dùng chung kiểu enum.
- Dump Snowflake, Trino hoặc BigQuery tạo bảng trong database gốc.

Nếu bạn từng restore dump MySQL cạnh database gốc bằng bản cũ, hãy kiểm tra lại trigger và routine ở database gốc.

## Lệnh đổi tên, đổi chỗ {#commands}

- Preview SQL giờ là **Review Changes**, trong menu **Data**. Nút trên toolbar đã bỏ, phím tắt giữ nguyên.
- Clear Results giờ là **Close All Results**, Close Result Tab giờ là **Close Result**.
- Preview FK Reference giờ là **Preview Referenced Row**, trong menu **Navigate**.
- Menu chuột phải ẩn các lệnh không chạy được. Menu bar vẫn hiện chúng ở dạng mờ.
- **Click a table to** trong **Settings > General** thay cho Enable preview tabs. Nếu trước đây bạn tắt preview tab, hãy chọn lại **Open in New Tab**.
- Yêu cầu từ MCP server bên ngoài không còn Always Allow, lần nào cũng hỏi.

## Thêm gì nữa

- **Data > Column** có các lệnh của header cột, như **Fill Column** và **Filter by Value**.
- **Navigate > Go to Referenced Row** mở dòng mà foreign key trỏ tới.
- **Close Connection** (`Control-Command-W`) và **Disconnect** (`Option-Command-.`) có phím tắt mặc định.
- Cột `SET` của MySQL và MariaDB mở danh sách checkbox.
- Connection Dameng dùng được TLS, Users & Roles quản lý được user của Dameng.
- Tiếng Việt, Pháp, Hàn, Thổ Nhĩ Kỳ và Trung phủ thêm nhiều chỗ trong app.

## Các lỗi đã sửa

- Trong query tab MongoDB, `updateOne` thiếu operator như `$set` xóa sạch phần còn lại của document.
- Trong query tab MongoDB, `dropIndexes` xóa mọi index dù bạn đã ghi tên index cần xóa.
- Copy hơn 50.000 dòng dạng CSV, JSON, Markdown hay SQL bị thiếu phần còn lại mà không báo.
- Export một topic Kafka chỉ lưu 100 message mới nhất.
- Phần review của Users & Roles hiện password mới ở dạng plain text.
- Sort kết quả bằng header làm hỏng query kết thúc bằng `LIMIT` hoặc comment.
- Restore Dump trên PostgreSQL lỗi khi file dump ghi một tablespace mà server không có.

Còn 341 lỗi khác đã được sửa, xem trong changelog.

## Bảo mật

- Đăng nhập Dameng gửi password ở dạng đọc được trên mạng.
- Một MCP subscription vẫn gửi dữ liệu sau khi token hết hạn.
- Một database link có thể mở nhầm connection đã lưu khác và gửi password trong link tới server đó.

## Cập nhật

TablePro tự cập nhật, hoặc chọn **TablePro > Check for Updates…**, hoặc tải ở [tablepro.app](/vi/download). Driver dạng plugin cập nhật cùng app.
