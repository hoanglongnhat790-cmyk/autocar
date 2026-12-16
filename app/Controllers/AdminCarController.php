<?php
namespace App\Controllers;

use App\Models\CarColorModel;
use App\Models\CarModel;
use App\Models\CarVariantModel;
use App\Config\Database;

class AdminCarController extends AdminBaseController {
    private CarModel $carModel;
    private CarColorModel $colorModel;
    private CarVariantModel $variantModel;

    public function __construct() {
        parent::__construct();
        $this->carModel = new CarModel();
        $this->colorModel = new CarColorModel();
        $this->variantModel = new CarVariantModel();
    }

    public function index(): void {
        $allowedTabs = ['all', 'rented', 'maintenance'];
        $tab = is_string($_GET['tab'] ?? null) && in_array($_GET['tab'], $allowedTabs, true) ? $_GET['tab'] : 'all';

        $filters = [
            'tab'          => $tab,
            'q'            => is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '',
            'status'       => is_string($_GET['status'] ?? null) ? $_GET['status'] : 'all',
            'rental_state' => is_string($_GET['rental_state'] ?? null) ? $_GET['rental_state'] : 'all',
            'brand'        => is_string($_GET['brand'] ?? null) ? $_GET['brand'] : 'all',
            'city'         => is_string($_GET['city'] ?? null) ? $_GET['city'] : 'all',
            'color'        => is_string($_GET['color'] ?? null) && trim($_GET['color']) !== '' ? trim($_GET['color']) : 'all',
        ];

        $this->view('admin/cars/index', [
            'title'        => 'Quản lý xe - VietCar Admin',
            'cars'         => $this->carModel->getAdminList($filters),
            'filters'      => $filters,
            'counts'       => $this->carModel->getStatusCounts(),
            'summary'      => $this->carModel->getFleetSummary(),
            'colorOptions' => $this->colorModel->getAdminList(),
            'colorHexMap'  => $this->colorModel->getHexMap(),
        ]);
    }

    public function create(): void {
        $this->view('admin/cars/form', [
            'title'        => 'Thêm xe mới - VietCar Admin',
            'car'          => null,
            'colorOptions' => $this->colorModel->getActiveOptions(),
            'formAction'   => base_url('/admin/cars/store')
        ]);
    }

    public function store(): void {
        $this->requirePost();
        $data = $this->collectData();
        $errors = $this->collectErrors($data);
        $pendingImage = $this->prepareImageUpload($errors);
        if ($errors) {
            $this->failValidation($errors, '/admin/cars/create');
        }

        if ($pendingImage !== null) {
            $uploadedPath = $this->saveCarImage($pendingImage);
            if ($uploadedPath === null) {
                $this->failValidation(['Không thể lưu file ảnh minh họa xe tải lên.'], '/admin/cars/create');
            }
            $data['image'] = $uploadedPath;
        }

        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            $id = $this->carModel->create($data);
            $this->variantModel->create($id, [
                'color' => $data['color'],
                'plate_number' => $data['plate_number'],
                'plate_type' => $data['plate_type'],
                'image' => $data['image'],
                'is_active' => 1,
            ]);
            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            if ($pendingImage !== null && isset($data['image'])) $this->deleteLocalCarImage($data['image']);
            error_log('[VietCar car create] ' . $e->getMessage());
            flash('error', $e->getCode() === '23000' ? 'Biển số xe đã được sử dụng.' : 'Không thể thêm xe vào hệ thống.');
            $this->redirect('/admin/cars/create');
        }
        $_SESSION['old_input'] = [];
        flash('success', 'Đã thêm xe ' . $data['name'] . ' (#' . $id . ') vào hệ thống.');
        $this->redirect('/admin/cars/detail?id=' . $id);
    }

    public function show(): void {
        $id = (int)($_GET['id'] ?? 0);
        $car = $this->carModel->findByIdWithRental($id);
        if (!$car) {
            flash('error', 'Không tìm thấy xe yêu cầu.');
            $this->redirect('/admin/cars');
        }

        $this->view('admin/cars/detail', [
            'title'       => $car['name'] . ' - Chi tiết xe',
            'car'         => $car,
            'bookings'    => $this->carModel->getBookings($id),
            'variants'    => $this->variantModel->getByCar($id),
            'colorHexMap' => $this->colorModel->getHexMap()
        ]);
    }

    public function storeVariant(): void {
        $this->requirePost();
        $carId = (int)($_POST['car_id'] ?? 0);
        $car = $carId > 0 ? $this->carModel->findById($carId) : null;
        if (!$car) {
            flash('error', 'Không tìm thấy xe để thêm phiên bản.');
            $this->redirect('/admin/cars');
        }

        $data = $this->collectVariantData((string)$car['image']);
        $errors = $this->validateVariantData($data);
        $upload = $this->prepareImageUpload($errors);
        if ($errors) {
            $this->failValidation($errors, '/admin/cars/detail?id=' . $carId);
        }
        if ($upload !== null) {
            $data['image'] = $this->saveCarImage($upload);
            if ($data['image'] === null) {
                $this->failValidation(['Không thể lưu ảnh phiên bản xe.'], '/admin/cars/detail?id=' . $carId);
            }
        }

        try {
            $this->variantModel->create($carId, $data);
        } catch (\PDOException $e) {
            if ($data['image'] !== $car['image']) $this->deleteLocalCarImage($data['image']);
            if ($e->getCode() === '23000') {
                flash('error', 'Biển số đã được gán cho một phiên bản xe khác.');
            } else {
                error_log('[VietCar variant create] ' . $e->getMessage());
                flash('error', 'Không thể lưu phiên bản xe do lỗi cơ sở dữ liệu.');
            }
            $this->redirect('/admin/cars/detail?id=' . $carId);
        }
        flash('success', 'Đã thêm phiên bản màu và biển số cho xe.');
        $this->redirect('/admin/cars/detail?id=' . $carId);
    }

    public function updateVariant(): void {
        $this->requirePost();
        $carId = (int)($_POST['car_id'] ?? 0);
        $variantId = (int)($_POST['variant_id'] ?? 0);
        $car = $carId > 0 ? $this->carModel->findById($carId) : null;
        $variant = $variantId > 0 ? $this->variantModel->findById($variantId) : null;
        if (!$car || !$variant || (int)$variant['car_id'] !== $carId) {
            flash('error', 'Phiên bản xe không tồn tại.');
            $this->redirect('/admin/cars');
        }

        $data = $this->collectVariantData((string)$variant['image']);
        $errors = $this->validateVariantData($data, $variantId);
        $upload = $this->prepareImageUpload($errors);
        if ($errors) {
            $this->failValidation($errors, '/admin/cars/detail?id=' . $carId);
        }
        if ($upload !== null) {
            $data['image'] = $this->saveCarImage($upload);
            if ($data['image'] === null) {
                $this->failValidation(['Không thể lưu ảnh phiên bản xe.'], '/admin/cars/detail?id=' . $carId);
            }
        }

        try {
            $this->variantModel->update($variantId, $data);
        } catch (\PDOException $e) {
            if ($data['image'] !== $variant['image']) $this->deleteLocalCarImage($data['image']);
            if ($e->getCode() === '23000') {
                flash('error', 'Biển số đã được gán cho một phiên bản xe khác.');
            } else {
                error_log('[VietCar variant update] ' . $e->getMessage());
                flash('error', 'Không thể cập nhật phiên bản xe do lỗi cơ sở dữ liệu.');
            }
            $this->redirect('/admin/cars/detail?id=' . $carId);
        }
        if ($data['image'] !== $variant['image']) $this->deleteLocalCarImage((string)$variant['image']);
        flash('success', 'Đã cập nhật phiên bản xe.');
        $this->redirect('/admin/cars/detail?id=' . $carId);
    }

    public function toggleVariant(): void {
        $this->requirePost();
        $carId = (int)($_POST['car_id'] ?? 0);
        $variantId = (int)($_POST['variant_id'] ?? 0);
        $variant = $variantId > 0 ? $this->variantModel->findById($variantId) : null;
        if (!$variant || (int)$variant['car_id'] !== $carId) {
            flash('error', 'Không tìm thấy phiên bản xe.');
            $this->redirect('/admin/cars');
        }
        $this->variantModel->toggleStatus($variantId);
        flash('success', (int)$variant['is_active'] === 1 ? 'Đã tắt phiên bản xe.' : 'Đã bật phiên bản xe.');
        $this->redirect('/admin/cars/detail?id=' . $carId);
    }

    public function deleteVariant(): void {
        $this->requirePost();
        $carId = (int)($_POST['car_id'] ?? 0);
        $variantId = (int)($_POST['variant_id'] ?? 0);
        $variant = $variantId > 0 ? $this->variantModel->findById($variantId) : null;
        if (!$variant || (int)$variant['car_id'] !== $carId) {
            flash('error', 'Không tìm thấy phiên bản xe.');
            $this->redirect('/admin/cars');
        }
        if ($this->variantModel->hasBookings($variantId)) {
            flash('error', 'Phiên bản này đã được dùng trong đơn thuê; hãy tắt thay vì xóa để giữ lịch sử.');
            $this->redirect('/admin/cars/detail?id=' . $carId);
        }
        if (!$this->variantModel->delete($variantId)) {
            flash('error', 'Phiên bản có thể vừa được sử dụng trong đơn; không thể xóa.');
            $this->redirect('/admin/cars/detail?id=' . $carId);
        }
        $this->deleteLocalCarImage((string)$variant['image']);
        flash('success', 'Đã xóa phiên bản xe.');
        $this->redirect('/admin/cars/detail?id=' . $carId);
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        $car = $this->carModel->findById($id);
        if (!$car) {
            flash('error', 'Không tìm thấy xe yêu cầu.');
            $this->redirect('/admin/cars');
        }

        $this->view('admin/cars/form', [
            'title'        => 'Sửa xe ' . $car['name'],
            'car'          => $car,
            'colorOptions' => $this->colorModel->getActiveOptions(),
            'formAction'   => base_url('/admin/cars/update')
        ]);
    }

    public function update(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $existingCar = $id > 0 ? $this->carModel->findById($id) : null;
        if (!$existingCar) {
            flash('error', 'Không tìm thấy xe cần cập nhật.');
            $this->redirect('/admin/cars');
        }

        $data = $this->collectData($existingCar);
        $errors = $this->collectErrors($data);
        $pendingImage = $this->prepareImageUpload($errors);
        if ($errors) {
            $this->failValidation($errors, '/admin/cars/edit?id=' . $id);
        }

        $newImagePath = null;
        if ($pendingImage !== null) {
            $newImagePath = $this->saveCarImage($pendingImage);
            if ($newImagePath === null) {
                $this->failValidation(['Không thể lưu file ảnh minh họa xe tải lên.'], '/admin/cars/edit?id=' . $id);
            }
            $data['image'] = $newImagePath;
        }

        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            $this->carModel->update($id, $data);
            $this->variantModel->updatePrimaryFromCar($id, $data);
            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            if ($newImagePath !== null) $this->deleteLocalCarImage($newImagePath);
            error_log('[VietCar car update] ' . $e->getMessage());
            flash('error', $e->getCode() === '23000' ? 'Biển số xe đã được sử dụng.' : 'Không thể cập nhật xe vào lúc này.');
            $this->redirect('/admin/cars/edit?id=' . $id);
        }
        if ($newImagePath !== null) {
            $this->deleteLocalCarImage((string)($existingCar['image'] ?? ''));
        }
        $_SESSION['old_input'] = [];
        flash('success', 'Cập nhật thông tin xe & giấy tờ thành công.');
        $this->redirect('/admin/cars/detail?id=' . $id);
    }

    public function updateStatus(): void {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $status = (string)($_POST['status'] ?? '');
        $car = $id > 0 ? $this->carModel->findById($id) : null;

        $redirectTo = trim((string)($_POST['redirect_to'] ?? '/admin/cars'));
        if (!str_starts_with($redirectTo, '/admin/cars')) {
            $redirectTo = '/admin/cars';
        }

        if (!$car || !in_array($status, ['available', 'rented', 'maintenance'], true)) {
            flash('error', 'Yêu cầu cập nhật trạng thái xe không hợp lệ.');
            $this->redirect($redirectTo);
        }

        $note = trim((string)($_POST['maintenance_note'] ?? ''));
        $start = trim((string)($_POST['maintenance_start'] ?? '')) ?: null;
        $end = trim((string)($_POST['maintenance_end'] ?? '')) ?: null;

        if ($start && $end && $end < $start) {
            flash('error', 'Ngày kết thúc bảo dưỡng phải sau hoặc bằng ngày bắt đầu.');
            $this->redirect($redirectTo);
        }
        $updated = $this->carModel->updateStatus($id, $status, $note, $start, $end);
        $labels = ['available' => 'Sẵn sàng', 'rented' => 'Đang thuê', 'maintenance' => 'Đang bảo dưỡng'];
        if (!$updated) {
            flash('error', 'Không thể đổi trạng thái. Xe có thể đang có đơn thuê trùng lịch bảo dưỡng.');
        } else {
            flash('success', 'Đã chuyển xe "' . $car['name'] . '" sang trạng thái: ' . $labels[$status] . '.');
        }
        $this->redirect($redirectTo);
    }

    public function delete(): void {
        $this->requireAdminRole();
        $this->requirePost();
        $id = (int)($_POST['id'] ?? ($_POST['car_id'] ?? 0));
        $car = $id > 0 ? $this->carModel->findById($id) : null;
        if (!$car) {
            flash('error', 'Yêu cầu xóa không hợp lệ.');
            $this->redirect('/admin/cars');
        }

        if ($this->carModel->hasBookings($id)) {
            flash('error', 'Không thể xóa xe này vì vẫn còn đơn thuê liên quan. Bạn có thể chuyển sang trạng thái "Bảo dưỡng".');
            $this->redirect('/admin/cars');
        }

        if (!$this->carModel->delete($id)) {
            flash('error', 'Xe có đơn thuê liên quan và không thể xóa.');
            $this->redirect('/admin/cars');
        }
        $this->deleteLocalCarImage((string)($car['image'] ?? ''));
        flash('success', 'Đã xóa xe khỏi hệ thống.');
        $this->redirect('/admin/cars');
    }

    private function collectData(array $existing = []): array {
        $features = $_POST['features'] ?? [];
        $features = is_array($features) ? array_values(array_filter($features, 'is_string')) : [];

        $status = in_array($_POST['status'] ?? '', ['available', 'rented', 'maintenance'], true) ? $_POST['status'] : 'available';

        return [
            'name'          => trim($_POST['name'] ?? ''),
            'brand'         => trim($_POST['brand'] ?? 'VinFast'),
            'category'      => trim($_POST['category'] ?? '5 chỗ'),
            'seats'         => (int)($_POST['seats'] ?? 5),
            'transmission'  => trim($_POST['transmission'] ?? 'Số tự động'),
            'fuel'          => trim($_POST['fuel'] ?? 'Xăng'),
            'consumption'   => trim($_POST['consumption'] ?? ''),
            'price_per_day' => (int)($_POST['price_per_day'] ?? 0),
            'city'          => trim($_POST['city'] ?? 'Hà Nội'),
            'district'      => trim($_POST['district'] ?? ''),
            'image'         => trim((string)($existing['image'] ?? '')) ?: 'https://placehold.co/900x600/0f766e/ffffff?text=VietCar',
            'features'      => implode(',', $features),
            'host_name'     => trim($_POST['host_name'] ?? 'VietCar Partner'),
            'description'   => trim($_POST['description'] ?? ''),
            'status'        => $status,
            'plate_number'  => trim($_POST['plate_number'] ?? ''),
            'plate_type'    => in_array($_POST['plate_type'] ?? '', ['white', 'yellow', 'blue', 'red'], true) ? $_POST['plate_type'] : 'white',
            'color'         => trim((string)($_POST['color'] ?? '')) ?: 'Trắng',
            'model_year'    => (int)($_POST['model_year'] ?? 2024),
            'vin'           => trim($_POST['vin'] ?? ''),
            'registration_expiry' => trim($_POST['registration_expiry'] ?? ''),
            'insurance_expiry'    => trim($_POST['insurance_expiry'] ?? ''),
            'registration_image'  => trim($_POST['registration_image'] ?? ''),
            'insurance_image'     => trim($_POST['insurance_image'] ?? ''),
            'odometer'      => (int)($_POST['odometer'] ?? 0),
            'maintenance_note'  => $status === 'maintenance' ? trim($_POST['maintenance_note'] ?? '') : '',
            'maintenance_start' => $status === 'maintenance' ? (trim($_POST['maintenance_start'] ?? '') ?: date('Y-m-d')) : null,
            'maintenance_end'   => $status === 'maintenance' ? (trim($_POST['maintenance_end'] ?? '') ?: null) : null,
        ];
    }

    private function collectErrors(array $data): array {
        $errors = [];
        if ($data['name'] === '') $errors[] = 'Tên xe không được để trống.';
        if ($data['price_per_day'] <= 0) $errors[] = 'Giá thuê phải lớn hơn 0.';
        if ($data['district'] === '') $errors[] = 'Vui lòng nhập khu vực giao xe.';
        if ($data['model_year'] < 1990 || $data['model_year'] > (int)date('Y') + 1) {
            $errors[] = 'Năm sản xuất phải từ 1990 đến năm sau.';
        }
        return $errors;
    }

    private function collectVariantData(string $fallbackImage): array {
        return [
            'color' => trim((string)($_POST['color'] ?? '')),
            'plate_number' => strtoupper(trim((string)($_POST['plate_number'] ?? ''))),
            'plate_type' => in_array($_POST['plate_type'] ?? '', ['white', 'yellow', 'blue', 'red'], true)
                ? (string)$_POST['plate_type'] : 'white',
            'image' => $fallbackImage,
            'is_active' => ($_POST['is_active'] ?? '1') === '1' ? 1 : 0,
        ];
    }

    private function validateVariantData(array $data, ?int $excludeId = null): array {
        $errors = [];
        if ($data['color'] === '' || mb_strlen($data['color'], 'UTF-8') > 50) {
            $errors[] = 'Tên màu xe phải từ 1 đến 50 ký tự.';
        }
        if (mb_strlen($data['plate_number'], 'UTF-8') > 20) {
            $errors[] = 'Biển số xe tối đa 20 ký tự.';
        } elseif ($data['plate_number'] !== '' && $this->variantModel->plateExists($data['plate_number'], $excludeId)) {
            $errors[] = 'Biển số này đã được gán cho một phiên bản xe khác.';
        }
        return $errors;
    }

    private function failValidation(array $errors, string $redirectTo): void {
        flash('error', implode(' ', $errors));
        $_SESSION['old_input'] = $_POST;
        unset($_SESSION['old_input']['csrf_token']);
        $this->redirect($redirectTo);
    }

    private function prepareImageUpload(array &$errors): ?array {
        if (empty($_FILES['image']) || ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES['image'];
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $errors[] = 'Tải ảnh minh họa xe thất bại.';
            return null;
        }
        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            $errors[] = 'Ảnh minh họa xe không được vượt quá 5MB.';
            return null;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : '';
        if ($finfo) {
            finfo_close($finfo);
        }

        $extMap = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($extMap[$mime])) {
            $errors[] = 'Ảnh minh họa xe chỉ hỗ trợ JPG, PNG hoặc WEBP.';
            return null;
        }

        return [
            'tmp_name' => $file['tmp_name'],
            'ext'      => $extMap[$mime],
        ];
    }

    private function saveCarImage(array $upload): ?string {
        $uploadDir = __DIR__ . '/../../public/uploads/cars';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
            return null;
        }

        $filename = 'car_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $upload['ext'];
        $targetPath = $uploadDir . '/' . $filename;
        if (!move_uploaded_file($upload['tmp_name'], $targetPath)) {
            return null;
        }

        return 'uploads/cars/' . $filename;
    }

    private function deleteLocalCarImage(string $relativePath): void {
        $relativePath = ltrim(str_replace('\\', '/', trim($relativePath)), '/');
        if (!str_starts_with($relativePath, 'uploads/cars/')) {
            return;
        }
        if ($this->variantModel->imageIsUsed($relativePath)) {
            return;
        }

        $uploadRoot = realpath(__DIR__ . '/../../public/uploads/cars');
        $target = realpath(__DIR__ . '/../../public/' . $relativePath);
        if ($uploadRoot !== false && $target !== false && str_starts_with($target, $uploadRoot . DIRECTORY_SEPARATOR) && is_file($target)) {
            @unlink($target);
        }
    }
}
