---
slug: terminal-tabs
title: "Database chết, sửa luôn trong TablePro"
description: "Mở shell trên server khi PostgreSQL chết, mở psql đã đăng nhập sẵn, chạy script có \\copy. Tất cả nằm trong tab, ngay cạnh các bảng."
date: 2027-01-02
kind: news
author: Ngô Quốc Đạt
tags: [ssh, postgresql, mysql, sql-editor]
---

Mình làm đầy ổ đĩa của một server test cho tới khi PostgreSQL chết hẳn. Rồi mình sửa nó ngay trong cửa sổ TablePro vừa báo không kết nối được.

<asset-slot id="blog-terminal-tabs-1"></asset-slot>

Terminal có từ TablePro 0.93. Nó dành cho ba lúc mà query editor không giúp được gì: database chết, bạn cần `psql`, hoặc script của bạn cần `psql`.

## Khi database chết {#database-down}

Nếu connection đi qua SSH, cửa sổ báo lỗi sẽ có nút **Open SSH Shell**. TablePro đăng nhập vào server y như lúc kết nối, nên bạn khỏi phải nhớ host hay đi tìm key.

Server của mình cần bốn lệnh:

```bash
df -h /data              # đầy 100%
ls -lh /data/backups     # thủ phạm đây
sudo rm /data/backups/shop-2026-12-30.dump
sudo pg_ctlcluster 17 main start
```

Xong mình bấm **Try Again** ngay phía trên shell. Các bảng hiện lại, còn shell chuyển sang một tab riêng.

Lúc mọi thứ vẫn chạy bình thường, shell này nằm ở **Database > Open SSH Shell**. Nó dùng luôn kết nối SSH mà tunnel đang mở, nên không phải đăng nhập lần hai.

<asset-slot id="blog-terminal-tabs-2"></asset-slot>

## psql đã đăng nhập sẵn {#psql}

**Database > Open in psql** mở `psql` vào đúng database bạn đang xem. Với server test của mình, TablePro đã chạy lệnh này:

```bash
psql --host=localhost --port=62599 --username=shop_app --dbname=shop
```

62599 là đầu tunnel phía máy mình. Lệnh không có password, vì ai dùng chung máy cũng đọc được command line bằng `ps`. Password nằm trong một file chỉ tài khoản của bạn mở được, và file bị xóa khi `psql` thoát.

<asset-slot id="blog-terminal-tabs-3"></asset-slot>

`\crosstabview` xoay các status thành cột, còn `\gx` in một order theo chiều dọc, mỗi field một dòng. Đây là lệnh của `psql` chứ không phải SQL, nên query editor có gửi lên server cũng không chạy.

MySQL, MariaDB, SQLite, Redis, MongoDB, ClickHouse, SQL Server và Oracle cũng mở bằng client riêng. Bạn cài client, TablePro tự tìm. Thiếu client nào thì app báo tên client đó.

## Script chỉ chạy được trong psql {#scripts}

`\copy` cũng vậy. Nó lưu kết quả query thành file trên máy bạn:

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

Mở script trong query tab rồi chọn **Query > Run File in psql**. Output vẫn còn đó sau khi `psql` thoát, bấm **Run Again** để chạy lại.

<asset-slot id="blog-terminal-tabs-4"></asset-slot>

Nhớ giữ dòng đầu. Không có `ON_ERROR_STOP` thì gặp lỗi `psql` vẫn chạy tiếp, và vẫn thoát với code 0.

## Đây là terminal thứ hai {#second-terminal}

Bản đầu ra tháng 4/2026, một tháng sau mình gỡ. Nó nhận nhầm phím, và [không tìm thấy `psql`](https://github.com/TableProApp/TablePro/issues/1393) trên máy một bạn dùng fish với `libpq` của Homebrew. Gỡ xong thì [có người hỏi terminal đâu rồi](https://github.com/TableProApp/TablePro/issues/1729), vì mình quên xóa nó trên website.

Bản mới hỏi thẳng login shell của bạn để lấy `PATH`, nên bạn gõ được lệnh nào thì nó tìm thấy lệnh đó. Phần màn hình dựa trên [libghostty-vt](https://github.com/ghostty-org/ghostty), phần của Ghostty lo việc theo dõi terminal đang hiện gì.

## Trước khi bật {#before}

- Terminal mặc định tắt. Bật **Terminal** ở **Settings > Plugins**, mục **Modules**.
- Safe Mode chỉ hỏi một lần lúc mở client. Sau đó nó không thấy bạn gõ gì.
- Connection Read-Only không mở được client hay shell trên server.
- Đóng tab khi `psql` đang chờ bạn gõ thì transaction đang mở sẽ mất mà không hỏi lại.
- ClickHouse và MongoDB replica set đi qua tunnel thì không mở được bằng client.
- Thoát app rồi mở lại thì tab terminal không quay lại.
- Linux và Windows cũng có terminal tab. Nút trong cửa sổ báo lỗi thì chỉ bản Mac có.

Phím tắt và các chi tiết khác nằm trong [docs](https://docs.tablepro.app/mac/terminal).
