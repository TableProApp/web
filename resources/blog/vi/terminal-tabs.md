---
slug: terminal-tabs
title: "Terminal mới của TablePro dùng libghostty"
description: "Lõi terminal của Ghostty, chạy trong một tab cạnh các bảng. Vào server, gõ lệnh psql, chạy file .sql mà không cần mở app khác."
date: 2027-01-01
kind: news
author: Ngô Quốc Đạt
tags: [ssh, postgresql, mysql, sql-editor]
---

Có những việc query không làm được, như bật lại một database đã tắt. Lúc đó bạn cần terminal, tức là chỗ để gõ lệnh cho máy chạy.

Từ bản 0.93, TablePro trên Mac mở terminal thành một tab. Nó dùng [libghostty](https://ghostty.org/docs/about), phần lõi của Ghostty, một app terminal mã nguồn mở. Terminal mặc định tắt, cách bật ở [cuối bài](#turn-on).

## libghostty làm gì {#libghostty}

<asset-slot id="blog-terminal-tabs-6"></asset-slot>

Một chương trình như `psql` không chỉ trả về chữ. Nó còn gửi kèm các mã để đổi màu và dời con trỏ. libghostty đọc các mã đó và nhớ màn hình đang hiện gì.

Đây là phần khó của một terminal, và nhóm làm Ghostty đã làm xong rồi. TablePro lo phần còn lại: vẽ màn hình ra, đăng nhập sẵn và đưa bạn vào server.

## Vào server khi database tắt {#database-down}

<asset-slot id="blog-terminal-tabs-1"></asset-slot>

Database thường chạy trên một máy khác, gọi là server. Database tắt thì server vẫn chạy, nên bạn vẫn vào sửa được.

<asset-slot id="blog-terminal-tabs-2"></asset-slot>

Bạn bấm **Open SSH Shell** ngay dưới thông báo lỗi để vào server. SSH là cách đăng nhập vào server từ xa. TablePro dùng thông tin SSH đã lưu trong connection, nên bạn không phải nhập lại. Sửa xong, bấm **Try Again**.

Không thấy nút này thì bạn chưa bật terminal, hoặc connection không dùng [SSH](https://docs.tablepro.app/mac/ssh). Còn nếu bạn không rành lệnh trên server, hãy báo người quản lý nó trước khi xóa gì.

## Gõ lệnh psql, khỏi đăng nhập {#psql}

<asset-slot id="blog-terminal-tabs-3"></asset-slot>

`psql` là chương trình gõ lệnh của PostgreSQL. Các bài hướng dẫn hay dùng nó, ví dụ gõ `\dt` để xem có những bảng nào. Lệnh này không phải SQL, nên gõ vào chỗ viết query sẽ báo lỗi.

Bạn chọn **Database > Open in psql** là gõ được ngay. MySQL, SQLite, Redis và MongoDB cũng có chương trình riêng, ví dụ với MySQL thì menu là **Open in mysql**. Máy chưa cài thì TablePro báo bạn cần cài gì.

## Chạy file .sql có lệnh psql {#scripts}

<asset-slot id="blog-terminal-tabs-4"></asset-slot>

Ai đó gửi bạn một file `.sql`, chạy thì báo lỗi. Nếu trong file có dòng bắt đầu bằng dấu `\`, file đó cần chạy bằng `psql`.

Bạn mở file rồi chọn **Query > Run File in psql**. File trong hình tìm các món sắp hết hàng, rồi lưu bảng `products` thành file CSV để mở bằng Excel.

## Bật terminal {#turn-on}

<asset-slot id="blog-terminal-tabs-5"></asset-slot>

Bạn vào **Settings > Plugins**, bật **Terminal** ở mục **Modules**.

Hai điều nên biết trước khi gõ:

- Lệnh chạy ngay khi bạn nhấn Enter. TablePro không hỏi lại từng lệnh.
- Connection đang để Read-Only (chỉ xem) không mở được `psql` hay terminal trên server.

Terminal trên Linux và Windows cũng dùng libghostty, chỉ chưa có nút **Open SSH Shell** dưới thông báo lỗi. Phần còn lại nằm trong [docs](https://docs.tablepro.app/mac/terminal) (tiếng Anh).
