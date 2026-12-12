<?php
namespace App\Core;

class Controller {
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

        extract($data);
        $viewFile = __DIR__ . '/../Views/' . $viewPath . '.php';
        if (!file_exists($viewFile)) {
            die("View không tồn tại: " . $viewPath);
        }
        require __DIR__ . '/../Views/' . $this->layoutHeader . '.php';
        require $viewFile;
        require __DIR__ . '/../Views/' . $this->layoutFooter . '.php';
        unset($_SESSION['old_input']);
    }

    protected function redirect(string $path): void {
        header("Location: " . base_url($path));
        exit;
    }
}
