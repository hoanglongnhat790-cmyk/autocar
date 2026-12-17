<?php
function env_value(string $key, mixed $default = null): mixed {
    $value = getenv($key);
    return $value === false ? $default : $value;
}

function app_base_path(): string {
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    if ($scriptDir === '') {
        return '';
    }
    $requestPath = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if ($requestPath === $scriptDir || str_starts_with($requestPath, $scriptDir . '/')) {
        return $scriptDir;
    }
    if (str_ends_with($scriptDir, '/public')) {
        $parentDir = rtrim(substr($scriptDir, 0, -strlen('/public')), '/');
        if ($parentDir === '' || $requestPath === $parentDir || str_starts_with($requestPath, $parentDir . '/')) {
            return $parentDir;
        }
    }
    return $scriptDir;
}

function base_url(string $path = ''): string {
    $base = app_base_path();
    return $base . '/' . ltrim($path, '/');
}

function current_local_uri(): string {
    $uri = (string)($_SERVER['REQUEST_URI'] ?? '/');
    $parts = parse_url($uri);
    if (!is_array($parts)) {
        return '/';
    }

    $path = (string)($parts['path'] ?? '/');
    $base = app_base_path();
    if ($base !== '' && ($path === $base || str_starts_with($path, $base . '/'))) {
        $path = substr($path, strlen($base)) ?: '/';
    }
    if (!str_starts_with($path, '/') || str_starts_with($path, '//')) {
        $path = '/';
    }

    return $path . (isset($parts['query']) ? '?' . $parts['query'] : '');
}

function media_url(?string $path, string $fallback = ''): string {
    $value = trim((string)$path);
    if ($value === '') {
        return $fallback;
    }
    if (preg_match('#^(https?:)?//#i', $value) || str_starts_with($value, 'data:')) {
        return $value;
    }
    return base_url($value);
}


function customer_document_url(?string $path, int $customerId): string {
    $value = trim((string)$path);
    if ($value === '') return '';
    if (str_starts_with($value, 'private/customer_docs/') || str_starts_with($value, 'uploads/customers/')) {
        return base_url('/customer-document?customer_id=' . $customerId . '&file=' . rawurlencode(basename($value)));
    }
    return media_url($value);
}

function format_vnd(int $amount): string {
    return number_format($amount, 0, ',', '.') . 'đ';
}

function current_language(): string {
    return ($_SESSION['language'] ?? 'vi') === 'en' ? 'en' : 'vi';
}

function t(string $text): string {
    if (current_language() !== 'en') {
        return $text;
    }
    if (str_starts_with($text, 'Thanh toán - đơn #')) {
        return 'Payment - booking #' . substr($text, strlen('Thanh toán - đơn #'));
    }
    $carTitleSuffix = ' - Chi tiết & Đặt xe tự lái';
    if (str_ends_with($text, $carTitleSuffix)) {
        return substr($text, 0, -strlen($carTitleSuffix)) . ' - Details & Booking';
    }

    static $translations = [
        'Tìm xe' => 'Find a car',
        'Tra cứu đơn' => 'My bookings',
        'Đơn thuê' => 'Bookings',
        'Đơn thuê của tôi - VietCar' => 'My bookings - VietCar',
        'Yêu thích' => 'Favorites',
        'Hồ sơ' => 'Profile',
        'Trang chủ' => 'Home',
        'Đăng xuất' => 'Log out',
        'Đăng nhập' => 'Log in',
        'Tạo tài khoản' => 'Create account',
        'Tạo tài khoản khách hàng' => 'Create customer account',
        'VietCar - Thuê Xe Tự Lái Hà Nội' => 'VietCar - Self-drive car rental in Hanoi',
        'Đăng nhập VietCar' => 'Log in to VietCar',
        'Đăng ký tài khoản khách hàng - VietCar' => 'Create a customer account - VietCar',
        'Quên mật khẩu - VietCar' => 'Forgot password - VietCar',
        'Quên mật khẩu' => 'Forgot password',
        'Thanh toán - đơn #' => 'Payment - booking #',
        'Hồ sơ & Giấy tờ khách hàng - VietCar' => 'Customer profile & documents - VietCar',
        'VietCar - Thuê Xe Tự Lái Hà Nội' => 'VietCar - Self-drive car rental in Hanoi',
        'Đăng ký tài khoản khách hàng - VietCar' => 'Create a customer account - VietCar',
        'Quên mật khẩu - VietCar' => 'Forgot password - VietCar',
        'Thuê xe tự lái đơn giản, minh bạch và thuận tiện.' => 'Simple, transparent, and convenient self-drive car rental.',
        'Tìm xe phù hợp' => 'Find the right car',
        'Danh sách cá nhân' => 'Personal list',
        'Xe yêu thích' => 'Favorite cars',
        'VietCar đồng hành cùng bạn' => 'VietCar is here for you',
        'Thuê xe dễ dàng, an tâm trên mọi hành trình' => 'Easy, worry-free car rental for every journey',
        'Nhiều lựa chọn phù hợp' => 'Options for every need',
        'Dễ dàng tìm xe theo hãng, mức giá và nhu cầu của bạn.' => 'Find a car by make, price, and what you need.',
        'Thông tin rõ ràng' => 'Clear information',
        'Xem trước giá thuê, tiện nghi và thông tin từng xe.' => 'Review rental prices, amenities, and car details.',
        'Đặt xe thuận tiện' => 'Convenient booking',
        'Chọn lịch trình phù hợp và theo dõi yêu cầu thuê xe dễ dàng.' => 'Choose your schedule and easily track your rental request.',
        'Tìm chiếc xe dành cho bạn' => 'Find the right car for you',
        'xe đã lưu' => 'saved cars',
        'Tìm xe' => 'Find a car',
        'Tra cứu đơn' => 'My bookings',
        'Chưa có xe yêu thích' => 'No favorite cars yet',
        'Lưu những mẫu xe bạn quan tâm để xem lại sau.' => 'Save cars you are interested in and come back to them later.',
        'Khám phá xe' => 'Explore cars',
        'Bỏ lưu' => 'Remove',
        'Xe sẵn sàng' => 'Available cars',
        'Bộ lọc nâng cao' => 'Advanced filters',
        'Đặt lại' => 'Reset',
        'Hãng xe' => 'Make',
        'Giá tối đa / ngày' => 'Maximum price / day',
        'Lọc theo mức giá này' => 'Apply price filter',
        'Nhiên liệu' => 'Fuel',
        'Tất cả' => 'All',
        'Màu xe' => 'Color',
        'Tính năng nổi bật' => 'Key features',
        'Tìm tên xe, hãng hoặc khu vực' => 'Search by car, make, or location',
        'Mới cập nhật' => 'Recently added',
        'Giá thấp đến cao' => 'Price: low to high',
        'Giá cao đến thấp' => 'Price: high to low',
        'Tìm xe' => 'Search',
        'xe phù hợp' => 'matching cars',
        'Không tìm thấy xe phù hợp với bộ lọc nâng cao.' => 'No cars match these filters.',
        'Xóa bộ lọc' => 'Clear filters',
        'Xem chi tiết' => 'View details',
        'chỗ' => 'seats',
        'Đời ' => 'Model year ',
        'Quay lại danh sách xe' => 'Back to cars',
        'Thông số chi tiết xe' => 'Car specifications',
        'Số ghế' => 'Seats',
        'Hộp số' => 'Transmission',
        'Tiêu hao' => 'Fuel consumption',
        'Màu ngoại thất' => 'Exterior color',
        'Năm sản xuất' => 'Year',
        'Số ODO' => 'Mileage',
        'Biển số' => 'License plate',
        'Đang cập nhật' => 'To be updated',
        'Tính năng & Tiện nghi' => 'Features & amenities',
        'Giấy tờ & Pháp lý xe' => 'Vehicle documents',
        'Hạn đăng kiểm' => 'Inspection valid until',
        'Hạn bảo hiểm' => 'Insurance valid until',
        'Còn hiệu lực' => 'Valid',
        'Đã mua bảo hiểm' => 'Insured',
        'Giấy tờ khách thuê cần chuẩn bị' => 'Documents required from renters',
        'Căn cước công dân (CCCD)' => 'National ID',
        'Bản gốc gắn chip hoặc VNeID định danh mức 2 để đối chiếu khi nhận xe.' => 'Original chip-enabled ID or Level 2 VNeID is required for verification at pickup.',
        'Giấy phép lái xe (GPLX)' => 'Driver’s license',
        'Bằng lái hạng B1/B2 trở lên còn hiệu lực theo quy định.' => 'A valid Vietnamese B1/B2 license or higher is required.',
        'Khu vực giao nhận xe' => 'Pickup and delivery area',
        'Xe đang được bảo dưỡng và tạm thời không nhận đặt thuê.' => 'This car is under maintenance and is temporarily unavailable.',
        'Xe hiện chưa có phiên bản màu/biển số đang hoạt động để đặt thuê.' => 'No active color and license-plate variants are available for this car.',
        'Chọn màu xe và biển số *' => 'Choose a car color and license plate *',
        'Biển số đang cập nhật' => 'License plate to be updated',
        'Nhận xe *' => 'Pickup *',
        'Trả xe *' => 'Return *',
        'Phương thức thanh toán' => 'Payment method',
        'SePay — cọc trước 20%' => 'SePay — 20% deposit',
        'Phần còn lại thanh toán tiền mặt khi nhận xe.' => 'Pay the remaining balance in cash at pickup.',
        'SePay — thanh toán toàn bộ' => 'SePay — pay in full',
        'Chuyển khoản 100% tổng tiền qua mã QR.' => 'Pay the full amount by scanning the QR code.',
        'Tiền mặt — cọc 20% qua SePay' => 'Cash — pay a 20% deposit via SePay',
        'Cọc chuyển khoản; 80% còn lại trả tiền mặt khi nhận xe.' => 'Pay the deposit by bank transfer and the remaining 80% in cash at pickup.',
        'Xác minh khuôn mặt (có thể bỏ qua)' => 'Face verification (optional)',
        'Bỏ qua bước xác minh khuôn mặt.' => 'Skip face verification.',
        'Mở camera' => 'Open camera',
        'Quét và so khớp' => 'Scan and match',
        'Họ và tên khách thuê *' => 'Renter’s full name *',
        'Số điện thoại liên lạc *' => 'Phone number *',
        'Email' => 'Email',
        'Số CCCD' => 'National ID number',
        'Số bằng lái (GPLX) *' => 'Driver’s license number *',
        'Hạng GPLX' => 'License class',
        'Chọn hạng' => 'Select a class',
        'Địa chỉ liên hệ' => 'Address',
        'Hình thức nhận xe' => 'Pickup method',
        'Nhận tại vị trí xe (Miễn phí)' => 'Pick up at the car location (free)',
        'Giao xe tận nơi nội thành (+100.000đ)' => 'Delivery within the city (+100,000 VND)',
        'Mã khuyến mãi (nếu có)' => 'Promo code (optional)',
        'Nhập mã giảm giá nếu có' => 'Enter a promo code',
        'Thời gian thuê:' => 'Rental period:',
        'ngày' => 'days',
        'Tiền thuê xe:' => 'Rental fee:',
        'Bảo hiểm chuyến đi (95k/ngày):' => 'Trip insurance (95,000 VND/day):',
        'Phí giao nhận:' => 'Delivery fee:',
        'Tổng thanh toán dự kiến:' => 'Estimated total:',
        'Xác nhận đặt xe ngay' => 'Confirm booking',
        'Các xe khác bạn có thể quan tâm' => 'You may also like',
        'Xe đã có người đặt' => 'Car unavailable',
        'Vui lòng chọn khung giờ khác hoặc tìm một xe khác.' => 'Please choose another time or find a different car.',
        'Chọn lịch khác' => 'Choose another time',
        'Xem xe khác' => 'Browse other cars',
        'Lịch sử đặt xe & Chuyến của tôi' => 'Booking history & my trips',
        'Hiển thị các chuyến đi gắn với hồ sơ tài khoản của bạn.' => 'Showing trips linked to your account.',
        'Đăng nhập để chỉ xem các chuyến đi của riêng bạn và tự động điền hồ sơ.' => 'Log in to view your trips and automatically fill in your details.',
        'Hồ sơ của tôi' => 'My profile',
        'Đặt xe mới' => 'Book a car',
        'Chưa có đơn đặt xe nào trên hệ thống.' => 'You have no bookings yet.',
        'Phiên bản:' => 'Variant:',
        'Biển số:' => 'License plate:',
        'Nhận:' => 'Pickup:',
        'Trả:' => 'Return:',
        'Khách:' => 'Renter:',
        'SĐT:' => 'Phone:',
        'Thanh toán:' => 'Payment:',
        'Đã trả' => 'Paid',
        'Còn lại' => 'Remaining',
        'Đã giảm:' => 'Discount:',
        'Hủy chuyến' => 'Cancel booking',
        'Xác nhận hủy đơn đặt xe này?' => 'Are you sure you want to cancel this booking?',
        'Xe yêu thích' => 'Favorite cars',
        'Đăng nhập VietCar' => 'Log in to VietCar',
        'Khách hàng, nhân viên và quản trị viên đăng nhập tại đây.' => 'Customers, staff, and administrators can log in here.',
        'Email, số điện thoại hoặc tên đăng nhập' => 'Email, phone number, or username',
        'Mật khẩu' => 'Password',
        'Quên mật khẩu?' => 'Forgot password?',
        'Tài khoản quản trị demo (nhấn để điền)' => 'Demo administrator account (click to fill in)',
        'Về trang thuê xe' => 'Back to car rentals',
        'Tạo tài khoản VietCar' => 'Create a VietCar account',
        'Dùng email hoặc số điện thoại để đăng nhập. Bạn có thể bổ sung hồ sơ sau.' => 'Sign in with your email or phone. You can complete your profile later.',
        'Email hoặc số điện thoại' => 'Email or phone number',
        'Dùng email hợp lệ hoặc số di động Việt Nam; thông tin này dùng để đăng nhập.' => 'Enter a valid email or Vietnamese mobile number. You will use it to sign in.',
        'Xác nhận mật khẩu' => 'Confirm password',
        'Tối thiểu 6 ký tự' => 'At least 6 characters',
        'Nhập lại mật khẩu' => 'Re-enter your password',
        'Đã có tài khoản?' => 'Already have an account?',
        'Nhập email hoặc số điện thoại đã đăng ký.' => 'Enter the email or phone number linked to your account.',
        'Chế độ demo: giao diện chưa gửi email/SMS và chưa đổi mật khẩu.' => 'Demo only: no email/SMS will be sent and your password will not be changed.',
        'Gửi hướng dẫn khôi phục' => 'Send recovery instructions',
        'Quay lại đăng nhập' => 'Back to log in',
        'Tài khoản:' => 'Account:',
        'Hệ thống quản lý cho thuê xe tự lái' => 'Self-drive rental management system',
        'Quản lý đội xe & hồ sơ giấy tờ' => 'Manage vehicles and documents',
        'Khách hàng, CCCD & bằng lái xe' => 'Customers, IDs, and driver’s licenses',
        'Đơn thuê & cập nhật trạng thái' => 'Bookings and status updates',
        'Khách hàng, nhân viên và quản trị viên đăng nhập tại đây.' => 'Customers, staff, and administrators can log in here.',
        'Email, số điện thoại hoặc tên đăng nhập' => 'Email, phone number, or username',
        'ban@example.com hoặc 0912345678' => 'name@example.com or +1 202 555 0123',
        'Tài khoản quản trị demo (nhấn để điền)' => 'Demo administrator account (click to fill in)',
        'Về trang thuê xe' => 'Back to car rentals',
        'Dùng email hoặc số điện thoại để đăng nhập. Bạn có thể bổ sung hồ sơ sau.' => 'Sign in with email or phone. You can complete your profile later.',
        'Dùng email hợp lệ hoặc số di động Việt Nam; thông tin này dùng để đăng nhập.' => 'Use a valid email address or phone number with country code. You will use it to sign in.',
        'Tối thiểu 6 ký tự' => 'At least 6 characters',
        'Nhập lại mật khẩu' => 'Re-enter your password',
        'Đã có tài khoản?' => 'Already have an account?',
        'Nhập email hoặc số điện thoại đã đăng ký.' => 'Enter the email or phone number linked to your account.',
        'Chế độ demo: giao diện chưa gửi email/SMS và chưa đổi mật khẩu.' => 'Demo only: no email/SMS will be sent and your password will not be changed.',
        'Gửi hướng dẫn khôi phục' => 'Send recovery instructions',
        'Tài khoản của bạn đã sẵn sàng. Hãy bổ sung thông tin cá nhân và giấy tờ bên dưới khi thuận tiện.' => 'Your account is ready. Add your personal details and documents below when convenient.',
        'Tên khách hàng & Thông tin liên lạc' => 'Customer & contact information',
        'Họ và tên khách hàng *' => 'Full name *',
        'Số nhà, đường, quận/huyện, thành phố' => 'Street address, district, city',
        'Số bằng lái *' => 'Driver’s license / permit number *',
        'Nhập mật khẩu hiện tại' => 'Enter your current password',
        'Nhập lại mật khẩu mới' => 'Re-enter your new password',
        'Lưu thông tin vào hệ thống' => 'Save profile',
        'Chuyến của tôi (' => 'My trips (',
        'VND paid' => 'Paid in VND',
        'VND remaining' => 'Remaining in VND',
        'Exact amount to pay in VND:' => 'Exact amount to pay in VND:',
        'Estimated equivalent' => 'Estimated equivalent',
        'Remaining in VND:' => 'Remaining in VND:',
        'Đặt cọc' => 'deposit',
        'toàn bộ' => 'paid in full',
        'Thanh toán cọc' => 'Pay deposit',
        'Thanh toán' => 'Payment',
        'thanh toán tiền mặt khi nhận xe.' => 'payable in cash at pickup.',
        'trả tiền mặt khi nhận xe.' => 'payable in cash at pickup.',
        'tiền mặt' => 'cash',
        'nhân viên đã ghi nhận' => 'staff recorded',
        'SePay đã nhận' => 'Received by SePay',
        'MoMo đã nhận' => 'Received by MoMo',
        'Mã giao dịch:' => 'Transaction reference:',
        'Thanh toán toàn bộ bằng chuyển khoản' => 'Pay the full amount by bank transfer',
        'Thanh toán toàn bộ qua MoMo' => 'Pay the full amount via MoMo',
        'Cọc chuyển khoản, phần còn lại tiền mặt' => 'Bank-transfer deposit, remaining balance in cash',
        'Cọc MoMo, phần còn lại tiền mặt' => 'MoMo deposit, remaining balance in cash',
        'Chuyển khoản qua SePay' => 'Pay by bank transfer via SePay',
        'Thanh toán MoMo' => 'MoMo payment',
        'Quay lại đơn thuê' => 'Back to bookings',
        'MoMo đã chuyển bạn quay lại. Hệ thống đang chờ IPN xác thực; trạng thái chỉ đổi khi MoMo xác nhận giao dịch ở máy chủ.' => 'MoMo redirected you back. The system is waiting for IPN verification; the status changes only after MoMo confirms the transaction server-side.',
        'nhân viên đã ghi nhận' => 'staff recorded',
        'Xe' => 'Car',
        'Mã đơn' => 'Booking ID',
        'Chưa thể mở thanh toán' => 'Unable to start payment',
        'Cần MoMo Partner Code, Access Key, Secret Key và URL public HTTPS để MoMo gọi IPN.' => 'A MoMo Partner Code, Access Key, Secret Key, and public HTTPS URL are required for IPN.',
        'Mã QR thanh toán VietQR' => 'VietQR payment code',
        'Đơn được cập nhật khi webhook SePay đã đăng ký xác nhận giao dịch chuyển khoản hợp lệ.' => 'The booking updates after the registered SePay webhook confirms a valid transfer.',
        'Vui lòng chuyển đúng số tiền và nội dung. Tự động xác nhận chỉ hoạt động sau khi cấu hình webhook SePay.' => 'Transfer the exact amount with the exact description. Automatic confirmation requires a configured SePay webhook.',
        'Sau khi thanh toán, VietCar chỉ xác nhận đơn khi nhận được IPN hợp lệ từ MoMo.' => 'VietCar confirms the booking only after receiving a valid IPN from MoMo.',
        'Tiền mặt' => 'Cash',
        'Vui lòng hoàn thiện hồ sơ khách hàng trước khi theo dõi đơn thuê.' => 'Complete your customer profile before tracking bookings.',
        'Không tìm thấy đơn thanh toán thuộc tài khoản của bạn.' => 'No payment booking was found for your account.',
        'Đăng ký tài khoản thành công! Bạn có thể bổ sung thông tin cá nhân, CCCD và bằng lái sau trong mục Hồ sơ.' => 'Account created. You can add your personal details, passport/ID, and driver’s license later in your profile.',
        'Hãy nhập email hợp lệ hoặc số điện thoại di động Việt Nam.' => 'Enter a valid email address or an international phone number with country code.',
        'Hãy nhập email hợp lệ hoặc số điện thoại quốc tế hợp lệ.' => 'Enter a valid email address or an international phone number with country code.',
        'Email hoặc số điện thoại này đã được đăng ký.' => 'This email or phone number is already registered.',
        'Mật khẩu phải có ít nhất 6 ký tự.' => 'Password must be at least 6 characters.',
        'Mật khẩu xác nhận không khớp.' => 'Passwords do not match.',
        'Số điện thoại không hợp lệ. Hãy dùng mã quốc gia cho số nước ngoài.' => 'Invalid phone number. Include the country code for international numbers.',
        'Số điện thoại không hợp lệ. Hãy nhập mã quốc gia cho số nước ngoài.' => 'Invalid phone number. Include the country code for international numbers.',
        'Số căn cước công dân (CCCD) không được để trống.' => 'Passport or national ID number is required.',
        'Số CCCD này đã tồn tại trong hệ thống.' => 'This passport or ID number is already registered.',
        'Bằng lái hạng B1/B2 trở lên còn hiệu lực theo quy định.' => 'A valid driver’s license recognized in Vietnam is required. An international driving permit may also be required.',
        'Căn cước công dân (CCCD)' => 'Passport / national ID',
        'Ảnh CCCD mặt trước' => 'Passport / ID (front)',
        'Ảnh CCCD mặt sau' => 'Passport / ID (back)',
        'Số CCCD' => 'Passport / national ID number',
        'Chọn hạng' => 'Select a class',
        'International Driving Permit' => 'International driving permit (IDP)',
        'Mã khuyến mãi (nếu có)' => 'Promo code (optional)',
        'Nhập mã giảm giá nếu có' => 'Enter a promo code',
        'Hãy nhập mã quốc gia cho số nước ngoài.' => 'Include the country code for international phone numbers.',
        'Thuê xe ngay' => 'Rent a car',
        'Chuyến của tôi (' => 'My trips (',
        'Updated' => 'Updated',
        'Using a cached rate' => 'Using a cached rate',
        'USD pricing temporarily unavailable. Prices are shown in VND.' => 'USD pricing is temporarily unavailable. Prices are shown in VND.',
        'Tỷ giá quy đổi trực tiếp từ USD sang VND.' => 'Latest published USD/VND reference rate.',
        'Nguồn tỷ giá: ExchangeRate-API.' => 'Rate source: ExchangeRate-API.',
        'Giá hiển thị bằng USD chỉ mang tính tham khảo. Thanh toán bằng VND.' => 'USD prices are estimates only. Payment is charged in VND.',
        'USD prices are estimates only. Payment is charged in VND.' => 'USD prices are estimates only. Payment is charged in VND.',
        'Using a cached rate' => 'Using the most recently cached rate',
        'Chủ xe:' => 'Host:',
        'Đã yêu thích' => 'Added to favorites',
        'chỗ' => 'seats',
        '/ ngày' => '/ day',
        '/ngày' => '/day',
        'Đã tự động điền từ hồ sơ' => 'Automatically filled from your profile:',
        'Sửa hồ sơ' => 'Edit profile',
        'Đã có tài khoản VietCar?' => 'Already have a VietCar account?',
        'Đăng nhập để điền nhanh' => 'Log in to autofill',
        'Xem phiên bản' => 'View variant',
        'Passport or national ID number' => 'Passport or national ID number',
        'Số bằng lái (GPLX) *' => 'Driver’s license / permit number *',
        'Số điện thoại có mã quốc gia' => '+1 202 555 0123',
        'Nguyễn Văn A' => 'Full name',
        'Địa chỉ liên hệ' => 'Contact address',
        'Tôi đồng ý bật camera và so khớp khuôn mặt với ảnh CCCD của mình trên trình duyệt này.' => 'I consent to using this browser’s camera to compare my face with the ID image in my profile.',
        'Khuôn mặt từ camera sẽ được so khớp ngay trên thiết bị với ảnh CCCD mặt trước trong hồ sơ. Ảnh camera và mẫu khuôn mặt không được gửi lên hoặc lưu lại.' => 'The camera image is compared on this device with the ID image in your profile. Neither the camera image nor face data is uploaded or stored.',
        'Đây là bước tùy chọn; nếu bỏ qua thì đơn không bị chặn bởi xác minh khuôn mặt và nhân viên không cần duyệt bước này.' => 'This step is optional. Skipping it will not block your booking or require staff face verification.',
        'Không cần nhân viên xác minh khuôn mặt; đơn tiếp tục theo quy trình đặt xe bình thường.' => 'Staff face verification is not required; your booking will continue as usual.',
        'Cần ảnh CCCD mặt trước thật, rõ nét trong hồ sơ để đối chiếu.' => 'A clear image of your ID document is needed in your profile for comparison.',
        'Chưa có ảnh CCCD mặt trước trong hồ sơ nên không thể so khớp khuôn mặt.' => 'There is no ID image in your profile to compare.',
        'Bạn có thể chọn bỏ qua bước này để tiếp tục đặt xe.' => 'You can skip this step and continue booking.',
        'Vui lòng' => 'Please',
        'đăng nhập' => 'log in',
        'Nếu không muốn hoặc không thể xác minh khuôn mặt, hãy chọn bỏ qua ở trên.' => 'If you do not want to or cannot verify your face, choose Skip above.',
        'Passport hoặc giấy tờ tùy thân' => 'Passport or identity document',
        'Bằng lái xe quốc tế' => 'International driving permit',
        'Thời gian thuê:' => 'Rental period:',
        'Bảo hiểm chuyến đi (95k/ngày):' => 'Trip insurance (VND 95,000/day):',
        'Giao xe tận nơi nội thành (+100.000đ)' => 'Delivery within the city (+100,000 VND)',
        'Xác nhận đặt xe ngay' => 'Confirm booking',
        'Xe đang bảo dưỡng - Tạm ngừng nhận đặt' => 'Under maintenance — bookings paused',
        'Hãy nhập email hợp lệ hoặc số điện thoại di động Việt Nam.' => 'Enter a valid email or phone number with country code.',
        'Số điện thoại không hợp lệ.' => 'Invalid phone number.',
        'Số điện thoại không hợp lệ. Hãy dùng mã quốc gia cho số nước ngoài.' => 'Invalid phone number. Include the country code for international numbers.',
        'Số điện thoại không hợp lệ. Hãy nhập mã quốc gia cho số nước ngoài.' => 'Invalid phone number. Include the country code for international numbers.',
        'Họ và tên khách hàng không được để trống.' => 'Full name is required.',
        'Số điện thoại liên lạc không được để trống.' => 'Phone number is required.',
        'Số điện thoại này đã được sử dụng bởi hồ sơ khác.' => 'This phone number is already used by another profile.',
        'Số căn cước công dân (CCCD) không được để trống.' => 'Passport or national ID number is required.',
        'Số CCCD này đã tồn tại trong hệ thống.' => 'This passport or ID number is already registered.',
        'Số bằng lái xe không được để trống.' => 'Driver’s license or permit number is required.',
        'Nhận tại vị trí xe (Miễn phí)' => 'Pick up at the car location (free)',
        'Mã khuyến mãi (nếu có)' => 'Promo code (optional)',
        'Nhập mã giảm giá nếu có' => 'Enter a promo code',
        'Thời gian thuê tối đa là 60 ngày cho mỗi đơn.' => 'The maximum rental period is 60 days per booking.',
        'Vui lòng hoàn tất so khớp khuôn mặt hoặc chọn bỏ qua bước này.' => 'Complete face matching or choose to skip this step.',
        'Hãy tải ảnh CCCD mặt trước hoặc chọn bỏ qua xác minh khuôn mặt.' => 'Upload an ID image or choose to skip face verification.',
        'Vui lòng chọn phương thức thanh toán.' => 'Please select a payment method.',
        'Xăng' => 'Gasoline',
        'Điện' => 'Electric',
        'Dầu' => 'Diesel',
        'Cửa sổ trời' => 'Sunroof',
        'Camera 360' => '360° camera',
        'Cảm biến lùi' => 'Rear parking sensors',
        'Bản đồ GPS' => 'GPS navigation',
        'Số tự động' => 'Automatic',
        'Số sàn' => 'Manual',
        'Số tự động' => 'Automatic',
        'Biển trắng' => 'White plate',
        'Biển vàng' => 'Yellow plate',
        'Biển xanh' => 'Blue plate',
        'Biển đỏ' => 'Red plate',
        'Thuê xe tự lái' => 'Self-drive car rental',
        'Thuê xe tự lái Hà Nội' => 'Hanoi self-drive car rental',
        'Chọn xe ưng ý.' => 'Find your perfect car.',
        'Vi vu khắp Hà Nội.' => 'Explore every corner of Hanoi.',
        'Tự do mọi hành trình.' => 'Drive your own journey.',
        'Khám phá các mẫu xe đang sẵn sàng tại Hà Nội, giao nhận tận nơi các quận nội thành và sân bay Nội Bài.' => 'Explore available cars across Hanoi, with doorstep delivery in urban districts and Noi Bai Airport.',
        'Tìm tên xe, hãng hoặc quận tại Hà Nội' => 'Search by car, make, or Hanoi district',
        'Khám phá các mẫu xe đang sẵn sàng, xem thông tin rõ ràng và đặt lịch thuận tiện.' => 'Explore available cars, compare details, and book with ease.',
        'Khám phá xe' => 'Explore cars',
        'Điều khiển banner' => 'Banner controls',
        'Ảnh xe trước' => 'Previous car image',
        'Xem ảnh xe' => 'View car image',
        'Ảnh xe tiếp theo' => 'Next car image',
        'Tạm dừng tự chuyển banner' => 'Pause automatic banner',
        'Trước' => 'Previous',
        'Trang' => 'Page',
        'Tiếp' => 'Next',
        'Màu' => 'Color',
        'Đỏ' => 'Red',
        'Đen' => 'Black',
        'Trắng' => 'White',
        'Bạc' => 'Silver',
        'Xám' => 'Gray',
        'Nâu' => 'Brown',
        'Xanh dương' => 'Blue',
        'Xanh lá' => 'Green',
        'Xanh đêm' => 'Midnight blue',
        'Nhận sau ' => 'Pickup in ',
        'ngày ' => ' days ',
        'giờ' => 'hours',
        ' phút' => ' minutes',
        'Đăng xuất' => 'Log out',
        'Tên khách hàng & Thông tin liên lạc' => 'Customer & contact information',
        'Họ và tên khách hàng *' => 'Full name *',
        'Ngày sinh' => 'Date of birth',
        'Giới tính' => 'Gender',
        'Nam' => 'Male',
        'Nữ' => 'Female',
        'Khác' => 'Other',
        'Số nhà, đường, quận/huyện, thành phố' => 'Street address, district, city',
        'Ảnh CCCD mặt trước' => 'National ID (front)',
        'Ảnh CCCD mặt sau' => 'National ID (back)',
        'Tải ảnh lên để lưu riêng tư trong hồ sơ của bạn.' => 'Upload an image to store it privately in your profile.',
        'Bằng lái xe (GPLX)' => 'Driver’s license',
        'Số bằng lái *' => 'License number *',
        'Hạng bằng' => 'License class',
        'Chưa cập nhật' => 'Not provided',
        'Ngày hết hạn' => 'Expiration date',
        'Ảnh bằng lái mặt trước' => 'Driver’s license (front)',
        'Ảnh bằng lái mặt sau' => 'Driver’s license (back)',
        'Đổi mật khẩu (tùy chọn)' => 'Change password (optional)',
        'Mật khẩu hiện tại' => 'Current password',
        'Nhập mật khẩu hiện tại' => 'Enter your current password',
        'Mật khẩu mới (để trống nếu giữ nguyên)' => 'New password (leave blank to keep current password)',
        'Xác nhận mật khẩu mới' => 'Confirm new password',
        'Nhập lại mật khẩu mới' => 'Re-enter your new password',
        'Lưu thông tin vào hệ thống' => 'Save profile',
        'Đơn đã được thanh toán đủ' => 'Booking paid in full',
        'Đã nhận cọc ' => 'Deposit received: ',
        'qua ' => ' via ',
        'Quét mã QR để chuyển khoản' => 'Scan the QR code to pay',
        'Ngân hàng:' => 'Bank:',
        'Số tài khoản:' => 'Account number:',
        'Chủ tài khoản:' => 'Account holder:',
        'Số tiền:' => 'Amount:',
        'Nội dung chuyển khoản:' => 'Transfer description:',
        'SePay •' => 'SePay •',
        'Chuyển khoản qua SePay' => 'Pay by bank transfer via SePay',
        'Thanh toán MoMo' => 'MoMo payment',
        'Cọc chuyển khoản, phần còn lại tiền mặt' => 'Bank-transfer deposit, remaining balance in cash',
        'Cọc MoMo, phần còn lại tiền mặt' => 'MoMo deposit, remaining balance in cash',
        'Đơn đã được thanh toán đủ' => 'Booking paid in full',
        'Đơn thuê tự lái đơn giản, minh bạch và thuận tiện.' => 'Simple, transparent, and convenient self-drive car rental.',
        'Tỷ giá quy đổi trực tiếp từ USD sang VND.' => 'Live USD to VND exchange rate.',
        'Giá hiển thị bằng USD chỉ mang tính tham khảo. Thanh toán bằng VND.' => 'USD prices are estimates only. Payment is charged in VND.',
    ];

    return $translations[$text] ?? $text;
}

function format_display_currency(int $amount): string {
    if (current_language() !== 'en') {
        return format_vnd($amount);
    }
    $rate = $_SESSION['usd_vnd_rate'] ?? null;
    if (!is_numeric($rate) || (float)$rate <= 0) {
        return format_vnd($amount);
    }
    return '$' . number_format($amount / (float)$rate, 2, '.', ',');
}

function normalize_contact_phone(string $value): ?string {
    $phone = preg_replace('/[\s().-]/', '', trim($value));
    if (!is_string($phone)) {
        return null;
    }

    if (str_starts_with($phone, '+84')) {
        $domestic = '0' . substr($phone, 3);
        return preg_match('/^0[35789][0-9]{8}$/', $domestic) ? $domestic : null;
    }
    if (preg_match('/^0[35789][0-9]{8}$/', $phone)) {
        return $phone;
    }
    return preg_match('/^\+[1-9][0-9]{7,14}$/', $phone) ? $phone : null;
}

function format_exchange_rate(float $rate): string {
    return number_format($rate, 0, '.', ',');
}

function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/** Định dạng ngày/tháng theo tiếng Việt, trả về "—" nếu rỗng. */
function format_date(?string $date, string $format = 'd/m/Y H:i'): string {
    if (empty($date)) {
        return '—';
    }
    $timestamp = strtotime($date);
    return $timestamp ? date($format, $timestamp) : e($date);
}

/** Che một phần số CCCD / bằng lái / SĐT khi hiển thị ở danh sách. */
function mask_text(?string $value, int $head = 3, int $tail = 4): string {
    $value = trim((string)$value);
    if ($value === '') {
        return '—';
    }
    if (strlen($value) <= $head + $tail) {
        return e($value);
    }
    return e(substr($value, 0, $head) . str_repeat('•', min(5, strlen($value) - $head - $tail)) . substr($value, -$tail));
}

/** HTML badge cho trạng thái dùng chung trong toàn bộ admin. */
function status_badge(?string $status, bool $localized = false): string {
    $map = [
        'available'  => ['Sẵn sàng', 'emerald'],
        'rented'     => ['Đang thuê', 'sky'],
        'maintenance'=> ['Bảo dưỡng', 'amber'],
        'pending'    => ['Chờ xác nhận', 'amber'],
        'confirmed'  => ['Đã xác nhận', 'emerald'],
        'in_rental'  => ['Đang thuê', 'sky'],
        'completed'  => ['Hoàn thành', 'sky'],
        'cancelled'  => ['Đã hủy', 'rose'],
        'rejected'   => ['Từ chối', 'rose'],
        'unpaid'     => ['Chưa thanh toán', 'rose'],
        'deposit_paid' => ['Đã đặt cọc', 'amber'],
        'paid'       => ['Đã thanh toán', 'emerald'],
        'failed'     => ['Không thành công', 'rose'],
        'refunded'   => ['Đã hoàn tiền', 'slate'],
        'active'     => ['Hoạt động', 'emerald'],
        'inactive'   => ['Tạm khóa', 'slate'],
        'admin'      => ['Quản trị viên', 'violet'],
        'staff'      => ['Nhân viên', 'sky'],
        'customer'   => ['Khách hàng', 'slate'],
    ];
    [$label, $color] = $map[$status] ?? [(string)$status, 'slate'];
    if ($localized && current_language() === 'en') {
        $englishLabels = [
            'available' => 'Available',
            'rented' => 'Rented',
            'maintenance' => 'Maintenance',
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'in_rental' => 'On rent',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'rejected' => 'Rejected',
            'unpaid' => 'Unpaid',
            'deposit_paid' => 'Deposit paid',
            'paid' => 'Paid',
            'failed' => 'Failed',
        ];
        $label = $englishLabels[$status] ?? $label;
    }

    return '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-' . $color . '-50 text-' . $color . '-700 border border-' . $color . '-200">'
        . '<span class="w-1.5 h-1.5 rounded-full bg-' . $color . '-500"></span>' . e($label) . '</span>';
}

function refund_status_badge(?string $status): string {
    $map = [
        'pending'    => ['Chờ duyệt', 'amber'],
        'approved'   => ['Đã duyệt', 'sky'],
        'processing' => ['Đang hoàn tiền', 'violet'],
        'completed'  => ['Hoàn tất', 'emerald'],
        'rejected'   => ['Từ chối', 'rose'],
    ];
    [$label, $color] = $map[$status] ?? [(string)$status, 'slate'];
    return '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-' . $color . '-50 text-' . $color . '-700 border border-' . $color . '-200">'
        . '<span class="w-1.5 h-1.5 rounded-full bg-' . $color . '-500"></span>' . e($label) . '</span>';
}

/** Badge trạng thái thuê chi tiết cho quản lý đội xe. */
function rental_state_badge(string $state): string {
    $map = [
        'in_trip'     => ['Đang trong chuyến', 'sky', 'fa-route'],
        'overdue'     => ['Quá hạn trả xe', 'rose', 'fa-triangle-exclamation'],
        'upcoming'    => ['Sắp nhận xe', 'violet', 'fa-calendar-day'],
        'pending'     => ['Chờ xác nhận', 'amber', 'fa-clock'],
        'manual'      => ['Đang thuê (thủ công)', 'sky', 'fa-key'],
        'maintenance' => ['Đang bảo dưỡng', 'amber', 'fa-wrench'],
        'idle'        => ['Trống lịch', 'emerald', 'fa-circle-check'],
    ];
    [$label, $color, $icon] = $map[$state] ?? ['Không rõ', 'slate', 'fa-circle'];

    return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-' . $color . '-50 text-' . $color . '-700 border border-' . $color . '-200">'
        . '<i class="fa-solid ' . $icon . ' text-[10px]"></i>' . e($label) . '</span>';
}

/** Tính mô tả khoảng thời gian còn lại / quá hạn cho đơn thuê. */
function rental_time_hint(?string $pickupDate, ?string $returnDate, string $state): string {
    $now = time();
    $pickupTs = $pickupDate ? strtotime($pickupDate) : false;
    $returnTs = $returnDate ? strtotime($returnDate) : false;

    $formatDiff = static function (int $seconds): string {
        $seconds = max(60, abs($seconds));
        $days = intdiv($seconds, 86400);
        $hours = intdiv($seconds % 86400, 3600);
        if ($days > 0) {
            return $hours > 0 ? "{$days} ngày {$hours} giờ" : "{$days} ngày";
        }
        $mins = max(1, intdiv($seconds % 3600, 60));
        return $hours > 0 ? "{$hours} giờ" : "{$mins} phút";
    };

    if ($state === 'overdue' && $returnTs) {
        return 'Quá hạn ' . $formatDiff($now - $returnTs);
    }
    if ($state === 'in_trip' && $returnTs) {
        return 'Còn ' . $formatDiff($returnTs - $now) . ' trả xe';
    }
    if (($state === 'upcoming' || $state === 'pending') && $pickupTs) {
        return $pickupTs > $now ? 'Nhận sau ' . $formatDiff($pickupTs - $now) : 'Đến giờ nhận xe';
    }
    return '';
}

/** Ghi thông báo flash vào session (success | error). */
function flash(string $type, string $message): void {
    $_SESSION['flash_' . $type] = $message;
}

/** Token CSRF cho các form quản trị. */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool {
    return is_string($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

/** Lấy lại giá trị đã nhập sau khi validation thất bại. */
function old(string $key, string $default = ''): string {
    return e($_SESSION['old_input'][$key] ?? $default);
}

/** Đánh dấu item sidebar đang active. */
function nav_active(string $path): string {
    $current = rtrim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $target = rtrim(base_url($path), '/');
    $exactOnly = in_array($path, ['/', '/admin'], true);

    $isActive = $current === $target
        || (!$exactOnly && $target !== '' && str_starts_with($current, $target . '/'));

    return $isActive
        ? 'bg-white/10 text-white shadow-inner'
        : 'text-slate-300 hover:bg-white/5 hover:text-white';
}
