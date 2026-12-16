
# VietCar – Hệ thống quản lý cho thuê xe tự lái (PHP MVC)

## 1. Công nghệ
- PHP 8.1 trở lên (khuyến nghị PHP 8.2+)
- MySQL 8.0 / MariaDB 10.5+
- PDO MySQL, Fileinfo, mbstring, cURL (MoMo API)
- HTML, Tailwind CSS CDN, JavaScript
- Kiến trúc MVC tự xây dựng: Router – Controller – Model – View

## 2. Chạy dự án bằng XAMPP
1. Cài XAMPP có PHP 8.1+ và MySQL.
2. Giải nén thư mục `vietcar-php-mvc` vào `C:/xampp/htdocs/`.
3. Mở XAMPP Control Panel, bật **Apache** và **MySQL**.
4. Truy cập `http://localhost/phpmyadmin`.
5. Tạo/import CSDL bằng cách chọn tab **Import**, chọn `database/vietcar.sql`, rồi bấm **Import**. Với database cài mới, chỉ cần import file này; schema đã bao gồm các bảng chức năng hiện tại.
   - Lưu ý: `vietcar.sql` là script cài mới và có lệnh DROP các bảng VietCar hiện có. Không import lại vào CSDL đang có dữ liệu quan trọng.
6. Mở `app/Config/Database.php`, kiểm tra `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` (mặc định XAMPP: `127.0.0.1`, `vietcar_db`, `root`, mật khẩu rỗng).
7. Script bootstrap admin chỉ chạy bằng CLI và không ghi đè tài khoản đã tồn tại:
   `C:\xampp\php\php.exe database\seed_admin.php`
   Nếu tài khoản chưa có, đặt biến môi trường `VIETCAR_ADMIN_PASSWORD` (tối thiểu 16 ký tự) trước khi chạy; có thể đặt `VIETCAR_ADMIN_EMAIL`. Không dùng mật khẩu demo trên hosting.
8. Truy cập `http://localhost/vietcar-php-mvc/`.

Nếu Apache không bật được rewrite, bật module `mod_rewrite` và cho phép `AllowOverride All` trong cấu hình Apache.

### Cập nhật CSDL VietCar đang có dữ liệu
1. Sao lưu database `vietcar_db`.
2. Import `database/migration_car_variants.sql` đúng một lần trong phpMyAdmin.
3. Migration giữ nguyên xe/đơn cũ, tạo phiên bản mặc định cho mỗi xe, gắn đơn cũ vào phiên bản đó và thêm các trạng thái thuê mới. Biển số cũ bị trùng sẽ để trống trong phiên bản để quản trị viên sửa trước khi bật dùng.
4. Không chạy `database/admin_update.sql` hoặc `database/upgrade_2026.sql` trên database hiện tại; đây là script cũ, có trạng thái/schema khác và có thể ghi dữ liệu mẫu. Script seed admin không đặt lại mật khẩu đã có.
5. `migration_customer_favorites.sql` chỉ dùng để bổ sung yêu thích cho database cũ chưa có bảng `customer_favorites`; database mới đã có bảng này trong `vietcar.sql`.
6. Nếu database cũ chưa có thanh toán, chạy một lần `database/migration_payment_tracking.sql`; sau đó chạy một lần `database/migration_momo_face_review.sql` và `database/migration_booking_payment_choices.sql`. Sao lưu database trước khi chạy.
7. Chạy một lần `database/migration_booking_archive.sql` để bổ sung lưu trữ an toàn cho lịch sử đơn; thao tác này không xóa thanh toán, biên bản hay nhật ký trạng thái.

## 3. Tài khoản demo
| Vai trò | Tên đăng nhập | Mật khẩu |
|---|---|---|
| Quản trị viên | `admin@gmail.com` | `123456` |
| Nhân viên | `staff` | `123456` |
| Khách hàng | `minh.nguyen` | `123456` |
| Khách hàng | `hoa.tran` | `123456` |

- Đây là tài khoản/dữ liệu demo chỉ dùng ở máy local. `vietcar.sql` có dữ liệu mẫu và lệnh DROP; không nhập file này vào hosting hoặc database đang có dữ liệu cần giữ.
- Khách hàng đăng nhập tại `/login`.
- Nhân viên/quản trị viên đăng nhập tại `/admin/login`.
- Tạo database production riêng, không dùng tài khoản demo; đặt `APP_ENV=production` và cấu hình đủ `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` bằng user MySQL không phải `root`.

## 4. Luồng nghiệp vụ
1. Khách hàng đăng ký/đăng nhập và hoàn thiện hồ sơ.
2. Khách chọn xe, ngày nhận/trả, phương thức giao nhận và gửi yêu cầu.
3. Hệ thống tính tiền từ giá xe trong CSDL, phí bảo hiểm, phí giao xe và khuyến mãi.
4. Đơn được tạo ở trạng thái **pending**; hệ thống khóa bản ghi xe trong transaction và kiểm tra lịch trùng trước khi lưu.
5. Nhân viên/quản trị viên duyệt đơn thành **confirmed** hoặc từ chối/hủy.
6. Khi bàn giao, đơn chuyển **in_rental**; nhân viên lập biên bản bàn giao/nhận xe.
7. Đơn chỉ được chuyển **completed** khi đã có biên bản.
8. Khách chỉ xem/hủy đơn thuộc hồ sơ của mình; đơn đang thuê, hoàn thành, hủy hoặc từ chối không thể bị khách hủy.

Xe có nhiều phiên bản màu/biển số được quản lý tại **Quản lý xe → Chi tiết xe → Phiên bản màu & biển số**. Đơn thuê lưu mã phiên bản cùng màu/biển số tại thời điểm đặt. Biển số phiên bản là duy nhất; phiên bản đã được dùng trong đơn chỉ có thể tắt để giữ lịch sử.
Quản trị viên quản lý voucher tại **Admin → Voucher**: tạo mã giảm cố định hoặc theo phần trăm, bật/tắt, lọc và xem số đơn đã áp dụng. Voucher đã dùng không thể đổi mã hoặc xóa để giữ lịch sử đơn hàng.

Khách có thể đổi ngôn ngữ **VI/EN** ở thanh điều hướng. Khi chọn English, giá được quy đổi sang USD theo tỷ giá tham chiếu mới nhất của ExchangeRate-API (cache tối đa 12 giờ); khi dịch vụ không khả dụng, website dùng tỷ giá đã lưu nếu có hoặc hiển thị giá VND. Số tiền đặt thuê, database và QR/SePay luôn giữ nguyên VND; USD chỉ là giá tham khảo.

## 5. Phân quyền
- **Khách hàng:** quản lý hồ sơ cá nhân, đặt xe, xem đơn của chính mình, hủy đơn đang chờ/đã xác nhận.
- **Nhân viên:** quản lý xe, khách hàng, đơn thuê, biên bản bàn giao.
- **Quản trị viên:** toàn quyền nhân viên và quản lý tài khoản, danh mục màu xe, voucher.
- Tài liệu CCCD/GPLX tải lên được lưu ngoài thư mục public và chỉ phục vụ qua route có kiểm tra quyền.

## 6. Lưu ý triển khai
- Bật `pdo_mysql`, `fileinfo`, `mbstring`, `curl` trong `php.ini`.
- Cấp quyền ghi cho `storage/private/customer_docs` và `public/uploads/avatars`.
- Không đưa dữ liệu CCCD/GPLX thật vào kho mã nguồn hoặc bản demo công khai.
- `storage/` được đặt ngoài `public/`; giữ nguyên vị trí này khi triển khai.
- Phần so khớp mặt hiện chạy ở trình duyệt; server chưa có bằng chứng xác minh/liveness có thể tin cậy. Không xem cờ xác minh gửi từ trình duyệt là kiểm soát định danh production.
- Dữ liệu GPS hiện chỉ đọc các tọa độ lưu trong CSDL. Chức năng mô phỏng di chuyển đã được bỏ vì không phải dữ liệu GPS thực.
- Chỉ số doanh thu dashboard hiện là tổng `total_amount` của đơn `completed`, không phải tiền đã thu/đối soát.
- Thanh toán mặc định dùng QR chuyển khoản SePay/VietQR; tự động xác nhận cần cấu hình webhook API Key và URL HTTPS công khai. Chưa có SMS/email/OTP, GPS thiết bị hoặc hợp đồng điện tử.

## 7. Cấu trúc chính
- `app/Config`: cấu hình CSDL
- `app/Core`: Router, Controller, helper
- `app/Controllers`: xử lý yêu cầu và nghiệp vụ
- `app/Models`: truy vấn CSDL
- `app/Views`: giao diện khách hàng và quản trị
- `public`: điểm vào ứng dụng, CSS, JS, ảnh công khai
- `storage/private`: giấy tờ khách hàng không công khai
- `database`: script tạo CSDL và migration

## 8. Kiểm tra trước khi bảo vệ
- Kiểm tra đăng ký, đăng nhập, đăng xuất khách hàng.
- Kiểm tra khách A không thể xem/hủy đơn khách B.
- Kiểm tra khách chưa đăng nhập không thể xem danh sách đơn.
- Kiểm tra hai đơn có thời gian thuê trùng nhau không thể cùng được tạo.
- Kiểm tra đơn mới ở trạng thái pending.
- Kiểm tra nhân viên không vào được quản lý tài khoản/danh mục màu.
- Kiểm tra nhân viên không thể tạo tài khoản admin thông qua form khách hàng.
- Kiểm tra không thể hoàn thành đơn nếu chưa có biên bản.
- Kiểm tra khách không thể mở file CCCD/GPLX của tài khoản khác.
- Kiểm tra tìm kiếm, lọc, thêm/sửa/xóa xe, khách hàng và tài khoản.
- Kiểm tra các biểu mẫu POST có CSRF token.

## Cập nhật giao diện danh sách xe
- Thu gọn cột bộ lọc, căn chỉnh khoảng cách và cố định bộ lọc khi cuộn trên desktop.
- Chuẩn hóa kích thước ảnh, thẻ xe, tiêu đề và vùng giá.
- Tự chuyển 3 cột / 2 cột / 1 cột theo kích thước màn hình.

## 9. Trạng thái bàn giao và kiểm chứng

### Đã triển khai
- Quản lý phiên bản màu/biển số, chọn phiên bản và ảnh tương ứng, lưu phiên bản cùng thông tin snapshot vào đơn.
- Tạo đơn ở trạng thái chờ duyệt, kiểm tra phiên bản và lịch trùng trong transaction; quản lý các trạng thái thuê và lịch sử trạng thái.
- Tìm kiếm, sắp xếp, phân trang danh sách xe; quản lý xe, khách hàng, tài khoản, đơn và biên bản theo phân quyền hiện có.
- Seed admin chỉ chạy qua CLI, không thay đổi tài khoản có sẵn; tài khoản mới cần password từ `VIETCAR_ADMIN_PASSWORD`.

### Đã kiểm tra trong môi trường phát triển
- PHP 8.1: kiểm tra cú pháp 51/51 tệp PHP; JavaScript: `node --check` 4/4 tệp.
- POST form scan tĩnh: các form trong `app/Views` có `csrf_field()`.
- HTTP smoke test trên viewport 390 px: trang chủ, chi tiết xe, đăng nhập khách và đăng nhập admin không tràn ngang.
- Kiểm tra database chỉ đọc: MySQL 8.0.30; 16 xe, 36 phiên bản, 5 đơn; liên kết phiên bản và status log của các đơn hiện tại hợp lệ. Không chạy migration/seed hoặc thay đổi dữ liệu trong lần kiểm tra này.

### Còn cần kiểm thử trước khi nghiệm thu
- Không có test runner/tích hợp tự động trong dự án. Chưa chạy kiểm thử CRUD/trạng thái đầy đủ qua trình duyệt.
- Chưa thực hiện ca tạo đơn trùng lịch với một đơn đang ở trạng thái giữ lịch; cần kiểm tra trên database thử nghiệm riêng trước demo.
- Khuyến mãi có kiểm tra khi đặt nhưng chưa có màn hình quản trị. MoMo có luồng sandbox nhưng chưa thể kiểm thử end-to-end đến khi có credentials và HTTPS callback; chưa có SMS/email/OTP, GPS thiết bị hoặc hợp đồng điện tử.
- `database/vietcar.sql` có lệnh DROP và chỉ dành cho database cài mới. Với database đang có dữ liệu, sao lưu trước và chỉ chạy migration phù hợp một lần.
- Gói ZIP bàn giao không kèm giấy tờ khách hàng trong `storage/private/customer_docs`; các thư mục upload rỗng vẫn giữ file `.htaccess`.

## Giai đoạn 2 — sửa lỗi bảo mật ưu tiên (đang triển khai)
- Hồ sơ khách hàng không còn nhận URL/path giấy tờ từ POST; chỉ giữ đường dẫn đang lưu hoặc thay bằng file upload qua server.
- Route tài liệu từ chối file đang được hồ sơ khách khác tham chiếu, giảm nguy cơ dùng đường dẫn cũ để đọc nhầm giấy tờ.
- Đổi mật khẩu yêu cầu mật khẩu hiện tại và xác nhận mật khẩu mới; dữ liệu mật khẩu không được giữ trong old input.
- Lỗi DB khi đặt xe không còn hiển thị thông báo exception cho khách; thông tin chi tiết chỉ ghi vào server error log.
- Chặn đặt xe ở trạng thái `rented` thủ công nếu không có đơn thuê đang diễn ra; kiểm tra bảo dưỡng cũng tính đơn `in_rental`.
- `seed_admin.php` chỉ chạy CLI, không đổi mật khẩu/role tài khoản hiện hữu; tạo mới cần secret từ môi trường tối thiểu 16 ký tự.
- Khi `APP_ENV=production`, cấu hình DB thiếu hoặc dùng user `root` sẽ bị từ chối.
- Kiểm tra lại: PHP lint 51/51; JavaScript 4/4; seed với admin hiện có xác nhận không đổi thông tin; production DB guard trả lỗi khi thiếu cấu hình.
- Còn phải xử lý: dọn file private cũ an toàn, rate limit đăng nhập và các chức năng nghiệp vụ còn thiếu.

## Cấu hình SePay và QR chuyển khoản

1. Tài khoản nhận tiền MBBank và tên chủ tài khoản được cấu hình trong `.env` cục bộ (`SEPAY_BANK_CODE`, `SEPAY_BANK_ID`, `SEPAY_ACCOUNT_NUMBER`, `SEPAY_ACCOUNT_HOLDER`); không đưa thông tin này vào Git.
2. VietCar tạo QR theo từng đơn qua VietQR Image API, dùng mã BIN ngân hàng, đúng số tiền và nội dung dạng `VC-<mã đơn>-XE<mã xe>`.
3. Trong SePay, tạo webhook sự kiện **Có tiền vào**, chọn đúng tài khoản MBBank, định dạng JSON và phương thức xác thực **API Key**.
4. URL webhook là `https://<domain-công-khai>/vietcar-php-mvc/api/payments/sepay/webhook`. Với Laragon cần một tunnel/domain HTTPS có thể truy cập từ Internet; `localhost` không dùng được làm callback.
5. Đặt cùng API Key của SePay vào `SEPAY_WEBHOOK_API_KEY` trong `.env`. Không gửi khóa này qua chat hoặc commit.
6. VietCar chỉ xác nhận giao dịch khi webhook có API Key hợp lệ, đúng tài khoản, đúng nội dung đơn, đúng số tiền và chưa từng xử lý mã giao dịch đó.
7. QR có thể hiển thị trước khi cấu hình webhook; khi đó khách vẫn có thể chuyển khoản nhưng hệ thống chưa tự cập nhật trạng thái. Tài liệu: [Webhook SePay](https://docs.sepay.vn/tich-hop-webhooks.html).
8. Với database hiện có, sao lưu trước rồi chạy một lần `database/migration_sepay_payment_method.sql` để bổ sung phương thức SePay. Nếu database có giao dịch demo cũ, chạy thêm `database/migration_sepay_payment_sync.sql`; migration giữ lịch sử nhưng vô hiệu hóa khoản demo, tính lại số tiền đã thu thật và hoàn tác trạng thái xác nhận chỉ do demo tạo.

### Cổng MoMo thay thế

1. Tạo ứng dụng/merchant thử nghiệm trong cổng nhà phát triển MoMo và lấy Partner Code, Access Key, Secret Key.
2. Điền các giá trị đó vào `MOMO_PARTNER_CODE`, `MOMO_ACCESS_KEY`, `MOMO_SECRET_KEY` trong `.env`. Không gửi hoặc commit Secret Key.
3. Chọn `PAYMENT_PROVIDER=momo`, `PAYMENT_MODE=live`, `MOMO_ENVIRONMENT=sandbox` và `PAYMENT_DEPOSIT_PERCENT=20`.
4. MoMo cần callback HTTPS có thể truy cập công khai. Đặt `APP_PUBLIC_URL` thành domain/tunnel HTTPS.
5. Đăng ký IPN tại `https://<domain>/vietcar-php-mvc/api/payments/momo/ipn`; redirect là `/payment/momo-return`.
6. Trạng thái chỉ đổi sau khi server xác minh IPN MoMo hợp lệ.
7. Với database hiện hữu đã có bảng `booking_payments`, sao lưu rồi chạy `database/migration_momo_face_review.sql` một lần. Nếu chưa có bảng thanh toán, chạy thêm migration `database/migration_payment_tracking.sql`.

Đăng ký khách hàng chấp nhận email hoặc số di động Việt Nam làm thông tin đăng nhập. Trang quên mật khẩu hiện là giao diện demo, chưa gửi email/SMS hoặc đặt lại mật khẩu.

Khách có thể bỏ qua xác minh mặt khi đặt xe. Trường hợp này không yêu cầu nhân viên xác minh khuôn mặt; đơn vẫn đi theo quy trình xác nhận và thanh toán thông thường.

Khi đặt xe, khách chọn SePay chuyển khoản cọc 20% hoặc thanh toán đủ; nếu chọn tiền mặt, khoản cọc 20% chuyển qua SePay và phần còn lại thu bằng tiền mặt khi nhận xe. Nhân viên ghi nhận khoản tiền mặt còn lại trong chi tiết đơn.

# VietCar - Hệ Thống Cho Thuê Xe Tự Lái (PHP 8 + MVC + MySQL)

## 1. Cấu trúc thư mục chuẩn MVC
```text
autocar/
├── app/
│   ├── Config/
│   │   └── Database.php          # Kết nối PDO Singleton tới MySQL
│   ├── Controllers/
│   │   ├── CarController.php     # Trang chủ tìm kiếm & chi tiết xe
│   │   ├── BookingController.php # Đặt xe, tính tiền, mã giảm giá, hủy chuyến
│   │   ├── AuthController.php    # Đăng ký, đăng nhập, đăng xuất
│   │   ├── CustomerController.php# CRUD khách hàng (admin)
│   │   ├── AccountController.php # CRUD tài khoản (admin)
│   │   ├── SupportController.php # Hỗ trợ khách hàng bằng Gemini
│   │   └── AdminController.php   # Quản trị xe và xem lịch sử hỗ trợ
│   ├── Core/
│   │   ├── Router.php            # Bộ định tuyến URL sạch (Clean URLs)
│   │   ├── Controller.php        # Base Controller render View, redirect, CSRF
│   │   ├── Validator.php         # Kiểm tra dữ liệu khách hàng/tài khoản
│   │   └── helpers.php           # base_url, format_vnd, e(), csrf_field(), current_user()
│   ├── Models/
│   │   ├── CarModel.php          # Truy vấn lọc xe, thêm/xóa xe
│   │   ├── BookingModel.php      # Lưu đơn đặt xe theo tài khoản
│   │   ├── CustomerModel.php     # Truy vấn khách hàng
│   │   ├── AccountModel.php      # Quản lý bảng users (hash/verify mật khẩu)
│   │   ├── AuthModel.php         # Tài khoản và phân quyền
│   │   └── SupportModel.php      # Lịch sử chat MySQL
│   ├── Services/
│   │   └── GeminiService.php     # Tích hợp Gemini API
│   └── Views/
│       ├── layouts/              # Header & Footer dùng chung
│       ├── auth/                 # Đăng ký và đăng nhập
│       ├── customers/            # Danh sách & form khách hàng
│       ├── accounts/             # Danh sách & form tài khoản
│       ├── cars/                 # Giao diện danh sách & chi tiết xe
│       ├── bookings/             # Lịch sử chuyến đi
│       ├── support/              # Chat hỗ trợ
│       └── admin/                # Trang quản trị và lịch sử hỗ trợ
├── database/
│   ├── vietcar.sql               # File tạo bảng & dữ liệu mẫu
│   └── migrations/               # 001 tài khoản/hỗ trợ, 002 khách hàng/quản lý tài khoản
├── scripts/
│   └── create_admin.php          # Tạo tài khoản quản trị đầu tiên
├── tests/
│   ├── bootstrap.php             # CSDL SQLite in-memory cho test
│   ├── ValidatorTest.php
│   ├── CustomerModelTest.php
│   └── AccountModelTest.php
├── composer.json                 # Autoload PSR-4 & PHPUnit
├── phpunit.xml
└── public/
    ├── index.php                 # Front Controller & Autoloader PSR-4
    ├── .htaccess                 # Rewrite URL cho Apache
    ├── css/style.css
    └── js/main.js
```

## 2. Hướng dẫn cài đặt (XAMPP / Laragon)
1. Giải nén thư mục `autocar` vào `htdocs` (XAMPP) hoặc `www` (Laragon).
2. Mở **phpMyAdmin**, tạo CSDL hoặc import trực tiếp tệp `database/vietcar.sql`.
3. Mặc định MySQL dùng `127.0.0.1:3306`, database `vietcar_db`, user `root`, mật khẩu trống. Nếu cấu hình khác, đặt các biến môi trường `VIETCAR_DB_HOST`, `VIETCAR_DB_PORT`, `VIETCAR_DB_NAME`, `VIETCAR_DB_USER`, `VIETCAR_DB_PASS`.
4. Trong phpMyAdmin, chọn database `vietcar_db` rồi import **theo thứ tự**:
   - `database/migrations/001_accounts_support.sql` — bảng `users`, `support_messages`, liên kết `bookings.user_id`.
   - `database/migrations/002_customer_account_management.sql` — bảng `customers`, các cột `status`/`customer_id`/`last_login_at` của `users` và dữ liệu khách hàng mẫu.
5. Tạo admin đầu tiên từ Laragon Terminal/PowerShell sau khi đặt `VIETCAR_ADMIN_EMAIL` và `VIETCAR_ADMIN_PASSWORD` (ít nhất 12 ký tự):
   ```powershell
   $env:VIETCAR_ADMIN_EMAIL = "admin@example.com"
   $env:VIETCAR_ADMIN_PASSWORD = "thay-bang-mat-khau-manh"
   & "C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe" scripts\create_admin.php
   ```
   Đây là giá trị ví dụ; hãy dùng email và mật khẩu riêng. Script không tạo tài khoản nếu email đã tồn tại.
6. Đặt `VIETCAR_GEMINI_API_KEY` trong biến môi trường Windows để bật chatbot, sau đó khởi động lại Laragon để Apache nhận biến. Có thể đặt model bằng `VIETCAR_GEMINI_MODEL` (mặc định `gemini-2.5-flash`). Không đưa API key vào mã nguồn hoặc chia sẻ công khai.
7. Truy cập `http://localhost/autocar/public/` (hoặc `http://localhost/autocar/`). Khách hàng đăng ký qua nút **Đăng ký**; admin đăng nhập bằng tài khoản đã tạo và vào **Quản trị**.

## 3. Quản lý khách hàng & tài khoản
- Sau khi đăng nhập bằng tài khoản `admin`, dùng menu **Khách hàng** và **Tài khoản**.
- `customers`: họ tên, email, điện thoại, CCCD, địa chỉ, trạng thái (`active`/`inactive`); tìm kiếm và lọc theo trạng thái.
- Tài khoản dùng chung bảng `users` với đăng nhập/đăng ký: thêm/sửa/xóa người dùng, đổi vai trò (`user`/`admin`), đặt mật khẩu mới, khóa/mở khóa, liên kết với khách hàng.
- Tài khoản bị khóa không đăng nhập được. Không thể khóa/xóa chính tài khoản đang đăng nhập hoặc admin cuối còn hoạt động.
- Mọi form POST đều bắt buộc CSRF token (`csrf_field()`).

## 4. Kiểm thử (PHPUnit)
Yêu cầu: PHP >= 8.0, Composer, extension PDO SQLite (`pdo_sqlite`).

```bash
composer install
composer test
# hoặc: vendor/bin/phpunit
```

Test dùng CSDL SQLite in-memory, không cần MySQL. Để chạy riêng một file:

```bash
vendor/bin/phpunit tests/AccountModelTest.php
```

