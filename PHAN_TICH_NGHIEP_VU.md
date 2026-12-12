# VietCar — Ghi chú thiết kế và rà soát nghiệp vụ

> Mục 4 ghi lại các rủi ro phát hiện ở lần rà soát ban đầu; trạng thái xử lý hiện tại được cập nhật tại phần bổ sung phía dưới.

## 1. Định hướng giao diện đã áp dụng
- Chuyển sang phong cách tối giản, nền sáng trung tính, xanh lá đậm làm màu nhận diện.
- Giảm cảm giác "dashboard template": bỏ nhãn PHP MVC trên header khách, bỏ nút Quản trị khỏi điều hướng khách, giảm độ bo tròn và bóng đổ.
- Đồng bộ typography, đường viền, input, nút bấm và khoảng cách.
- Làm gọn footer, thay nội dung quảng cáo số lượng xe không có căn cứ.
- Giữ nguyên PHP MVC, URL, tên trường form và phần lớn cấu trúc view để hạn chế ảnh hưởng nghiệp vụ.

## 2. Luồng nghiệp vụ nên giữ
1. Khách xem danh sách xe → lọc xe → xem chi tiết → nhập thời gian thuê và thông tin → tạo đơn.
2. Khách đăng ký/đăng nhập → cập nhật hồ sơ → thông tin hồ sơ được dùng để điền nhanh khi đặt xe.
3. Khách theo dõi đơn thuê và xem thông tin chuyến.
4. Quản trị đăng nhập → xem tổng quan → quản lý xe, màu xe, khách hàng, tài khoản và đơn thuê.
5. Quản trị xem chi tiết đơn → cập nhật trạng thái → theo dõi lịch sử trạng thái.
6. Biên bản bàn giao xe nên giữ nếu quy trình thực tế có giao/nhận xe và cần lưu bằng chứng.

## 3. Luồng/chức năng cần xem xét tinh gọn
- **Màu xe:** giữ trang quản lý màu nếu danh mục màu được tái sử dụng ở form xe và bộ lọc. Nếu chỉ lưu tên màu tự do, nên bỏ màn quản trị riêng và dùng trường chọn đơn giản.
- **Tài khoản và khách hàng:** không gộp hai bảng/màn hình một cách máy móc. Tài khoản dùng để xác thực; khách hàng lưu hồ sơ thuê xe. Tuy nhiên giao diện nên thể hiện rõ quan hệ và tránh tạo hồ sơ khách hàng trùng.
- **Đăng ký tài khoản trước khi đặt:** không nên bắt buộc nếu mục tiêu là đặt xe nhanh. Có thể cho đặt với số điện thoại và gửi mã xác nhận; tài khoản là tùy chọn hoặc tạo sau.
- **Mã giảm giá:** chỉ hiển thị nếu có chiến dịch đang hoạt động, điều kiện áp dụng, giới hạn giảm và thời hạn rõ ràng.
- **Nút/đường dẫn quản trị:** không nên xuất hiện trong điều hướng khách hàng; quản trị truy cập bằng URL riêng và kiểm tra quyền ở server.
- **Biên bản bàn giao:** không nên cho khách truy cập như một trang công khai. Nên gắn vào đơn cụ thể và phân quyền cho nhân viên/quản trị hoặc tài khoản khách đúng chủ đơn.

## 4. Các điểm thiếu hoặc rủi ro phát hiện từ mã nguồn
### Mức nghiêm trọng — cần sửa trước khi triển khai thật
- `BookingController::index()` gọi `getAll()` khi chưa đăng nhập. Người chưa đăng nhập có thể xem toàn bộ đơn thuê; đây là rò rỉ dữ liệu cá nhân.
- `BookingController::cancel()` nhận `booking_id` rồi hủy mà không xác minh đơn thuộc khách đang đăng nhập. Cần xác thực chủ đơn và quyền hủy ở server.
- `inspectionForm()` và `saveInspection()` chỉ kiểm tra đơn tồn tại, chưa kiểm tra quyền quản trị/nhân viên hoặc chủ đơn. Biên bản có thể bị xem/sửa trái phép.
- `BookingController::store()` chưa thấy bước xác minh CSRF trong controller, trong khi đăng nhập/đăng ký có xác minh. Cần bổ sung token và kiểm tra ở server.
- `BookingModel::create()` đặt trạng thái ban đầu là `confirmed`, trong khi hệ thống có trạng thái `pending`. Cần quyết định quy trình: tạo đơn chờ duyệt (`pending`) hay tự động xác nhận; tránh hai cách hiểu.
- Khi đặt xe, controller chỉ chặn xe `maintenance`; chưa thấy kiểm tra trùng lịch theo khoảng `pickup_date`–`return_date`. Có nguy cơ một xe được đặt cho hai khách cùng thời gian.
- Chưa thấy kiểm tra tính hợp lệ thời gian nhận xe trong quá khứ, thời lượng thuê tối đa/tối thiểu hoặc chính sách giờ nhận/trả.
- `BookingModel::getByCustomer()` dùng điều kiện `customer_id = :cid OR customer_phone = :phone`. Cần bảo đảm điều kiện OR được nhóm đúng khi bổ sung thêm bộ lọc; đồng thời không dùng số điện thoại làm cơ chế phân quyền duy nhất.

### Mức cao — cần hoàn thiện nghiệp vụ
- Giá thuê/ bảo hiểm/ phí giao xe đang được tính cố định trong controller (`95.000/ngày`, `100.000/lượt`). Nên đưa cấu hình và chính sách vào dữ liệu hoặc cấu hình tập trung, hiển thị bảng giá trước khi xác nhận.
- `checkPromo()` kiểm tra mã hoạt động nhưng chưa thấy kiểm tra ngày hiệu lực, số lượt, mức giảm tối đa hoặc điều kiện tối thiểu trong đoạn model đã rà soát.
- `getStats()` cộng doanh thu của mọi trạng thái trừ `cancelled`; đơn `pending` không nên mặc nhiên tính là doanh thu đã ghi nhận. Cần phân biệt doanh thu dự kiến và doanh thu thực thu.
- Khi cập nhật trạng thái đơn, cần định nghĩa chuyển trạng thái hợp lệ (ví dụ không chuyển `completed` về `pending`) và kiểm tra lịch xe theo trạng thái.
- Khách chưa đăng nhập hiện được cho xem danh sách toàn bộ đơn qua nhánh `getAll()`. Nếu muốn hỗ trợ tra cứu khách vãng lai, nên tạo trang tra cứu riêng bằng mã đơn + số điện thoại và chỉ trả đúng một đơn.
- Hồ sơ giấy tờ chứa dữ liệu nhạy cảm (CCCD, GPLX). Cần giới hạn quyền xem, bảo vệ file upload, không để URL công khai, kiểm tra loại file/dung lượng và chính sách lưu trữ.

## 5. Đề xuất luồng chuẩn, gọn hơn
**Khách:** Tìm xe → lọc cơ bản → xem chi tiết → chọn ngày nhận/trả → xem tổng tiền → nhập thông tin liên hệ/giấy tờ cần thiết → gửi yêu cầu → nhận mã đơn → theo dõi trạng thái.

**Quản trị:** Tổng quan → Đơn mới chờ xử lý → kiểm tra thông tin và lịch xe → xác nhận/từ chối → giao xe và lập biên bản → hoàn tất/trả xe.

**Danh mục:** Xe và màu xe là dữ liệu vận hành. Khách hàng là hồ sơ thuê. Tài khoản là thông tin đăng nhập. Không tạo hai màn hình làm cùng một nhiệm vụ.

## 6. Những việc chưa tự ý thay đổi
Bản cập nhật này tập trung vào giao diện và ghi chú rà soát. Các điểm bảo mật/đặt xe nêu trên cần được sửa có kiểm thử dữ liệu và quyền truy cập; không nên thay đổi âm thầm chỉ bằng CSS vì có thể ảnh hưởng dữ liệu thật.


---

# PHẦN BỔ SUNG – KẾT QUẢ HOÀN THIỆN NGHIỆP VỤ

## 1. Luồng đặt xe sau khi sửa

1. Khách đăng ký/đăng nhập bằng tài khoản có vai trò `customer`.
2. Khách hoàn thiện hồ sơ: họ tên, điện thoại, CCCD và giấy phép lái xe.
3. Khách chọn xe và khoảng thời gian nhận/trả.
4. Máy chủ tự lấy giá thuê từ CSDL, không tin giá gửi từ trình duyệt.
5. Hệ thống tính số ngày, phí bảo hiểm, phí giao xe và khuyến mãi.
6. Hệ thống mở transaction, khóa bản ghi xe (`SELECT ... FOR UPDATE`) và kiểm tra khoảng thời gian giao nhau với đơn `pending`/`confirmed`.
7. Nếu trùng lịch, xe bảo dưỡng hoặc dữ liệu không hợp lệ thì không tạo đơn.
8. Nếu hợp lệ, tạo đơn trạng thái `pending` và ghi nhật ký trạng thái.
9. Nhân viên/quản trị viên xác nhận hoặc hủy đơn.
10. Nhân viên lập biên bản bàn giao/nhận xe. Chỉ đơn đã xác nhận mới được lập biên bản.
11. Chỉ cho phép chuyển sang `completed` khi đã có biên bản.

## 2. Ma trận quyền

| Chức năng | Khách hàng | Nhân viên | Quản trị viên |
|---|---:|---:|---:|
| Xem danh sách xe đang sẵn sàng | Có | Có | Có |
| Đặt xe | Có | Không | Không |
| Xem đơn thuê | Chỉ đơn của mình | Tất cả | Tất cả |
| Hủy đơn | Đơn của mình, pending/confirmed | Theo quyền nghiệp vụ | Có |
| Quản lý xe | Không | Có | Có |
| Quản lý khách hàng | Hồ sơ của mình | Có | Có |
| Quản lý đơn và biên bản | Không | Có | Có |
| Quản lý tài khoản | Không | Không | Có |
| Quản lý danh mục màu | Không | Không | Có |

## 3. Các biện pháp đã bổ sung

- Kiểm tra phiên đăng nhập và trạng thái tài khoản trên các trang quản trị.
- Chỉ tài khoản `customer` mới đăng nhập được khu vực khách hàng.
- Bảo vệ các form POST bằng CSRF token, bao gồm đăng xuất.
- Đăng xuất chuyển sang POST để tránh bị kích hoạt bằng liên kết GET.
- Khách không thể đọc danh sách đơn toàn hệ thống hoặc hủy đơn không thuộc hồ sơ của mình.
- Chống đặt trùng khoảng thời gian bằng transaction và khóa dòng xe.
- Mã đơn dùng chuỗi ngẫu nhiên, giảm khả năng trùng mã.
- Kiểm tra chuyển trạng thái theo luồng hợp lệ; trạng thái `completed` và `cancelled` là trạng thái kết thúc.
- Không cho nhân viên tạo/nâng tài khoản khách hàng thành quản trị viên.
- Không cho khóa/xóa quản trị viên cuối cùng đang hoạt động.
- Doanh thu chỉ cộng các đơn `completed`.
- CCCD/GPLX mới tải lên được lưu ngoài thư mục public và chỉ đọc qua route kiểm tra quyền.
- Bỏ API mô phỏng GPS vì dữ liệu di chuyển ngẫu nhiên không đại diện cho vị trí xe thực.
- Cấu hình session cookie HttpOnly, SameSite và các HTTP security headers cơ bản.

## 4. Hạng mục chưa tích hợp – cần trình bày đúng khi bảo vệ

Các hạng mục dưới đây chưa được triển khai như một dịch vụ thực tế:
- MoMo sandbox đã được nối trong mã nguồn, nhưng chưa xác thực giao dịch end-to-end do cần credentials merchant và callback HTTPS công khai. Chưa cấu hình MoMo production.
- Gửi email, SMS hoặc OTP xác minh số điện thoại.
- GPS/telematics trực tuyến từ thiết bị trên xe.
- Hợp đồng điện tử và ký số.
- Tự động nhắc lịch trả xe qua nền tảng bên ngoài.

Không trình bày các hạng mục này như chức năng đã chạy. Có thể đưa vào phần hướng phát triển.

Trang quên mật khẩu hiện chỉ là giao diện demo, chưa phát email/SMS hoặc cho đổi mật khẩu.

## 5. Kiểm thử thủ công bắt buộc

| Mã | Ca kiểm thử | Kết quả mong đợi |
|---|---|---|
| TC01 | Đăng nhập sai mật khẩu | Không tạo phiên đăng nhập |
| TC02 | Khách A truy cập đơn khách B | Bị từ chối/không tìm thấy |
| TC03 | Khách A gửi POST hủy đơn khách B | Không hủy được |
| TC04 | Gửi form thiếu CSRF | Bị từ chối |
| TC05 | Đặt xe trong thời gian đã có đơn pending | Không tạo đơn mới |
| TC06 | Đặt xe trong thời gian đã có đơn confirmed | Không tạo đơn mới |
| TC07 | Đặt xe đang bảo dưỡng | Không tạo đơn |
| TC08 | Đặt xe hợp lệ | Đơn ở trạng thái pending |
| TC09 | Nhân viên mở quản lý tài khoản | Bị từ chối |
| TC10 | Nhân viên tạo tài khoản admin từ hồ sơ khách | Không được nâng quyền |
| TC11 | Hoàn thành đơn chưa có biên bản | Không cho phép |
| TC12 | Khách truy cập tài liệu của khách khác | HTTP 403 |
| TC13 | Khóa quản trị viên cuối cùng | Không cho phép |
| TC14 | Đăng xuất bằng GET | Không đăng xuất |
| TC15 | Đăng xuất bằng form POST có CSRF | Hủy phiên đăng nhập |

## 6. Cập nhật yêu cầu và phạm vi bàn giao

### Đã nối trong mã nguồn
- Phiên bản xe lưu riêng `car_id`, màu, biển số, loại biển, ảnh và trạng thái hoạt động; mỗi biển số khác rỗng chỉ xuất hiện một lần.
- Trang chi tiết cho chọn phiên bản; ảnh, màu, biển số và mã gửi lên đơn cùng thay đổi. Ảnh phiên bản có điều khiển trước/sau, dấu vị trí và tự chuyển 4,5 giây.
- Đơn lưu `variant_id` và snapshot màu/biển số, để đổi phiên bản về sau không làm thay đổi thông tin đã đặt.
- Transaction đặt xe khóa xe, xác nhận phiên bản còn hoạt động và ngăn lịch giao nhau theo phiên bản. Đơn cũ chưa gắn phiên bản được xử lý như đơn giữ toàn xe.
- Quản trị có thể thêm/sửa/tắt/xóa phiên bản; phiên bản đã có đơn được bảo vệ khỏi xóa. Thêm xe mới tự tạo phiên bản mặc định.
- Danh sách xe có tìm kiếm, sắp xếp theo giá/ngày cập nhật và phân trang; trang Admin có các trạng thái `pending`, `confirmed`, `in_rental`, `completed`, `cancelled`, `rejected`.
- Đăng nhập Admin chấp nhận email; đăng nhập khách/Admin xóa phiên quyền của vai trò còn lại để tránh chia sẻ session giữa hai khu vực.
- `database/seed_admin.php` dùng `password_hash()`, nhưng hiện ghi đè mật khẩu/role tài khoản trùng mỗi lần chạy; không chạy trên production trước khi sửa.

### Hạng mục còn giới hạn hoặc cần cấu hình thực tế
- `database/vietcar.sql` là bộ cài mới có dữ liệu minh họa và có lệnh DROP; không dùng để nâng cấp hệ thống đang có dữ liệu. Dùng migration riêng cho database hiện hữu.
- Migration phiên bản là script chạy một lần. Biển số bị trùng trong dữ liệu cũ được để trống trong bản phiên bản để quản trị viên xử lý, không xóa hoặc sửa bản ghi cũ.
- Phí bảo hiểm, phí giao xe và quy tắc ngày thuê vẫn là chính sách cố định trong mã; chưa có màn hình cấu hình giá.
- Dashboard doanh thu đang lấy tổng tiền của đơn `completed`, không phải đối soát giao dịch ngân hàng. Chưa có cổng thanh toán, SMS/email/OTP, GPS thiết bị hoặc hợp đồng điện tử.
- Danh mục khuyến mãi hiện có kiểm tra mã khi đặt nhưng chưa có màn hình quản trị chương trình khuyến mãi.
- Chưa có kiểm thử tích hợp tự động cho MySQL/XAMPP; cần chạy migration, seed và các ca TC trên database cục bộ trước khi demo.

---

# GIAI ĐOẠN 1 — KIỂM KÊ VÀ RÀ SOÁT SOURCE (08/12/2026)

## Phạm vi và trạng thái môi trường
- Kiểm kê 51 file PHP, 4 file JavaScript, 3 CSS, 4 SQL và các file cấu hình/tài liệu.
- CSDL phát triển MySQL 8.0.30 hiện có 16 xe, 36 phiên bản, 5 đơn, 5 tài khoản, 5 hồ sơ khách, 8 màu, 2 khuyến mãi; 5/5 đơn có nhật ký trạng thái và liên kết phiên bản hợp lệ.
- Có 4 hồ sơ khách còn URL ảnh CCCD mẫu `placehold.co`; chúng không thể dùng để so khớp mặt thật.
- Không tìm thấy thư mục hoặc runner kiểm thử tự động; chưa chạy bất kỳ lệnh migration/import/seed nào trong đợt rà soát này.

## Chức năng hiện có đã xác nhận từ mã nguồn
- PHP MVC tự xây dựng, PDO prepared statements, session có `HttpOnly`, `SameSite=Lax`, CSRF trên form POST, `password_hash()`/`password_verify()`.
- Đăng nhập khách/admin, đăng ký khách, hồ sơ, tải giấy tờ, tìm/lọc/sắp xếp/phân trang xe, chi tiết xe/phiên bản, đặt/hủy đơn, quản trị xe/khách/tài khoản/màu/đơn, nhật ký trạng thái và biên bản kiểm tra xe.
- Tạo đơn dùng transaction, khóa dòng xe, tính lại tiền thuê từ giá trong CSDL, và kiểm tra khoảng thời gian giao nhau cho đơn pending/confirmed/in_rental.
- Upload xe kiểm tra MIME và giới hạn 5 MB; tài liệu khách lưu ngoài `public/` và route đọc kiểm tra chủ hồ sơ/quyền admin.

## Vấn đề cần xử lý trước khi triển khai thật
1. **Giấy tờ khách hàng:** form hồ sơ vẫn nhận đường dẫn `identity_front`/các giấy tờ từ POST; route tài liệu lại tin đường dẫn lưu trong hồ sơ. Chủ tài khoản có thể tự gán đường dẫn file riêng tư khác nếu biết tên file, tạo rủi ro IDOR. Chỉ nhận đường dẫn do server sinh sau upload; không cho khách nhập đường dẫn file.
2. **Đặt xe:** model chỉ từ chối xe `maintenance`, không từ chối trạng thái `rented` thủ công khi không có lịch hợp lệ; trang chi tiết vẫn nhận POST trực tiếp. Cần xác định xe thuê thủ công thì khóa toàn thời gian hay cần lịch cụ thể.
3. **Xác minh mặt:** `face_verified` là hidden field do trình duyệt gửi, người dùng có thể tự sửa. So khớp local không có liveness và không phải xác thực bảo mật phía server; không được dùng như bằng chứng định danh production khi vẫn giữ yêu cầu không gửi ảnh lên server.
4. **Tài khoản mặc định:** `database/seed_admin.php` đặt lại mật khẩu đã biết `123456` mỗi lần chạy và không giới hạn CLI; migration cũ còn tạo `admin/admin123`. Cần bootstrap một lần, không reset tài khoản có sẵn và hướng dẫn đổi secret.
5. **Migration/dữ liệu:** `vietcar.sql` có DROP, chỉ dành cho database cài mới. `admin_update.sql` là migration cũ, có cập nhật plate/tọa độ mẫu và thêm trạng thái booking cũ; `upgrade_2026.sql` có enum cũ. Không chạy các file này tùy tiện trên CSDL hiện tại; cần một quy trình migration rõ phiên bản và backup.
6. **Quản lý giấy tờ:** thay/xóa hồ sơ không dọn file private cũ; upload hồ sơ được move trước khi mọi validation kết thúc nên lỗi form có thể để file mồ côi. Một số màn Admin nhận URL giấy tờ công khai thay vì upload private.
7. **Nghiệp vụ còn thiếu:** quên mật khẩu, xác nhận mật khẩu/nhập mật khẩu hiện tại khi đổi, giới hạn brute-force; yêu thích, đánh giá, thông báo; điểm nhận/trả riêng; lịch sử và chi phí bảo dưỡng; quản lý khuyến mãi/giới hạn lượt; thanh toán và đối soát; lịch sử thanh toán; hợp đồng PDF; biên bản giao và nhận riêng; export Excel.
8. **Giá và báo cáo:** phí bảo hiểm 95.000/ngày và giao xe 100.000 đang hard-code. Dashboard cộng đơn `completed` như doanh thu dù chưa có trạng thái thanh toán; doanh thu theo tháng dùng ngày tạo đơn, top xe đếm cả đơn hủy/từ chối.
9. **Toàn vẹn vận hành:** màu xe đổi tên chỉ đồng bộ `cars`, không đồng bộ `car_variants`; màn màu đếm xe ở `cars` nhưng không đếm variant. Biên bản hiện một bảng chung, không phân biệt bàn giao/nhận lại, và hoàn thành đơn chỉ cần có bất kỳ một biên bản.
10. **Triển khai/hiệu năng:** DB mặc định `root` không mật khẩu nếu thiếu env; bảng màu/cột bảo dưỡng còn tự DDL trong request và nuốt lỗi; Tailwind/Font Awesome/font tải từ CDN; nhiều bảng Admin chưa phân trang; chưa có CSP hoặc rate limit.

## Kiểm tra đã chạy trong giai đoạn 1
- PHP lint: 51/51 file đạt; JavaScript `node --check`: 4/4 file đạt.
- POST form scan tĩnh: các form trong `app/Views` đều có `csrf_field()`.
- Trình duyệt: trang chủ, chi tiết xe, login khách và login admin không tràn ngang ở viewport 390 px.
- Kiểm tra CSDL chỉ đọc; không thay đổi dữ liệu. Chưa thực hiện đặt/hủy đơn, CRUD, thanh toán hoặc upload giấy tờ thật.

## Thứ tự triển khai tiếp theo
1. Sửa các rủi ro sở hữu giấy tờ, đăng nhập/đổi mật khẩu, booking state và bootstrap tài khoản.
2. Bổ sung chức năng khách hàng và admin theo ưu tiên nghiệp vụ.
3. Thêm persistence/integration an toàn cho thanh toán, hợp đồng, notification và báo cáo; không giả lập thanh toán thành công.
4. Nâng cấp UI sau khi logic ổn định; kiểm thử trên CSDL thử nghiệm và cập nhật hướng dẫn hosting.

## GIAI ĐOẠN 2 — SỬA LỖI BẢO MẬT ƯU TIÊN (đang triển khai)

### Đã sửa
- `CustomerAuthController` bỏ qua mọi đường dẫn giấy tờ gửi từ hồ sơ khách; `profile.php` chỉ cho tải file. Route tài liệu chặn các file được hồ sơ khách khác tham chiếu.
- Đổi mật khẩu yêu cầu mật khẩu hiện tại và xác nhận mật khẩu mới; các trường password không được lưu vào old input.
- `BookingController` không trả lỗi PDO/runtime cho khách; lỗi ngoài danh sách nghiệp vụ ghi server log và hiển thị thông báo chung.
- `BookingModel` từ chối trạng thái `rented` không có đơn đang diễn ra; `CarModel` tính `in_rental` khi kiểm tra lịch bảo dưỡng.
- `seed_admin.php` giới hạn CLI, không sửa tài khoản đã có; bootstrap mới cần secret môi trường tối thiểu 16 ký tự.
- `Database.php` yêu cầu đủ DB env và user khác `root` khi `APP_ENV=production`.
- `README.md` cập nhật cảnh báo dữ liệu demo/migration, cấu hình production và giới hạn xác minh mặt phía trình duyệt.

### Đã kiểm tra sau sửa
- PHP lint 51/51 và JavaScript syntax 4/4 đạt.
- Chạy seed trên CSDL phát triển có admin hiện hữu: thông báo credentials không bị thay đổi.
- Kiểm tra `APP_ENV=production` khi thiếu DB env: ứng dụng dừng với thông báo cấu hình chung, không kết nối bằng root mặc định.

### Còn trong giai đoạn này
- Dọn file upload private mồ côi theo cách không xóa nhầm file đang dùng.
- Thêm giới hạn thử đăng nhập.
- Hoàn thiện kiểm thử nghiệp vụ trong database thử nghiệm trước khi chuyển sang tính năng mới.

## GIAI ĐOẠN 3 — TÍNH NĂNG KHÁCH HÀNG (đang triển khai)

### Đã triển khai trong đợt này
- Thêm migration chỉ tạo bảng `customer_favorites`, có khóa ngoại cascade riêng; đã áp dụng trên CSDL phát triển sau khi xác nhận kiểu khóa INT và không ghi/sửa dữ liệu hiện có.
- Khách đăng nhập có thể lưu/bỏ lưu xe từ trang chi tiết, mở trang danh sách yêu thích và truy cập danh sách từ header.
- Endpoint kiểm tra vai trò/trạng thái tài khoản, đồng bộ customer ID trong session, kiểm tra CSRF và giới hạn redirect nội bộ.

### Kiểm chứng
- PHP lint 54/54 và JavaScript 4/4 đạt; scan CSRF không phát hiện form POST thiếu token.
- Kiểm tra model add/list/remove với một cặp khách/xe hiện hữu; fixture mới được dọn ngay, dòng có sẵn được giữ nguyên; xe không tồn tại bị từ chối.
- Trình duyệt: đăng nhập khách mẫu, thêm xe trên trang chi tiết và xác nhận xe xuất hiện tại `/favorites`; xóa fixture thử sau khi kiểm chứng. Truy cập `/favorites` khi chưa đăng nhập được chuyển về login.
- Chưa xác minh thao tác bỏ lưu bằng trình duyệt và chưa thực hiện kiểm thử production.

### Còn thiếu trong nhóm khách hàng
- Quên mật khẩu qua email (cần SMTP/secret thực tế), yêu thích theo bộ lọc đã chọn, đánh giá sau đơn hoàn thành, thông báo, điểm giao/trả riêng, lịch sử trạng thái phía khách và quy tắc hủy chi tiết.
- Không có test runner tự động; các ca tạo đơn/booking/payment chưa được thực thi trong giai đoạn này.
