---
slug: tablepro-0-92
title: "TablePro 0.92: Editor chuẩn macOS và terminal tab trên Linux"
description: Cell editor và inspector dùng control chuẩn của macOS, Structure hiện privileges của PostgreSQL, gói .deb và .rpm trên Linux có terminal tab.
date: 2026-12-22
release: "TablePro 0.92"
author: TablePro Team
tags: [release, postgresql, sql-editor, ssh]
---

TablePro 0.92 dùng control chuẩn của macOS để bạn sửa dữ liệu trong grid, inspector và value window. Structure hiện owner và privileges của bảng PostgreSQL. TablePro cho Linux 0.2 đưa terminal tab vào gói .deb và .rpm. Bản Mac có 88 thay đổi, trong đó 31 lỗi được sửa. Bản Linux có 19 thay đổi.

## Editor dùng control chuẩn của macOS {#editors}

Field trong inspector ghi type của cột đúng như database trả về, như `integer`, `timestamptz` hay `text[]`. Bản 0.91 chỉ ghi chung chung kiểu number, string. Field co giãn theo giá trị, không còn là một ô cao như trước.

<asset-slot id="blog-tablepro-0-92-1"></asset-slot>

Mở inspector bằng **View > Show Inspector** (`Option-Command-I`). Với giá trị dài, menu **Value Options** của field có **Expand** và **Open in Window**.

Sửa cell trong grid cũng dùng các control này:

- Cell ngày giờ sửa bằng date field của hệ thống, có giây, theo đúng time zone của giá trị.
- Array một chiều sửa dạng list, kéo thả để đổi thứ tự.

Chi tiết ở trang [Inspector](https://docs.tablepro.app/features/data-grid#inspector) trong docs.

## Owner và privileges của PostgreSQL {#privileges}

Structure có thêm tab **Privileges** cho bảng PostgreSQL: mỗi grant trên bảng là một dòng, có **Column** cho grant trên một cột và **With Grant Option**. Inspector ghi **Owner** của bảng ở mục **Metadata**.

<asset-slot id="blog-tablepro-0-92-2"></asset-slot>

Tab này chỉ để xem: chuột phải vào một role như `app_reader`, chọn **Show in Users & Roles** để sửa grant. Users & Roles cũng xem và sửa được `MAINTAIN` trên PostgreSQL 17 trở lên.

Tab DDL viết theo `pg_dump`, có owner, grant, tên constraint, policy và quan hệ kế thừa. Tắt **View > Include Owner and Privileges** nếu muốn bỏ owner và grant khỏi DDL. Chi tiết ở [tab Privileges](https://docs.tablepro.app/features/table-structure#privileges-tab) trong docs.

## Assistant gợi ý câu hỏi {#assistant}

Mỗi conversation mới của Assistant gợi ý ba câu hỏi dựa trên các bảng của connection, ngay khi danh sách bảng load xong. Khi có từ hai bảng trở lên, câu hỏi sẽ là từng bảng chứa gì, các dòng mới nhất của bảng đầu tiên, và hai bảng đầu liên quan với nhau thế nào. Bấm vào một câu để điền nó vào ô nhập.

<asset-slot id="blog-tablepro-0-92-3"></asset-slot>

**View > Show Assistant** (`Option-Command-A`) mở pane này, và phần gợi ý cần một provider trong **Settings > AI**. Chi tiết ở trang [AI Assistant](https://docs.tablepro.app/features/ai-assistant#chat) trong docs.

## Find trong SQL editor {#find}

**Edit > Find > Find…** (`Command-F`) trong SQL editor mở find bar của macOS. Find bar đếm số kết quả, và replace tất cả chỉ tốn một bước undo. Ô find không nhận regular expression gõ tay nữa, menu **Insert Pattern** của nó có sẵn các pattern hay dùng. Không có setting nào để quay lại cách cũ.

## Trigger lưu cùng bảng {#triggers}

Ở 0.91, tạo, sửa hay drop trigger trong Structure là có hiệu lực ngay trên server. Từ 0.92, thay đổi đó chờ cùng các thay đổi khác của bảng cho tới khi bạn chọn **File > Save** (`Command-S`), và discard thì nó bị hủy theo. Không có setting để quay lại cách cũ.

## Undo thay cho hộp thoại hỏi lại {#undo}

Xóa một cột trong data file không hỏi lại nữa, **Edit > Undo** sẽ khôi phục nó. **Apply to Editor** trong một walkthrough của Assistant áp dụng ngay, và Undo để hoàn tác. Sheet **Edit Comment** đã bỏ: **Database > Object > Edit Comment…** đưa focus tới field comment trong inspector.

## Dấu check trong filter của sidebar {#filters}

Từ 0.92, dấu check trong **Filter Schemas** và **Filter Databases** nghĩa là sidebar hiện tên đó, giống **Filter by Value**. **Select All** thay cho **Show All**.

## TablePro cho Linux 0.2 {#linux}

Gói .deb và .rpm giờ có terminal tab, như bản Flatpak đã có từ 0.1. Bật **Preferences > General > Terminal Tabs**, rồi bấm `` Ctrl+` `` hoặc chọn **New Terminal Tab** trong session menu.

**Run File in Client**, trong menu **Editor Options** của SQL editor, chạy toàn bộ text của query tab bằng chính client của connection. Với `psql`, bạn dùng được `\copy`, `\echo` và các lệnh chỉ client mới hiểu. Ở **Confirm Writes**, nó hỏi một lần cho cả file.

<asset-slot id="blog-tablepro-0-92-4"></asset-slot>

- **Open SSH Shell** trong session menu mở shell trên SSH server mà bạn dùng để tạo tunnel, không phải đăng nhập lần hai.
- **Open in Command-Line Client** mở được MongoDB, ClickHouse và SQL Server bằng client riêng của chúng. Connection đi qua SSH tunnel cũng mở được, trừ ClickHouse và MongoDB có nhiều host.

Chi tiết ở trang [Terminal](https://docs.tablepro.app/linux/terminal) trong docs.

## Quyền truy cập file của DuckDB trên Linux {#duckdb}

Connection DuckDB thêm từ 0.2 chỉ truy cập được database của chính nó. Muốn đọc hay ghi file CSV, Parquet, bật **Allow File Access** ở mục **Database file**, hoặc chọn **Allow File Access…** ngay trên câu lệnh bị chặn.

Khi bạn bật tùy chọn này, view và trigger trong database cũng có thể đọc và ghi file trên máy bạn. Chỉ bật cho database bạn tin. Connection lưu từ trước 0.2 vẫn giữ quyền truy cập file như cũ.

## Thêm gì nữa

- Thông báo lỗi cho biết thao tác nào thất bại, có nút sửa khi sửa được, còn mã lỗi và SQLSTATE nằm trong **Show Details**.
- **Show All Tables** liệt kê **Name**, **Kind**, **Rows**, **Size**, thêm **Indexes** và **Comment** với database có các thông tin đó.

## Các lỗi đã sửa

- Bấm ra ngoài editor của cell JSON, ngày giờ, binary hay SVG làm mất những gì bạn vừa gõ.
- Giá trị chọn cho cell `timestamptz` bị lưu theo time zone của session trên server, không theo time zone lúc chọn.
- DDL của bảng PostgreSQL mất tên constraint và foreign key, còn check `NOT VALID` làm restore lỗi.
- Assistant cắt mất câu lệnh dài khi xin bạn duyệt, và `Return` chạy luôn câu lệnh phá dữ liệu.
- Đăng nhập Oracle 11.2.0.1 lỗi ORA-01017 dù đúng password.

Còn 26 lỗi khác đã được sửa trên Mac, xem trong changelog. Trên Linux:

- Client trong terminal bị từ chối ở **Verify full** trên host local lại báo tên server khác với host.
- **Open in Command-Line Client** mở database `test` với connection MongoDB không ghi tên database.
- **Open in Command-Line Client** đăng nhập ClickHouse bằng username đã bị cắt khoảng trắng hai đầu.
- Trong terminal tab, **Reopen** để focus bàn phím lại trên một nút bị ẩn khi shell không khởi động lại được.

## Bảo mật

TablePro cho Linux 0.2.0 sửa các lỗi sau:

- MCP client truy cập được file hoặc đổi setting của DuckDB qua những câu lệnh mà bước kiểm tra an toàn coi là vô hại.
- MCP client chạy được lệnh ghi hoặc truy cập file trên SQL Server, MySQL, DuckDB hay ClickHouse bằng SQL mà bước kiểm tra đọc sai.
- Safe Mode của Redis không hỏi lại khi drop search index, `REPLICAOF`, `CLUSTER RESET` hay tên lệnh chứa byte NUL.
- Mở một file DuckDB có thể chạy macro của nó thay cho hàm có sẵn, và view của nó ghi log ra file bất kỳ.
- View và trigger trong file DuckDB đọc ghi được file khác khi bạn xem hay lưu bảng của nó.
- Import file SQL vào database DuckDB có thể ghi ra file khác trên máy.
- Một SSH jump host được import có thể khiến `ssh` đăng nhập vào server khác và chạy lệnh ở đó.

## Cập nhật

Trên Mac, TablePro tự cập nhật, hoặc chọn **TablePro > Check for Updates…**, hoặc tải ở [tablepro.app](https://tablepro.app/download). Driver từ plugin registry, như Oracle, cập nhật cùng app. Trên Linux, cập nhật bằng package manager (`apt`, `dnf`) hoặc `flatpak update`.
