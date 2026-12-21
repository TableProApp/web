---
slug: tablepro-0-92
title: "TablePro 0.92: Editor chuẩn macOS và terminal tab trên Linux"
description: Cell editor và inspector dùng control chuẩn của macOS, Structure hiện privileges của PostgreSQL, gói .deb và .rpm trên Linux có terminal tab.
date: 2026-12-22
release: "TablePro 0.92"
author: TablePro Team
tags: [release, postgresql, sql-editor, ssh]
---

TablePro 0.92 sửa cell, inspector và value window bằng control chuẩn của macOS, mỗi field ghi đúng type của database, ngày giờ chọn bằng date field của hệ thống. Structure hiện owner và privileges của bảng PostgreSQL. TablePro cho Linux 0.2 đưa terminal tab vào gói .deb và .rpm. Bản Mac có 88 thay đổi, trong đó 31 bản fix, bản Linux có 19.

## Editor dùng control chuẩn của macOS {#editors}

Field nào trong inspector cũng ghi type của database, như `integer`, `numeric`, `timestamptz` hay `text[]`, chứ không còn "number" hay "string" như 0.91. Field co giãn theo giá trị, không còn là một ô cao như trước.

<asset-slot id="blog-tablepro-0-92-1"></asset-slot>

Mở inspector bằng **View > Show Inspector** (`Command-Option-I`). Menu **Value Options** của từng field có **Expand** và **Open in Window**.

Sửa cell trong grid cũng dùng các control này:

- Cell ngày giờ sửa bằng date field của hệ thống, có giây, theo đúng time zone của giá trị.
- Array sửa dạng list, kéo thả để đổi thứ tự, NULL cho từng phần tử nằm trong menu chuột phải.
- Popover ghi tên cột và type. Giá trị JSON hay SVG mở thành window riêng khi bạn kéo popover ra hoặc chọn **Open in Window**.
- **Set Cells to Value** và **Fill Column** mở chung một sheet **Set Value** với editor của chính cột đó.

Sheet **Edit Comment** đã bỏ. Lệnh **Edit Comment** đưa focus tới field comment trong inspector. Chi tiết ở trang [Inspector](https://docs.tablepro.app/features/data-grid#inspector) trong docs.

## Owner và privileges của PostgreSQL {#privileges}

Structure có thêm tab **Privileges** cho bảng PostgreSQL: mỗi grant trên bảng là một dòng, có **Column** cho grant trên một cột và **With Grant Option**. Inspector ghi **Owner** của bảng ở mục **Metadata**.

<asset-slot id="blog-tablepro-0-92-2"></asset-slot>

Tab này chỉ để xem. Chuột phải vào một role, chọn **Show in Users & Roles** để sửa grant ở đó. Users & Roles giờ xem và sửa được `MAINTAIN` trên PostgreSQL 17 trở lên.

Tab DDL viết theo `pg_dump`. Nó giữ tên constraint, owner, grant, row-level security cùng policy, rule, kế thừa bảng và replica identity, những thứ 0.91 bỏ mất. **View > Include Owner and Privileges** bỏ owner và grant ra, khi bạn cần copy sang server có role khác. Chi tiết ở [tab Privileges](https://docs.tablepro.app/features/table-structure#privileges-tab) trong docs.

## Assistant gợi ý câu hỏi {#assistant}

Mỗi conversation mới của Assistant gợi ý ba câu hỏi dựng từ các bảng của connection, ngay khi danh sách bảng load xong: từng bảng chứa gì, các dòng mới nhất của bảng đầu tiên, và hai bảng đầu liên quan với nhau thế nào. Bấm vào một câu thì nó vào ô message.

<asset-slot id="blog-tablepro-0-92-3"></asset-slot>

**View > Show Assistant** (`Command-Option-A`) mở pane này. Phần gợi ý cần một provider trong **Settings > AI**. Conversation hiển thị dạng transcript bằng control chuẩn của macOS. Gõ `@` sẽ liệt kê các tên bắt đầu bằng chữ bạn vừa gõ trước, rồi gắn tên bạn chọn thành token. Chi tiết ở trang [AI Assistant](https://docs.tablepro.app/features/ai-assistant#chat) trong docs.

## Find trong SQL editor {#find}

**Find…** (`Command-F`) trong SQL editor mở find bar của macOS. Find bar đếm số kết quả, replace tất cả chỉ tốn một bước undo. Ô find không nhận regular expression gõ tay nữa, menu **Insert Pattern** của nó có sẵn các pattern hay dùng. Không có setting nào để quay lại kiểu search bằng regular expression cũ.

## Trigger chờ Save Changes {#triggers}

Ở 0.91, tạo, sửa hay drop trigger trong Structure là chạy lên server ngay. Từ 0.92, thay đổi đó chờ cùng các thay đổi khác của bảng cho tới khi bạn chọn **Save Changes**, discard thì nó cũng mất. Không có setting để quay lại cách cũ.

## TablePro cho Linux 0.2 {#linux}

Gói .deb và .rpm giờ có terminal tab, như bản Flatpak đã có từ 0.1. Bật **Preferences > General > Terminal Tabs**, rồi bấm `` Ctrl+` `` hoặc chọn **New Terminal Tab** trong session menu.

**Run File in Client**, trong menu **Editor Options** của SQL editor, chạy toàn bộ text của query tab bằng chính client của connection. Dùng nó cho `\copy`, `\echo` và những lệnh chỉ client mới hiểu. **Run Again** chạy lại đúng text đó.

<asset-slot id="blog-tablepro-0-92-4"></asset-slot>

- **Open SSH Shell** trong session menu mở shell trên SSH server mà connection đi tunnel qua. Nó dùng luôn session của tunnel, không phải đăng nhập lần hai.
- **Open in Command-Line Client** mở được MongoDB, ClickHouse và SQL Server bằng client riêng của chúng, và chạy được qua SSH tunnel.

Chi tiết ở trang [Terminal](https://docs.tablepro.app/linux/terminal) trong docs.

## Quyền đọc file của DuckDB trên Linux {#duckdb}

Connection DuckDB thêm từ 0.2 chỉ đọc được database của chính nó. Muốn đọc file CSV hay Parquet, bật **Allow File Access** ở mục **Database file**, hoặc chọn **Allow File Access…** ngay trên câu lệnh bị chặn. Khi bật, view và trigger lưu trong database cũng đọc được file của bạn. Chỉ bật cho database bạn tin. Connection lưu từ trước 0.2 vẫn đọc file như cũ.

## Thêm gì nữa

- **Alert lỗi** ghi rõ cái gì hỏng, có nút sửa khi sửa được, còn mã lỗi và SQLSTATE nằm trong **Show Details**.
- Hỏi password khi connect giờ là sheet có **Remember in Keychain**, nhập sai thì hỏi lại ngay tại chỗ.
- **Quit** và **Disconnect** khi còn thay đổi chưa lưu sẽ hỏi **Save**, **Don't Save** hay **Cancel**, giống lúc đóng window.
- **Show All Tables** liệt kê Name, Kind, Rows, Size, thêm Indexes và Comment với database có các thông tin đó.

## Bản fix

- Bấm ra ngoài editor của cell JSON, ngày giờ, binary hay SVG làm mất những gì bạn vừa gõ.
- Giá trị chọn cho cell `timestamptz` bị lưu theo time zone của session trên server, không theo time zone lúc chọn.
- DDL của bảng PostgreSQL mất tên constraint và foreign key, còn check `NOT VALID` làm restore lỗi.
- Autocomplete hiện sequence và materialized view như bảng.
- Assistant cắt mất câu lệnh dài khi xin bạn duyệt, và `Return` chạy luôn câu lệnh phá dữ liệu.
- Đăng nhập Oracle 11.2.0.1 lỗi ORA-01017 dù đúng password.

Còn 25 bản fix khác trên Mac, xem trong changelog. 4 bản fix của Linux nằm trong [release notes Linux 0.2.0](https://github.com/TableProApp/TablePro/releases/tag/linux-v0.2.0).

## Bảo mật

TablePro cho Linux 0.2.0 sửa các lỗi sau:

- MCP client đọc được file hoặc đổi setting của DuckDB qua những câu lệnh mà bước kiểm tra an toàn coi là vô hại.
- MCP client chạy được lệnh ghi hoặc đọc file trên SQL Server, MySQL, DuckDB hay ClickHouse bằng SQL mà bước kiểm tra đọc sai.
- Safe Mode của Redis không hỏi lại khi drop search index, `REPLICAOF`, `CLUSTER RESET` hay tên lệnh chứa byte NUL.
- Mở một file DuckDB có thể chạy macro của nó thay cho hàm có sẵn, và view của nó ghi log ra file bất kỳ.
- View và trigger trong file DuckDB đọc ghi được file khác khi bạn xem hay lưu bảng của nó.
- Import file SQL vào database DuckDB có thể ghi ra file khác trên máy.
- Một SSH jump host được import có thể khiến `ssh` đăng nhập vào server khác và chạy lệnh ở đó.

## Cập nhật

Trên Mac, TablePro tự cập nhật, hoặc chọn **TablePro > Check for Updates…**, hoặc tải ở [tablepro.app](https://tablepro.app/download). Driver cài từ plugin registry, như Oracle, tải bản 0.92 ở lần mở đầu tiên và dùng bản đó từ lần mở sau. Trên Linux, cập nhật bằng package manager (`apt`, `dnf`) hoặc `flatpak update`.
