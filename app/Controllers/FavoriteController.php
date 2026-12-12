<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\AccountModel;
use App\Models\CarColorModel;
use App\Models\FavoriteModel;

class FavoriteController extends Controller {
    private AccountModel $accountModel;
    private FavoriteModel $favoriteModel;
    private CarColorModel $colorModel;

    public function __construct() {
        $this->accountModel = new AccountModel();
        $this->favoriteModel = new FavoriteModel();
        $this->colorModel = new CarColorModel();
    }

    public function index(): void {
        $account = $this->currentCustomerAccount();
        if (!$account) {
            return;
        }

        $cars = $this->favoriteModel->getCarsForCustomer((int)$account['customer_id']);
        $this->view('cars/favorites', [
            'title' => 'Xe yêu thích - VietCar',
            'cars' => $cars,
            'colorHexMap' => $this->colorModel->getHexMap(),
        ]);
    }

    public function update(): void {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            flash('error', 'Phiên làm việc hết hạn, vui lòng thử lại.');
            $this->redirect('/login');
        }

        $account = $this->currentCustomerAccount();
        if (!$account) {
            return;
        }

        $carId = filter_var($_POST['car_id'] ?? null, FILTER_VALIDATE_INT);
        $action = $_POST['action'] ?? '';
        if (!$carId || $carId <= 0 || !in_array($action, ['add', 'remove'], true)) {
            flash('error', 'Yêu cầu cập nhật xe yêu thích không hợp lệ.');
            $this->redirect('/favorites');
        }

        $updated = $action === 'add'
            ? $this->favoriteModel->add((int)$account['customer_id'], $carId)
            : $this->favoriteModel->remove((int)$account['customer_id'], $carId);
        if (!$updated) {
            flash('error', 'Không thể cập nhật xe yêu thích. Vui lòng kiểm tra xe và thử lại.');
        } else {
            flash('success', $action === 'add' ? 'Đã thêm xe vào danh sách yêu thích.' : 'Đã xóa xe khỏi danh sách yêu thích.');
        }

        $redirect = is_string($_POST['return_to'] ?? null) ? $_POST['return_to'] : '/favorites';
        if (!in_array($redirect, ['/favorites', '/'], true) && !preg_match('#^/car/detail\?id=[1-9][0-9]*$#', $redirect)) {
            $redirect = '/favorites';
        }
        $this->redirect($redirect);
    }

    private function currentCustomerAccount(): ?array {
        $accountId = (int)($_SESSION['customer_account_id'] ?? 0);
        $account = $accountId > 0 ? $this->accountModel->findById($accountId) : null;
        if (!$account || $account['status'] !== 'active' || $account['role'] !== 'customer'
            || (int)($account['customer_id'] ?? 0) <= 0
            || (int)($_SESSION['customer_id'] ?? 0) !== (int)$account['customer_id']) {
            flash('error', 'Vui lòng đăng nhập tài khoản khách hàng để sử dụng danh sách yêu thích.');
            $this->redirect('/login?redirect=/favorites');
            return null;
        }
        return $account;
    }
}
