---
title: Chính sách quyền riêng tư
description: Dữ liệu TablePro thu thập, mục đích, bên nhận, thời gian lưu giữ và quyền lựa chọn của bạn.
updatedAt: "2027-01-01"
---

Chính sách này áp dụng cho TablePro trên Mac, Windows, Linux, iPhone và iPad; tablepro.app; docs.tablepro.app; cùng dịch vụ tài khoản, mua hàng, hỗ trợ và newsletter. [Danh mục kỹ thuật](https://docs.tablepro.app/account/privacy) liệt kê trường dữ liệu, endpoint và cách kiểm soát. Mã nguồn ứng dụng nằm trong [repository công khai]({github}). Tài khoản TablePro cũng là tài khoản cho OSMates, nên chính sách này bao gồm những gì OSMates gửi tới tài khoản và việc mua OSMates. [Chính sách quyền riêng tư của OSMates](https://osmates.com/privacy) áp dụng cho ứng dụng và website của OSMates.

## Tóm tắt {#summary}

Query và kết quả thông thường đi giữa thiết bị và database của bạn. Dữ liệu sử dụng không chứa SQL, hàng dữ liệu hay thông tin xác thực. Nội dung bạn chủ động sync qua TablePro Sync hoặc đăng lên Team Library thì khác: nội dung đó được lưu trên máy chủ của chúng tôi, hoặc máy chủ của tổ chức bạn nếu bạn dùng máy chủ đó. Nội dung của TablePro Sync được gửi lên đó ở dạng mã hóa đầu cuối, và chúng tôi không đọc được; chúng tôi vẫn thấy metadata, như bạn sync bao nhiêu mục mỗi loại, kích thước gần đúng của chúng và khi nào chúng thay đổi. Nội dung của Team Library vẫn đọc được với chúng tôi, trừ mật khẩu, vốn được gửi ở dạng mã hóa đầu cuối. [Link chia sẻ](#shared-links) cũng được lưu trên máy chủ của chúng tôi: chúng tôi đọc được nội dung, và bất kỳ ai có link đều mở được, kèm mật khẩu nếu bạn đặt. Nội dung bạn gửi hỗ trợ hoặc chia sẻ với AI và công cụ ngoài sẽ đến những bên nhận đó.

Dữ liệu sử dụng trên Mac, Windows và Linux được bật mặc định, có công tắc tắt. Các bản Windows đến 0.1.1 không gửi dữ liệu sử dụng. Ứng dụng iPhone và iPad đã phát hành chỉ gửi báo cáo sau khi bạn đồng ý. Analytics gửi trực tiếp từ ứng dụng có thể liên kết với tài khoản và giao dịch. Tắt công tắc không dừng lưu lượng tài khoản hay analytics từ máy chủ.

Website dùng analytics và tải Crisp trên mọi trang. Cookie Google Analytics cần lựa chọn của bạn. Newsletter đo lượt mở và nhấp. Xóa tài khoản vẫn để lại một số bản ghi, gồm dữ liệu tại PostHog và Crisp. Đọc [thời gian lưu giữ](#retention) và [quyền của bạn](#rights) trước khi chọn. [Bên kiểm soát](#controller) tiếp nhận yêu cầu quyền riêng tư, kể cả khi bạn không có tài khoản.

Một tài khoản TablePro dùng cho cả TablePro và OSMates. Dữ liệu tài khoản của hai sản phẩm nằm trong một database, sự kiện máy chủ ghi rõ sản phẩm, và việc xuất dữ liệu hay xóa tài khoản áp dụng cho cả hai. Xem [một tài khoản cho cả hai sản phẩm](#osmates).

<span id="contact"></span>

## Bên chịu trách nhiệm {#controller}

{publisherName}, lập trình viên cá nhân tại {publisherCountry}, là bên kiểm soát dữ liệu cá nhân mô tả ở đây. Liên hệ [{email}](mailto:{email}). Chúng tôi không có cán bộ bảo vệ dữ liệu. Với nhóm, chúng tôi kiểm soát bản ghi tài khoản, lời mời và dịch vụ. Nội dung Team Library được xử lý theo chỉ dẫn của nhóm; nhóm quyết định nội dung đăng và người được truy cập. {publisherName} cũng làm OSMates và là bên kiểm soát dữ liệu của OSMates trong tài khoản TablePro. Với báo cáo từ các máy Mac của một nhóm OSMates, nhóm là bên kiểm soát và chúng tôi là bên xử lý cho nhóm, như mục [Báo cáo từ Mac gửi nhóm OSMates](#osmates-team-macs) mô tả.

<span id="lawful-basis"></span>

## Dữ liệu và mục đích sử dụng {#data-use}

Với EEA và Anh, cơ sở pháp lý được nêu theo mục đích: hợp đồng (Điều 6(1)(b)), lợi ích chính đáng (6(1)(f)), sự đồng ý (6(1)(a)) hoặc nghĩa vụ pháp lý (6(1)(c)). Chúng tôi không đưa ra quyết định tự động có tác động pháp lý hoặc tác động đáng kể tương tự.

<span id="mac-account"></span>

### Tài khoản và thiết bị {#account}

Việc dùng miễn phí trên máy không yêu cầu tài khoản. Dịch vụ tài khoản cần email của bạn. Chúng tôi lưu tên, ngôn ngữ, phương thức đăng nhập, license, đơn hàng, thiết bị, vai trò và seat trong nhóm. Đăng ký thiết bị Mac, Windows và Linux gửi mã máy, tên thiết bị, nền tảng và phiên bản ứng dụng/hệ điều hành. Tên thiết bị có thể chứa tên bạn. Đây là luồng riêng với dữ liệu sử dụng. Mục đích và cơ sở là cung cấp tài khoản và gói theo hợp đồng.

Đăng nhập dùng link và mã qua email, passkey, hoặc Apple, GitHub hay Google. Bản ghi passkey gồm khóa công khai, tên, trạng thái sync và ngày dùng. Nhà cung cấp danh tính gửi ID và email đã xác minh; Apple có thể gửi thêm tên. Token Apple được mã hóa và thu hồi khi bạn bỏ liên kết hoặc xóa tài khoản. Chúng tôi ghi thay đổi tài khoản kèm IP và user agent. Lợi ích chính đáng là bảo vệ tài khoản và điều tra lạm dụng.

[Cổng tài khoản]({account}) cho phép sửa hồ sơ và cách đăng nhập, quản lý thiết bị, xuất dữ liệu JSON và xóa tài khoản. Bạn chưa thể xóa khi sở hữu nhóm còn thành viên khác. Xuất dữ liệu và xóa tài khoản áp dụng cho cả TablePro và OSMates: bản xuất gắn sản phẩm cho từng license, thiết bị và seat, và trước khi xóa, cổng tài khoản nêu từng sản phẩm tài khoản đang có. Việc xóa hủy mọi subscription đang hoạt động của cả hai sản phẩm, không hoàn tiền. [Thời gian lưu giữ](#retention) giải thích phần còn lại.

### Một tài khoản cho TablePro và OSMates {#osmates}

Tài khoản TablePro là một tài khoản duy nhất cho TablePro và OSMates, trên cùng máy chủ. Dữ liệu tài khoản của hai sản phẩm nằm trong một database. Hồ sơ, phương thức đăng nhập và tư cách thành viên nhóm dùng chung cho cả hai; license, đơn hàng, thiết bị và seat thì mỗi thứ thuộc một sản phẩm, và seat ở sản phẩm này không phải seat ở sản phẩm kia. Team Library, Pro cho học sinh, sinh viên và giáo viên, và newsletter chỉ có ở TablePro.

Đăng nhập trong OSMates sẽ đăng ký máy Mac như mô tả ở [tài khoản](#account), với mã định danh suy ra từ UUID phần cứng của máy, không bao giờ là chính UUID đó. Sau đó máy Mac nhận các license OSMates của nó dưới dạng quyền sử dụng có chữ ký. Máy Mac không có internet kích hoạt bằng tệp kích hoạt tạo cho mã định danh của máy, chứa ID tài khoản của bạn và các license của máy; chúng tôi lưu bản ghi cho từng tệp. AWS KMS ký quyền sử dụng và tệp kích hoạt của OSMates, nên nhận nội dung của chúng.

Các tài khoản từ dịch vụ tài khoản trước đây của OSMates tại account.osmates.com chuyển vào tài khoản TablePro theo các quy tắc sau. Tài khoản có email trùng với email của một tài khoản TablePro sẽ được gộp vào tài khoản đó khi cả hai địa chỉ đều đã xác minh. Tài khoản không trùng với tài khoản nào được chuyển thành một tài khoản riêng. Nếu chỉ trùng một địa chỉ chưa xác minh hoặc một cách đăng nhập đã liên kết, chúng tôi gộp thủ công tài khoản vào tài khoản đó hoặc không chuyển nó; tài khoản không được chuyển sẽ bị xóa cùng cơ sở dữ liệu cũ. Chúng tôi giữ ID tài khoản cũ liên kết với tài khoản để tìm khi hỗ trợ, kể cả từ tệp kích hoạt cấp trước khi chuyển. Passkey tạo cho osmates.com không được chuyển; hãy tạo passkey mới trong cổng tài khoản. Việc chuyển và gộp tài khoản dựa trên lợi ích chính đáng của chúng tôi là giữ mỗi người một tài khoản, cùng license và thiết bị của họ; bạn có thể phản đối qua [quyền của bạn](#rights).

### Báo cáo từ Mac gửi nhóm OSMates {#osmates-team-macs}

Chủ sở hữu và admin của một nhóm OSMates có thể bật báo cáo hằng ngày từ các máy Mac của nhóm. Một máy Mac chỉ gửi báo cáo khi chạy ứng dụng OSMates chính thức, đăng nhập bằng tài khoản có seat trong nhóm đó, hồ sơ cấu hình của tổ chức chỉ định nhóm trên máy Mac đó, và chủ sở hữu hoặc admin đã duyệt máy Mac đó trên trang Macs của nhóm trong cổng tài khoản. Trước đó máy Mac chỉ gửi yêu cầu, và nhóm thấy tên thiết bị cùng tên hoặc email của thành viên.

Một báo cáo gồm phiên bản, kênh và edition của ứng dụng; model, phiên bản macOS, bộ nhớ, dung lượng trống của máy Mac và việc khóa đăng nhập có nằm trong Secure Enclave hay không; từng thiết lập được quản lý đang áp dụng, theo tên kèm hash SHA-256 của giá trị; ngày và kết quả của lần export audit hằng ngày gần nhất; số máy ảo tạm thời; và, với tối đa 256 máy ảo khác, một ID không thể đọc ngược, hệ điều hành và phiên bản, nguồn tạo, thiết lập mạng, chia sẻ thư mục, clipboard và sandbox, cùng số CPU, bộ nhớ và dung lượng đĩa. Báo cáo không có tên máy ảo, tên thiết bị, đường dẫn file, nội dung bên trong máy ảo hay thông tin sử dụng. [Danh sách của OSMates](https://osmates.com/privacy/macs) nêu từng trường.

Với các báo cáo này, nhóm quyết định thu thập gì và để làm gì, nên nhóm là bên kiểm soát và chúng tôi là bên xử lý. Chúng tôi lưu báo cáo trên máy chủ OVH, hiển thị cho chủ sở hữu và admin của nhóm theo chỉ dẫn của nhóm và không dùng vào việc gì khác. Báo cáo không bao giờ đến PostHog hay Crisp, không bao giờ được gửi qua email và không nằm trong bản export tài khoản, vì đó là bản ghi của nhóm. Sự kiện audit của nhóm ghi lại lúc một máy Mac gửi yêu cầu, được duyệt hoặc rời nhóm, không kèm báo cáo. [Thời gian lưu giữ](#retention) cho biết khi nào báo cáo bị xóa.

### Mua hàng {#purchases}

{merchant} (Polar Software, Inc.) là merchant of record và bên bán lại. Họ thu tên, email, địa chỉ thanh toán và thông tin trả tiền theo điều khoản riêng. Họ xử lý thanh toán, thuế, biên nhận và tranh chấp. Chúng tôi không nhận đầy đủ thông tin thẻ. {merchant} bán cả TablePro và OSMates. Họ giữ một bản ghi khách hàng cho mỗi tài khoản, và một cho mỗi nhóm, dùng cho cả hai sản phẩm, và cổng khách hàng của họ hiển thị đơn hàng của cả hai.

Chúng tôi gửi mặt hàng, ngôn ngữ, nguồn truy cập và IP để checkout, tính thuế và chọn tiền tệ. Chúng tôi nhận thông tin người mua/thanh toán, số tiền, ID đơn hàng/subscription, gia hạn, hủy và hoàn tiền. Đơn hàng giữ email, quốc gia thanh toán, số tiền và nguồn truy cập. Mua khi chưa đăng nhập tạo tài khoản chưa xác minh cho email đó nếu chưa có. Lý do hủy và bình luận đến {merchant} và được lưu với subscription. Xử lý thực hiện hợp đồng mua hàng; bản ghi thuế/kế toán đáp ứng nghĩa vụ pháp lý. Thiếu thông tin bắt buộc thì checkout không hoàn tất. Quản lý thanh toán ở [cổng {merchant}]({portal}); xem [điều khoản](/vi/terms) và [hoàn tiền](/vi/refund-policy). Mua OSMates cần tài khoản đã đăng nhập; [điều khoản](https://osmates.com/terms) và [chính sách hoàn tiền](https://osmates.com/refund) của OSMates áp dụng cho các giao dịch này.

### Pro cho học sinh, sinh viên và giáo viên {#education}

Khi bạn đăng ký nhận Pro cho học sinh, sinh viên và giáo viên, chúng tôi hỏi nhóm tuổi của bạn (dưới 13, 13 đến 15, 16 đến 17, hoặc từ 18 trở lên) và, nếu bạn dưới 18 tuổi, cha mẹ hoặc người giám hộ có đồng ý không. Chúng tôi lưu nhóm tuổi và câu trả lời đó, không bao giờ lưu ngày sinh, và từ chối người dưới 13 tuổi. Chúng tôi đối chiếu email của tài khoản với một danh sách công khai các tên miền của trường, gửi mã xác nhận tới email đó, và ghi trên License tên miền của trường đã đủ điều kiện. PostHog nhận tên miền đó, không bao giờ nhận địa chỉ email của bạn.

Nếu không thể kiểm tra địa chỉ của bạn theo cách đó, bạn có thể gửi giấy tờ do trường cấp khi từ 16 tuổi trở lên. Chúng tôi lưu vai trò (học sinh/sinh viên hoặc giáo viên), họ tên đầy đủ, tên và website của trường, mã số học sinh/sinh viên chỉ dưới dạng hash có khóa không thể đọc ngược, giấy tờ hoặc link tới trang giới thiệu bạn trên website của trường, quốc gia mà Cloudflare ghi nhận cho yêu cầu, cùng thời điểm và phiên bản nội dung đồng ý của bạn. Theo yêu cầu của bạn, chúng tôi dùng các thông tin này để xét bạn có đủ điều kiện không trước khi cấp License; cơ sở là các bước bạn yêu cầu trước khi giao kết hợp đồng (Điều 6(1)(b)), và bạn cũng đồng ý trong biểu mẫu. Chúng tôi so sánh fingerprint của giấy tờ và hash mã số học sinh/sinh viên với hồ sơ của các tài khoản khác để ngăn lạm dụng.

File chờ trong một bucket Cloudflare R2 riêng, không được backup, cho đến khi chúng tôi quyết định, và bị xóa khi có quyết định, hoặc sau 14 ngày nếu chưa ai xem xét. File không bao giờ đi vào database, log, email hay backup của chúng tôi. Vui lòng không gửi thẻ căn cước, hộ chiếu hay thẻ ngân hàng; nếu nhận được, chúng tôi sẽ từ chối và xóa ngay. Mục [thời gian lưu giữ](#retention) nêu thời hạn giữ bản ghi quyết định.

### Nhóm và nội dung chia sẻ {#library}

Người mời cung cấp email, vai trò và lựa chọn seat. Chủ sở hữu và admin thấy tên/email thành viên, lời mời và thay đổi trong nhóm, gồm địa chỉ được mời, nhưng không thấy IP hay trình duyệt trong audit log. Thành viên thấy nhóm, gói, số seat và vai trò của mình. Chúng tôi dùng các bản ghi để cung cấp dịch vụ nhóm theo hợp đồng.

Trên Mac và Windows, đăng lên Team Library gửi cài đặt connection và query đã lưu đến máy chủ cho thành viên có quyền. Cài đặt gồm host, port, database, username, tùy chọn SSH/SSL, lệnh khởi động, Tunnel Command và AI. Query gồm tên, SQL, từ khóa và thư mục. Chúng tôi đọc được các thông tin này. Mật khẩu connection, mật khẩu SSH và bí mật TOTP được gửi ở dạng mã hóa đầu cuối bằng key của nhóm; key này đến với một thành viên khi chủ sở hữu hoặc admin xác nhận thành viên đó. Chúng tôi lưu chúng dưới dạng ciphertext. Chúng chỉ được gửi khi nhóm đang bật sync mật khẩu, và tắt tùy chọn đó sẽ xóa các mật khẩu đã lưu của nhóm khỏi máy chủ của chúng tôi. Passphrase của key vẫn nằm trên máy tính của bạn. Bí mật gõ vào SQL hay văn bản tự do khác không được loại bỏ và vẫn đọc được. Thư viện hiển thị người sửa cuối. Thành viên cũng thấy key của thành viên khác thay đổi khi nào và ai đã xác nhận ai. Rời nhóm không tự xóa nội dung chung. Xem [thời điểm xóa](#retention). Team Catalog ghi file vào thư mục chia sẻ bạn chọn.

### Link chia sẻ {#shared-links}

Link chia sẻ đưa một query hoặc một kết quả lên máy chủ của chúng tôi. Bất kỳ ai có link, và mật khẩu nếu bạn đặt, đều mở được mà không cần tài khoản. Chúng tôi lưu tiêu đề, ghi chú, loại database, SQL và ngày hết hạn bạn chọn, cùng các hàng và tên cột của kết quả. SQL vẫn được lưu khi bạn bật **Ẩn SQL (Hide SQL)**. Cột được loại bỏ hoặc che ngay trên máy tính của bạn: giá trị của cột đã bỏ không bao giờ đến chúng tôi, còn giá trị của cột đã che chỉ đến ở dạng sau khi che. Nội dung của link không được mã hóa đầu cuối, và chúng tôi đọc được. Mật khẩu được lưu dưới dạng hash.

Chúng tôi đếm số lần link được mở và lưu thời điểm xem gần nhất, không lưu bản ghi theo từng người xem. Log máy chủ vẫn ghi địa chỉ IP, user agent và trang của mỗi yêu cầu, như trên các [website](#website) của chúng tôi. Mục đích và cơ sở là cung cấp link bạn tạo theo hợp đồng.

**Report this link** gửi cho chúng tôi lý do của bạn, kèm chi tiết và email liên hệ nếu bạn cung cấp. Chúng tôi lưu các thông tin này để xem xét link, cùng một hash có khóa của địa chỉ IP thay cho chính địa chỉ đó. Form này tải Cloudflare Turnstile. Lợi ích chính đáng của chúng tôi là chống lạm dụng. Xem [thời điểm xóa](#retention).

### TablePro Sync {#sync}

TablePro Sync tắt cho đến khi bạn chọn bật trong ứng dụng Mac hoặc Windows, và cần Pro, một seat Team hoặc một seat trên máy chủ của tổ chức bạn. Nó gửi những gì bạn sync đến máy chủ của chúng tôi, hoặc đến máy chủ của tổ chức bạn nếu bạn đã đăng nhập vào máy chủ đó. Tổ chức đó vận hành máy chủ của mình và quyết định dữ liệu được giữ ở đó bao lâu; mục này nói về máy chủ của chúng tôi.

Nó sync connection, nhóm và tag, project, SSH profile và credential profile, query đã lưu cùng thư mục của chúng, mục yêu thích, thư mục bảng, cài đặt và lịch sử query. Connection bạn đánh dấu Local only nằm lại trên thiết bị. Mật khẩu được sync trừ khi bạn tắt tùy chọn này: mật khẩu connection, SSH và credential profile, passphrase của key và bí mật TOTP.

Mọi thứ TablePro Sync đồng bộ đều được mã hóa đầu cuối trên thiết bị của bạn, bằng các key do những thiết bị bạn đã duyệt nắm giữ và recovery key của bạn khôi phục được: connection cùng host, username và đường dẫn file, profile, query đã lưu cùng SQL của chúng, cài đặt, mục yêu thích, mật khẩu và các bí mật khác, và lịch sử query. Chúng tôi lưu chúng dưới dạng ciphertext với ID không gọi tên thứ gì, và chúng tôi không đọc được. Các bản beta trước 0.89.0-beta.6 gửi những mục này, trừ mật khẩu và lịch sử, ở dạng đọc được; chúng tôi đã xóa các bản sao đó khỏi máy chủ, và [bản sao lưu](#retention) vẫn có thể còn giữ chúng. Để vận hành dịch vụ, chúng tôi vẫn thấy những thông tin sau. Ai và khi nào: tài khoản của bạn, nhóm và vai trò; các thiết bị của bạn cùng tên, nền tảng và phiên bản ứng dụng; thời điểm và địa chỉ IP của mỗi lần sync; các yêu cầu duyệt thiết bị cùng nền tảng và thời điểm, các lần đặt lại key đang chờ và việc hủy chúng; một dấu vân tay key gắn mỗi yêu cầu với một thiết bị; và tài khoản, thiết bị nào đã thay đổi từng bản ghi gần nhất. Key: khóa công khai của bạn và thời điểm chúng thay đổi, chẳng hạn khi bạn gỡ một thiết bị, khôi phục tài khoản, thay recovery key hoặc đặt lại key; mỗi phiên bản key của bạn giữ lại những thiết bị nào; và trong một nhóm, ai đã xác nhận ai và khi nào, ai đã thay từng key của nhóm. Hình dạng dữ liệu của bạn: loại của từng mục, tức là bạn có bao nhiêu mục mỗi loại và mỗi mục thay đổi khi nào; mục nào chứa loại bí mật nào, chẳng hạn connection nào có mật khẩu, và mỗi bí mật thuộc mục nào; phiên bản key và kích thước gần đúng của từng mục, bí mật và mục lịch sử; và bạn có bao nhiêu mục lịch sử, kích thước của chúng và thời điểm chúng được gửi. ID của mục lịch sử là ngẫu nhiên và được gửi theo lô, nên không cho thấy bạn chạy query khi nào. Một phiên đã đăng nhập nhưng chưa được duyệt có thể đọc cùng các thông tin key đó. Log máy chủ ghi IP và user agent của mỗi yêu cầu, và các thao tác chính như duyệt thiết bị hay đặt lại key được ghi kèm IP và user agent đó trong audit event của tài khoản bạn.

Mục đích và cơ sở là cung cấp dịch vụ sync bạn chọn theo hợp đồng. Dữ liệu đã sync được giữ đến khi bạn xóa, đặt lại key hoặc xóa tài khoản, kể cả sau khi gói của bạn kết thúc; xem [lưu giữ](#retention). Bản xuất dữ liệu tài khoản trong cổng không gồm dữ liệu đã sync; thiết bị của bạn giữ dữ liệu đó.

### Analytics ứng dụng và dịch vụ {#analytics}

Lợi ích chính đáng của chúng tôi là hiểu cách sử dụng, sửa lỗi và đo giao dịch. Mac, Windows và Linux gửi dữ liệu mô tả ở [Ứng dụng](#apps). Máy chủ cũng gửi PostHog sự kiện đăng nhập, mua hàng, thiết bị và nhóm, với ID tài khoản nhưng không có tên/email. ID nối hoạt động ứng dụng với dịch vụ. Các sự kiện máy chủ gồm cả TablePro và OSMates: mỗi sự kiện về một sản phẩm ghi rõ sản phẩm đó, và tài khoản dùng cả hai là một người trong PostHog. Công tắc chỉ dừng sự kiện sử dụng từ ứng dụng; không dừng yêu cầu tài khoản bắt buộc hay sự kiện máy chủ. Dùng [quyền của bạn](#rights) để phản đối hoặc yêu cầu xóa.

### Newsletter và email {#newsletter}

Amazon SES gửi mã đăng nhập, lời mời, thông báo tài khoản và newsletter. Email đăng nhập, tài khoản và license dùng cho cả TablePro và OSMates; newsletter chỉ của TablePro. Email dịch vụ thực hiện dịch vụ bạn yêu cầu. Đăng ký newsletter mới cần xác nhận và dựa trên sự đồng ý. Chúng tôi lưu email, ngôn ngữ, ngày đăng ký/xác nhận, IP, user agent, trang đăng ký và phiên bản nội dung đồng ý.

Mỗi newsletter đo lượt mở và nhấp của mọi người nhận qua ảnh và `links.news.tablepro.app`. Amazon SES nhận thời gian, link nhấp, IP và user agent, rồi gửi về máy chủ để đếm. Chặn ảnh dừng đo mở, không dừng đo nhấp. Link hủy đăng ký và link email không được theo dõi. Không có công tắc riêng cho việc đo. Hủy trong newsletter hoặc qua nút một lần nhấp của ứng dụng email để dừng nhận; không có email xác nhận sau đó. Đăng ký lại cần xác nhận. Email trả lại vĩnh viễn và báo spam dừng gửi tiếp. Yêu cầu xóa địa chỉ qua [liên hệ](#controller).

Danh sách máy chủ cũ chuyển mọi địa chỉ chưa hủy đăng ký sang, dù đã xác nhận hay chưa, gồm người mua, chủ license và người đăng ký beta. Địa chỉ đã hủy giữ nguyên; địa chỉ bị trả lại hoặc báo spam vào danh sách chặn gửi. [Thời gian lưu giữ](#retention) áp dụng cho các bản ghi này.

### Hỗ trợ {#support}

Tin nhắn, file đính kèm và chẩn đoán bạn gửi đến chúng tôi và dịch vụ hỗ trợ bạn dùng. Chúng có thể chứa dữ liệu database hoặc bí mật bạn thêm vào. Crisp nhận IP, thông tin trình duyệt và trang đã xem khi chat tải trên website và cổng tài khoản. Họ giữ IP nếu bạn bắt đầu trò chuyện. Chúng tôi cung cấp ngôn ngữ trang và, khi đăng nhập cổng, email/ID tài khoản. Trong cổng tài khoản, chat còn mang theo sản phẩm của trang, TablePro hoặc OSMates. Tải chat trên mọi trang phục vụ lợi ích chính đáng về hỗ trợ. Cuộc trò chuyện bạn bắt đầu dựa trên sự đồng ý.

## Ứng dụng của bạn {#apps}

| Ứng dụng và phiên bản | Dữ liệu sử dụng | Kiểm soát |
| --- | --- | --- |
| Mac 0.86.0, từ 0.86.0-beta.1 | Trực tiếp đến PostHog; bật mặc định | Cài đặt > Cài đặt chung > Quyền riêng tư (Settings > General > Privacy) |
| Windows đến 0.1.1 | Ứng dụng không gửi | Không cần |
| Windows sau 0.1.1 | Trực tiếp đến PostHog; bật mặc định | Settings > General > Privacy |
| Linux từ 0.1.0-beta.1 | Trực tiếp đến PostHog; bật mặc định | Preferences > General > Privacy |
| iPhone và iPad đã phát hành | Báo cáo qua máy chủ; tắt đến khi đồng ý | Cài đặt > Quyền riêng tư (Settings > Privacy) |

<span id="mac-local"></span>

### Dữ liệu trên thiết bị {#local-data}

Log cục bộ và tab mở nằm trên thiết bị. Danh sách connection và lịch sử query cũng vậy, trừ khi bạn bật [TablePro Sync](#sync), tính năng gửi chúng ở dạng mã hóa đầu cuối, hoặc chọn một tính năng chia sẻ. Lưu lượng database đến máy chủ bạn chọn. Mật khẩu dùng kho thông tin xác thực của nền tảng; TablePro Sync và Team Library cũng gửi mật khẩu, ở dạng mã hóa đầu cuối. Trên Mac, SSH key được tham chiếu tại vị trí trên đĩa. Analytics không chứa hostname, username, SQL, hàng hay thông tin xác thực. TablePro Sync, Team Library, [link chia sẻ](#shared-links), [tích hợp](#integrations) và hỗ trợ có các ngoại lệ mô tả ở đây.

### Mac {#mac-app}

Analytics trực tiếp và tài khoản sau đây bắt đầu từ 0.86.0, gồm 0.86.0-beta.1. Đăng nhập đăng ký Mac và tải gói của bạn. Token tài khoản nằm trong Keychain của Mac đó và không sync qua iCloud Keychain. License key hiện có được đổi thành đăng nhập rồi xóa trên máy.

#### Dữ liệu sử dụng trên Mac {#mac-usage-report}

Dữ liệu sử dụng bật mặc định; ứng dụng không hỏi trước sự kiện đầu tiên. Tắt **Chia sẻ dữ liệu sử dụng (Share usage data)** trong **Cài đặt > Cài đặt chung > Quyền riêng tư (Settings > General > Privacy)**. Khởi động khi tắt không chạy thư viện PostHog. Không gửi báo cáo crash tự động; crash reporter của PostHog bị tắt.

Sự kiện gồm dùng hằng ngày với loại/số connection mở, lần thử connection, kết nối thành công và query đầu tiên theo loại database, chặn tính năng trả phí và lý do, nhấp nâng cấp, cách đăng nhập/đăng xuất, hiển thị và trả lời lời mời mua license. PostHog thêm ngữ cảnh thiết bị, màn hình, mạng, session, ứng dụng và hệ thống. Họ nhận IP và suy ra vị trí gần đúng. Trước đăng nhập, sự kiện dùng ID ngẫu nhiên của bản cài, không tạo hồ sơ cá nhân. Sau đăng nhập dùng ID tài khoản, với hồ sơ chứa phiên bản ứng dụng/OS, kiến trúc, ngôn ngữ và vị trí suy ra. Đăng xuất tạo ID ngẫu nhiên mới. Xem [trường dữ liệu và endpoint](https://docs.tablepro.app/account/usage-data).

#### Cập nhật và plugin {#mac-updates}

Ứng dụng tải update feed và danh mục plugin từ GitHub qua updates.tablepro.app. File tải và số lượt tải plugin cũng đến GitHub. Yêu cầu mang IP và user agent. Tắt **Tự động kiểm tra cập nhật (Automatically check for updates)** trong **Cài đặt > Cài đặt chung > Cập nhật phần mềm (Settings > General > Software Update)** để dừng kiểm tra tự động. Danh mục plugin không có công tắc tắt. [Chi tiết kỹ thuật](https://docs.tablepro.app/account/usage-data#older-versions) gồm feed cũ của các bản trước.

#### Các bản Mac cũ {#mac-license}

Trước 0.86.0, dữ liệu sử dụng là báo cáo gửi máy chủ dưới cùng công tắc bật mặc định. Báo cáo chứa mã máy đã băm, thông tin hệ thống/ứng dụng, loại/số connection mở, trạng thái license và ngày thử/thành công đầu tiên. Cài đặt cập nhật được gửi nhưng máy chủ bỏ đi. Máy chủ hiện tại chuyển sang PostHog kèm quốc gia từ Cloudflare, không kèm IP hay license key, không tạo hồ sơ cá nhân. Mã máy có thể nối với thiết bị tài khoản. Hiện không giữ lịch sử heartbeat riêng, nhưng job, log, backup và bản lưu cũ có thể giữ dữ liệu. Xem [lưu giữ](#retention).

Bản cũ chỉ gọi dịch vụ license sau khi bạn nhập key. Kiểm tra gửi key, mã máy, tên Mac và phiên bản ứng dụng/OS. Thiết bị thuộc tài khoản; kích hoạt và hủy kích hoạt được ghi audit kèm IP/user agent. [Danh mục kỹ thuật](https://docs.tablepro.app/account/usage-data#older-versions) giữ trường dữ liệu và thời điểm.

### Windows {#windows-app}

Đăng nhập đăng ký máy tính theo mục [tài khoản](#account), với mã được suy ra từ ID máy của Windows, không bao giờ là chính ID đó. Mật khẩu và phiên đăng nhập của bạn nằm trong Windows Credential Manager. Sau khi crash, ứng dụng lưu báo cáo trên máy tính của bạn và đề nghị mở cho bạn xem. Ứng dụng không bao giờ gửi báo cáo này.

Khi bạn dùng AI, ứng dụng tải danh sách model AI từ updates.tablepro.app. Phiên bản 0.1.0 còn hỏi địa chỉ đó về file cập nhật khi khởi động và mỗi ngày một lần. Các yêu cầu này mang theo địa chỉ IP của bạn.

Ứng dụng và các bản cập nhật đến từ Microsoft Store, theo [tuyên bố về quyền riêng tư của Microsoft](https://privacy.microsoft.com/privacystatement). Microsoft cung cấp cho chúng tôi, với tư cách nhà phát hành, báo cáo về lượt cài đặt, kèm quốc gia, nhóm tuổi và giới tính nếu Microsoft có, và mã chiến dịch của liên kết dẫn đến trang Store của chúng tôi; về việc sử dụng, như số thiết bị hoạt động, số phiên và lượt gỡ cài đặt; và về crash, kèm kiểu thiết bị và bản build Windows, đôi khi có stack trace hoặc file chẩn đoán. Cài đặt quyền riêng tư trên thiết bị của bạn có thể hạn chế dữ liệu crash. Việc chúng tôi đọc các báo cáo này dựa trên lợi ích chính đáng là hiểu cách sử dụng và sửa lỗi. Microsoft quyết định thời gian lưu các báo cáo đó.

#### Dữ liệu sử dụng trên Windows {#windows-usage-data}

Dữ liệu sử dụng bật mặc định ở các bản sau 0.1.1; các bản đến 0.1.1 không gửi. Lần đầu mở một bản có gửi, ứng dụng hiện một thanh thông báo điều đó cho đến khi bạn đóng. Tắt **Share usage data** trong **Settings > General > Privacy**. Tổ chức của bạn cũng có thể tắt.

Sự kiện gửi trực tiếp đến PostHog EU, gồm dùng hằng ngày với loại/số connection mở, lần thử connection, kết nối thành công và query đầu tiên theo loại database, chặn tính năng trả phí và lý do, nhấp nâng cấp, cách đăng nhập/đăng xuất, hiển thị và trả lời lời mời mua license. Chúng mang ID bản cài hoặc tài khoản, phiên bản ứng dụng và Windows. PostHog nhận IP và suy ra vị trí gần đúng. Trước đăng nhập, sự kiện dùng ID ngẫu nhiên của bản cài, không tạo hồ sơ cá nhân. Sau đăng nhập dùng ID tài khoản, với hồ sơ chứa phiên bản ứng dụng/Windows, kiến trúc, ngôn ngữ hiển thị và vị trí suy ra; hồ sơ nối sử dụng với mua hàng. Đăng xuất tạo ID ngẫu nhiên mới. Tài khoản trên máy chủ của công ty không bao giờ được gửi. Không có hostname, SQL, hàng hay thông tin xác thực trong sự kiện. Xem [trường dữ liệu và endpoint](https://docs.tablepro.app/account/usage-data).

Tắt dừng gửi mới. Yêu cầu đang gửi có thể hoàn tất. Nó không xóa sự kiện cũ hay dừng yêu cầu tài khoản và analytics máy chủ. Xem [lưu giữ](#retention) và [quyền](#rights).

### iPhone và iPad {#ios-app}

Ứng dụng đã phát hành không gửi báo cáo sử dụng cho đến khi bạn bật **Chia sẻ dữ liệu sử dụng (Share Usage Data)** lúc mở lần đầu hoặc trong **Cài đặt > Quyền riêng tư (Settings > Privacy)**. Cơ sở là sự đồng ý. Báo cáo hằng ngày qua máy chủ, được chuyển sang PostHog không kèm IP, có quốc gia từ Cloudflare và không tạo hồ sơ cá nhân. Nó chứa mã thiết bị Apple đã băm, nền tảng, phiên bản ứng dụng/iOS, kiến trúc, ngôn ngữ, loại/số connection mở và ngày thử, thành công, query đầu tiên. Nó luôn báo không có license; không có cài đặt cập nhật. Ứng dụng không kiểm tra tài khoản, license, cập nhật hay plugin.

Kết nối database/SSH, iCloud tùy chọn và đăng nhập Microsoft Entra cho SQL Server gửi dữ liệu đến các dịch vụ đó. Mật khẩu và SSH key dán vào ở Keychain; chứng chỉ và lịch sử query ở thiết bị. Connection vào chỉ mục Spotlight cục bộ. Live Activity của query đang chạy có thể hiện SQL trên màn hình khóa trừ khi bật Hide Query. Riêng cài đặt Share With App Developers của Apple có thể gửi báo cáo crash và thống kê qua App Store Connect. Ứng dụng không có crash reporter hay thư viện analytics bên thứ ba. Xem [chi tiết iOS](https://docs.tablepro.app/ios/security).

### Linux {#linux-app}

Từ 0.1.0-beta.1, đăng nhập đăng ký thiết bị theo mục [tài khoản](#account). Bí mật dùng keyring của desktop. Cập nhật qua trình quản lý gói theo nhà phân phối bạn chọn. Ứng dụng không gửi báo cáo crash tự động.

#### Dữ liệu sử dụng trên Linux {#linux-usage-data}

Dữ liệu sử dụng bật mặc định từ 0.1.0-beta.1. Tắt Share usage data trong Preferences > General > Privacy. Sự kiện trực tiếp đến PostHog EU: dùng hằng ngày với loại/số connection mở, thử/thành công đầu tiên và query đầu tiên theo loại, đăng nhập/đăng xuất, nhấp nâng cấp, hiển thị lời mời mua license và chọn Buy. Chúng mang ID bản cài hoặc tài khoản, phiên bản ứng dụng/hệ thống, kiến trúc, ngôn ngữ giao diện và metadata SDK. PostHog nhận IP và suy ra vị trí gần đúng. Trước đăng nhập là ID ngẫu nhiên và không có hồ sơ cá nhân; sau đăng nhập hồ sơ nối sử dụng với mua hàng. Đăng xuất đặt lại ID. Không có hostname, SQL, hàng hay thông tin xác thực trong sự kiện. Đăng ký thiết bị riêng có hostname.

Tắt dừng gửi mới. Yêu cầu đang gửi có thể hoàn tất. Nó không xóa sự kiện cũ hay dừng yêu cầu tài khoản và analytics máy chủ. Xem [lưu giữ](#retention), [quyền](#rights) và [danh mục kỹ thuật](https://docs.tablepro.app/account/usage-data).

<span id="mac-third-parties"></span>

## Dịch vụ bạn chọn {#integrations}

Nhà cung cấp database, SSH và proxy nhận lưu lượng bạn yêu cầu trực tiếp từ ứng dụng. Dịch vụ đăng nhập connection nhận yêu cầu xác thực khi được cấu hình. Apple Maps cung cấp ô bản đồ; DuckDB cung cấp extension cho query. Helper kết nối và AI tải về liên hệ nhà cung cấp của chúng. Những dịch vụ này có điều khoản riêng.

### iCloud và Handoff {#icloud}

iCloud Sync tùy chọn lưu connection, nhóm, tag, cài đặt, query đã lưu và SSH profile vào CloudKit riêng của bạn. Trên Mac, iCloud còn đồng bộ mục yêu thích và thư mục của bảng/cơ sở dữ liệu, cùng tên credential profile, tên người dùng và chế độ mật khẩu, không bao giờ gồm mật khẩu của profile. Apple lưu trữ; chúng tôi không đọc được. Sync mật khẩu là lựa chọn riêng, tắt mặc định, dùng iCloud Keychain mã hóa đầu cuối. Trên Mac nó áp dụng cả bí mật khác ghi qua kho đó, như AI key và license key cũ. Token tài khoản không sync. Sync Mac cần Pro hoặc Team; iOS miễn phí. Handoff truyền ID connection và tên bảng, hoặc tên/host connection khi không mở bảng, giữa thiết bị Apple của bạn. Không gửi thông tin xác thực. Xem [kiểm soát sync](https://docs.tablepro.app/account/sync).

### AI và công cụ ngoài {#ai-tools}

Yêu cầu AI đi thẳng đến nhà cung cấp hoặc model cục bộ bạn chọn. Prompt, schema, SQL hiện tại và nội dung trò chuyện có thể được gửi. Đính kèm hàng từ grid tắt mặc định. Kết quả từ công cụ query AI đã được cấp quyền cũng vào cuộc trò chuyện và đến nhà cung cấp, độc lập với công tắc đính kèm. GitHub Copilot tải helper từ npm và lựa chọn Gửi telemetry đến GitHub (Send telemetry to GitHub) bật ban đầu.

MCP tắt mặc định và không thể chạy khi bị tắt, kể cả qua bridge hay yêu cầu ghép đôi. Khi bật, client đã xác thực có thể yêu cầu dữ liệu theo quyền bạn cấp. Client AI kết nối có thể gửi kết quả về dịch vụ của nó. MCP server ngoài nhận tham số công cụ đã duyệt. Xem [kiểm soát AI và MCP](https://docs.tablepro.app/account/privacy#ai).

## Website và lưu trữ trình duyệt {#website}

Máy chủ và Cloudflare nhận IP, user agent và trang được yêu cầu. Cloudflare Web Analytics đếm lượt xem, nguồn giới thiệu, thời gian tải, loại trình duyệt/OS/thiết bị và quốc gia, không lưu trong trình duyệt hay tạo fingerprint. Lợi ích chính đáng là hiểu và duy trì website.

Google Analytics tải ở Consent Mode. Trước Allow, nó gửi tín hiệu trang không cookie và không ID thiết bị đã lưu. Đồng ý bật cookie và đo lượt truy cập, tải về và checkout. Lưu trữ quảng cáo, cá nhân hóa và dữ liệu quảng cáo luôn bị từ chối. Google nói GA4 không lưu IP.

Crisp tải trên mọi trang website và cổng, như mục [hỗ trợ](#support). Trỏ hoặc tab đến Buy tải script {merchant} từ jsDelivr, bên nhận IP và thông tin trình duyệt; nhấp mở checkout. Bắt đầu form newsletter tải Cloudflare Turnstile chống lạm dụng, theo lợi ích chính đáng. Tra quốc gia và múi giờ giúp gợi ý ngôn ngữ/ưu đãi khu vực theo lợi ích chính đáng; yêu cầu không cookie và trang không lưu câu trả lời.

Lượt đầu tạo `tablepro:attribution` trong 90 ngày: tag/referrer, trang đích và ngày. Khi checkout, máy chủ chuyển nguồn lượt truy cập cho {merchant} làm metadata, giữ với đơn hàng và gửi PostHog cùng sự kiện checkout/thanh toán. Trang đích và ngày không được giữ. Cơ sở là lợi ích chính đáng trong đo nguồn mua hàng. Yêu cầu newsletter, checkout và mã giảm giá công khai bỏ credentials và không đặt cookie cổng. Cổng không chạy script analytics, nhưng máy chủ gửi sự kiện dịch vụ.

### Website tài liệu {#docs}

Mintlify lưu trữ docs.tablepro.app và nhận IP cùng thông tin trình duyệt với mỗi yêu cầu trang. Số sao GitHub cũng gửi các thông tin đó cho GitHub. PostHog tại EU đếm lượt xem docs. Tại đó PostHog không đặt cookie và không lưu ID nào trong trình duyệt. Họ dùng IP và thông tin trình duyệt để phân biệt các lượt truy cập trong một ngày. Lợi ích chính đáng của chúng tôi là biết trang nào được dùng.

### Cookie và lưu trữ {#cookies}

Cloudflare Web Analytics không lưu gì trong trình duyệt. Trang công khai không đặt cookie bên thứ nhất. Các mục sau có thời hạn riêng, khác lưu giữ của nhà cung cấp. Lưu trữ cần thiết duy trì đăng nhập hoặc lựa chọn; mục đích đồng ý và lợi ích chính đáng được nêu ở đây.

| Tên/dịch vụ | Mục đích và lúc tạo | Thời hạn và kiểm soát |
| --- | --- | --- |
| `_ga`, `_ga_<ID>` | Google Analytics, chỉ sau đồng ý | Tối đa 2 năm; từ chối sẽ xóa |
| `tablepro:analytics-consent` | Bản ghi lựa chọn cần thiết; riêng trên website và docs | Đến khi xóa |
| `tablepro:attribution` | Nguồn lượt đầu gửi cùng checkout; lợi ích chính đáng | 90 ngày |
| `theme`, `tablepro:language`, `tablepro:campaign-closed`, `tablepro:linux-install` | Giao diện, ngôn ngữ chọn/bỏ qua, thông báo sale đã đóng, cách cài trên Linux đã chọn; lợi ích chính đáng | Đến khi xóa; theme cổng riêng |
| `mintlify_anonymous_id` | ID khách docs, chỉ sau đồng ý tại đó | Đến khi xóa hoặc từ chối |
| Cookie `crisp-client/` | Duy trì chat trên mọi trang sau khi tải; lợi ích chính đáng | 6 tháng, gia hạn khi quay lại |
| `__Host-tp_session` | Đăng nhập cổng cần thiết | 30 ngày khi đăng nhập; tối đa 10 phút trong quá trình; đăng xuất xóa |
| `locale`, `context`, `sign-in-return-to` | Ngôn ngữ cổng, chế độ Personal/nhóm, trang quay lại; lợi ích chính đáng | Hai mục đầu đến khi xóa; trang quay lại 15 phút |

Đổi đồng ý analytics bằng Cài đặt cookie ở footer hoặc tại đây:

<cookie-settings></cookie-settings>

## Bên nhận dữ liệu {#sharing}

| Bên nhận | Dữ liệu và mục đích |
| --- | --- |
| [OVH]({ovhPrivacy}) | Máy chủ, bản ghi dịch vụ, dữ liệu TablePro Sync và báo cáo Mac của các nhóm OSMates |
| [Cloudflare]({cloudflarePrivacy}) | DNS/proxy, R2 và backup, giấy tờ do trường cấp đang chờ xem xét, Turnstile, Cloudflare Web Analytics |
| [Amazon Web Services]({awsPrivacy}) | Email Amazon SES, giao thư và tương tác newsletter; link CloudFront, sự kiện SNS/SQS; KMS ký quyền sử dụng và tệp kích hoạt của OSMates |
| [PostHog EU]({posthogPrivacy}) | Analytics ứng dụng/máy chủ/docs; ID tài khoản, không tên/email; yêu cầu trực tiếp kèm IP; sự kiện máy chủ ghi rõ TablePro hoặc OSMates |
| [{merchant}]({merchantPrivacy}) | Merchant of record độc lập; checkout, thanh toán và đơn hàng; bán TablePro và OSMates |
| [Crisp]({crispPrivacy}) | Chat, dữ liệu trình duyệt/trang, danh tính tài khoản đăng nhập; sản phẩm trong chat ở cổng tài khoản |
| [Google]({googlePrivacy}) | Analytics website; đăng nhập tài khoản nếu chọn |
| [Mintlify]({mintlifyPrivacy}) | Lưu trữ docs |
| [GitHub]({githubPrivacy}) | Tải về, cập nhật, plugin, sao docs, issue công khai và đăng nhập tùy chọn |
| [Apple]({applePrivacy}) | Đăng nhập tùy chọn; dịch vụ Apple và chẩn đoán tại mục ứng dụng/tích hợp |
| [Microsoft](https://privacy.microsoft.com/privacystatement) | Cài đặt, cập nhật, báo cáo sử dụng và chẩn đoán của Microsoft Store tại mục ứng dụng |
| [jsDelivr]({jsdelivrPrivacy}) | Yêu cầu script checkout kèm IP và thông tin trình duyệt |

Thành viên nhóm nhận nội dung chung và thông tin tài khoản theo vai trò. Tích hợp bạn chọn nhận dữ liệu bạn gửi. Chúng tôi không bán dữ liệu cá nhân hay chia sẻ cho quảng cáo. Tiết lộ khác chỉ khi pháp luật yêu cầu. Chính sách riêng của nhà cung cấp cũng áp dụng cho dịch vụ của họ.

## Nơi xử lý dữ liệu {#transfers}

Máy chủ OVH và Amazon SES ở Singapore (`ap-southeast-1` cho SES). Các khóa AWS KMS ký quyền sử dụng của OSMates cũng ở đó. PostHog ở EU. Crisp đặt tại Pháp. {publisherName} hoạt động từ Việt Nam. Các nhà cung cấp Mỹ, gồm {merchant}, Google, GitHub, Cloudflare, Amazon Web Services và Mintlify, xử lý tại Mỹ. Lưu trữ và backup có thể ở quốc gia khác của bạn. Biện pháp EEA/Anh bắt buộc dựa vào Standard Contractual Clauses hoặc cơ chế được chấp thuận của từng nhà cung cấp; Google còn dùng EU-US Data Privacy Framework. Hỏi qua [liên hệ](#controller) về biện pháp áp dụng.

## Thời gian lưu giữ {#retention}

Chúng tôi chưa đặt giới hạn thời gian tại những mục ghi như vậy. Xóa tài khoản không xóa dữ liệu tại PostHog hay Crisp. Gửi email qua [liên hệ](#controller) để yêu cầu xóa tại các bên này.

| Bản ghi | Lưu giữ và xóa |
| --- | --- |
| Analytics PostHog | Chưa đặt giới hạn. Tắt để lại sự kiện trước đó. Yêu cầu xóa. |
| Job xử lý và log máy chủ | Job có thể giữ báo cáo khi gửi/thử lại. Log dùng cho bảo mật và xử lý lỗi. Chưa đặt giới hạn tổng; không cam kết máy chủ không giữ bản sao. |
| Thiết bị | Gồm thiết bị đã gỡ, đến khi xóa tài khoản |
| Tài khoản và audit | Xóa ngay tài khoản, cách đăng nhập, thiết bị, bản ghi tệp kích hoạt, license và tư cách thành viên. Áp dụng cho cả hai sản phẩm và ID cũ của tài khoản OSMates đã chuyển. Audit còn vô thời hạn; xóa trường email và IP/user agent của người thực hiện, nhưng địa chỉ trong văn bản tự do có thể còn. |
| Đơn hàng và thông báo nhà cung cấp | Đơn hàng giữ cho thuế/kế toán, chưa có giới hạn. Xóa bỏ liên kết tài khoản/email. Sự kiện {merchant}, Amazon SES và Apple còn; thông tin cá nhân mua hàng và người nhận/tương tác email được xóa cho tài khoản đã xóa. |
| TablePro Sync | Bản ghi đã sync và lịch sử query được giữ đến khi bạn xóa, đặt lại key hoặc xóa tài khoản, kể cả sau khi gói kết thúc. Mục đã xóa để lại một dấu xóa không kèm nội dung, để các thiết bị khác của bạn cũng xóa mục đó. Đặt lại key theo kiểu bắt đầu trống sẽ xóa bản ghi đã sync và lịch sử của bạn. Xóa tài khoản xóa chúng ngay, cùng key và thiết bị của bạn; thay đổi bạn đã làm trong thư viện của một nhóm vẫn ở lại với nhóm, không kèm tên bạn. Backup giữ các bản sao trước đó. |
| Team Library | Mục đã xóa giữ phiên bản cuối để sync. Xóa nhóm thường xóa thư viện sau 30 ngày, trong thời gian đó có thể khôi phục. Xóa tài khoản chủ sở hữu duy nhất xóa nhóm/thư viện ngay. License hết không xóa thư viện. |
| Link chia sẻ | Link được giữ đến ngày hết hạn hoặc đến khi bị thu hồi. Thu hồi một kết quả xóa ngay các hàng của nó, trừ khi có báo cáo về link đang chờ xử lý. Phần còn lại, gồm cả SQL, bị xóa sau 7 ngày. Link hết hạn bị xóa cùng các hàng 7 ngày sau khi hết hạn. Link do chúng tôi gỡ bị xóa sau 180 ngày. Báo cáo bị xóa cùng link. Xóa tài khoản của người tạo xóa link ngay. Link của nhóm đã xóa ngừng hoạt động ngay và bị xóa cùng nhóm. Backup giữ các bản sao trước đó. |
| Báo cáo Mac của OSMates | Mỗi máy Mac một báo cáo, được thay bằng báo cáo mới, kèm giờ nhận. Bị xóa khi chủ sở hữu hoặc admin của nhóm gỡ máy Mac hoặc tắt báo cáo, khi thành viên đăng xuất hoặc mất seat, khi gói của nhóm không còn gồm báo cáo hoặc hồ sơ cấu hình chỉ định nhóm khác, và khi tài khoản hoặc nhóm bị xóa. Bản ghi của mỗi lần xóa (ID thiết bị và nhóm, lý do và thời điểm) được giữ không giới hạn thời gian, để sau khi khôi phục báo cáo bị xóa lại. Bản sao lưu giữ các bản cũ hơn. |
| Xác thực | Link/mã hết hạn sau 15 phút, xóa 7 ngày sau. Session cổng 30 ngày. Token ứng dụng hết hạn 90 ngày sau lần dùng cuối, xóa 30 ngày sau. Job email giữ link/mã rõ đến cleanup: một ngày sau gửi hoặc 7 ngày sau bỏ gửi. |
| Newsletter | Địa chỉ mới chưa xác nhận bị xóa sau 30 ngày. Địa chỉ đã xác nhận/chuyển sang giữ đến khi yêu cầu xóa hoặc xóa tài khoản dùng địa chỉ đó. Hủy vẫn giữ địa chỉ với trạng thái đã hủy. |
| Danh sách chặn gửi | Địa chỉ bounce/spam và ngày đầu/cuối còn sau xóa tài khoản/đăng ký để ngăn gửi tiếp. Chưa có giới hạn. |
| Google Analytics | Dữ liệu người dùng/sự kiện: 2 tháng; báo cáo tổng hợp chuẩn là riêng |
| Cloudflare Web Analytics | Chúng tôi xem được tổng lượt xem sáu tháng gần nhất |
| Hỗ trợ | Crisp và email giữ đến khi xóa, gồm theo yêu cầu. Chưa có giới hạn. |
| Pro cho học sinh, sinh viên và giáo viên | Giấy tờ do trường cấp bị xóa khi có quyết định, hoặc 14 ngày sau khi gửi nếu chưa ai xem xét, và không bao giờ vào backup. Bản ghi quyết định (tên, trường, vai trò, nhóm tuổi, hash mã số học sinh/sinh viên, fingerprint giấy tờ, quốc gia của yêu cầu, sự đồng ý và quyết định) được giữ đến 12 tháng sau khi License đã cấp kết thúc, hoặc 12 tháng sau khi bị từ chối, và bị xóa cùng tài khoản. Nhóm tuổi được giữ đến khi xóa tài khoản. |
| Backup và bản lưu chuyển đổi | Chưa có giới hạn. Xóa tài khoản không xóa các bản này. Bản lưu toàn database cũ gồm tên/email, license, đơn hàng, nhóm, tên thiết bị, subscriber, beta signup, email, báo cáo sử dụng và log license kèm IP. Database tài khoản trước đây của OSMates bị xóa 14 ngày sau khi các tài khoản chuyển đi; một bản sao cuối cùng ở lại cùng các backup. |

## Lựa chọn và quyền của bạn {#rights}

Dùng công tắc ứng dụng, Cookie settings trên website và hủy newsletter để đổi xử lý tùy chọn. Rút đồng ý có hiệu lực về sau, không làm mất tính hợp lệ của xử lý trước đó. Công tắc không xóa dữ liệu cũ hay dừng analytics máy chủ. Trong [Settings của cổng]({account}), xuất hoặc xóa tài khoản; các nút này không bao gồm mọi bản ghi trong bảng lưu giữ. Bản xuất không gồm dữ liệu TablePro Sync; dữ liệu này do thiết bị của bạn giữ.

Tùy nơi sống, yêu cầu truy cập, sửa, xóa, hạn chế, di chuyển hoặc phản đối xử lý theo lợi ích chính đáng. Yêu cầu được tiếp nhận kể cả khi chưa có tài khoản: email qua [liên hệ](#controller). Chúng tôi có thể hỏi thông tin cần để tìm bản ghi, như ID bản cài. Không gửi license key rõ qua email. Chúng tôi trả lời trong một tháng. Bạn có thể khiếu nại với cơ quan bảo vệ dữ liệu. Nghĩa vụ lưu giữ pháp lý có thể giới hạn quyền xóa.

### Quyền theo khu vực {#regional-rights}

**Cư dân California.** Đạo luật Quyền riêng tư người tiêu dùng California (CCPA) cho bạn quyền được biết chúng tôi thu thập thông tin cá nhân nào, yêu cầu chúng tôi xóa thông tin đó, từ chối việc bán thông tin đó, và không bị đối xử khác biệt khi thực hiện các quyền này. Chúng tôi không bán thông tin cá nhân.

## Trẻ em {#children}

Tài khoản TablePro dành cho người từ 13 tuổi trở lên. Người dưới 18 tuổi, hoặc chưa đến tuổi thành niên nơi mình sống, cần có sự đồng ý của cha mẹ hoặc người giám hộ, như [điều khoản](/vi/terms#account) đã nêu. Pro cho học sinh, sinh viên và giáo viên hỏi nhóm tuổi của bạn trước tiên, chỉ lưu nhóm tuổi đó, từ chối người dưới 13 tuổi và chỉ nhận giấy tờ do trường cấp từ 16 tuổi. Nếu bạn cho rằng trẻ dưới 13 tuổi đã cung cấp dữ liệu cá nhân cho chúng tôi, hãy liên hệ để chúng tôi xóa.

## Bảo mật {#security}

Lưu lượng đến dịch vụ dùng HTTPS. TablePro Sync mã hóa mọi thứ nó đồng bộ, còn Team Library mã hóa mật khẩu, trên thiết bị của bạn trước khi chúng rời khỏi thiết bị. Tài khoản không có mật khẩu. Thông tin đăng nhập và API token của nhóm được lưu dạng hash, với ngoại lệ job email tạm thời tại mục [lưu giữ](#retention). Chỉ {publisherName} và nhà cung cấp trong [Bên nhận dữ liệu](#sharing) có quyền truy cập hệ thống. Không hệ thống nào an toàn tuyệt đối. Báo lỗ hổng qua [trang bảo mật](/vi/security#report).

## Thay đổi {#changes}

Trang hiển thị ngày cập nhật cuối. Bản trước còn trong [lịch sử repository web công khai]({webGithub}/commits/main/resources/data/legal/en/privacy.md). Chúng tôi cập nhật trước khi dùng dữ liệu cho mục đích mới, thông báo trực tiếp khi luật yêu cầu và xin lại sự đồng ý khi cần.
