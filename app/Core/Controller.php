<?php
namespace App\Core;

class Controller {
<<<<<<< HEAD
    protected string $layoutHeader = 'layouts/header';
    protected string $layoutFooter = 'layouts/footer';

    /** Chuyển sang layout quản trị (sidebar + topbar). */
    protected function useAdminLayout(): void {
        $this->layoutHeader = 'layouts/admin_header';
        $this->layoutFooter = 'layouts/admin_footer';
    }

    protected function view(string $viewPath, array $data = []): void {
        $data['language'] = current_language();
        if ($this->layoutHeader !== 'layouts/admin_header' && current_language() === 'en') {
            $exchangeRate = (new \App\Services\ExchangeRateService())->getUsdVndRate();
            $_SESSION['usd_vnd_rate'] = $exchangeRate['rate'] ?? null;
            $data['exchangeRate'] = $exchangeRate;
        } else {
            $_SESSION['usd_vnd_rate'] = null;
            $data['exchangeRate'] = null;
        }

=======
    protected function requireLogin(): array {
        $user = current_user();
        if ($user === null) {
            $_SESSION['flash_error'] = 'Vui lòng đăng nhập để tiếp tục.';
            $this->redirect('/login');
        }
        return $user;
    }

    protected function requireAdmin(): array {
        $user = $this->requireLogin();
        if ($user['role'] !== 'admin') {
            http_response_code(403);
            exit('Bạn không có quyền truy cập chức năng quản trị.');
        }
        return $user;
    }

    protected function verifyCsrfToken(): void {
        $token = $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $storedToken = $_SESSION['csrf_token'] ?? '';
        if (!is_string($token) || !is_string($storedToken) || $storedToken === '' || !hash_equals($storedToken, $token)) {
            http_response_code(419);
            exit('Phiên làm việc không hợp lệ. Vui lòng tải lại trang và thử lại.');
        }
    }

    protected function view(string $viewPath, array $data = []): void {
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . $viewPath . '.php';
        if (!file_exists($viewFile)) {
            die("View không tồn tại: " . $viewPath);
        }
<<<<<<< HEAD
        require __DIR__ . '/../Views/' . $this->layoutHeader . '.php';
        require $viewFile;
        require __DIR__ . '/../Views/' . $this->layoutFooter . '.php';
        unset($_SESSION['old_input']);
=======
        require __DIR__ . '/../Views/layouts/header.php';
        require $viewFile;
        require __DIR__ . '/../Views/layouts/footer.php';
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
    }

    protected function redirect(string $path): void {
        header("Location: " . base_url($path));
        exit;
    }
}
