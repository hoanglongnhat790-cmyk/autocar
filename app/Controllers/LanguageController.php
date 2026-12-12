<?php
namespace App\Controllers;

use App\Core\Controller;

class LanguageController extends Controller {
    public function set(): void {
        $returnTo = '/';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
            $language = (string)($_POST['language'] ?? '');
            if (in_array($language, ['vi', 'en'], true)) {
                $_SESSION['language'] = $language;
            }
            $returnTo = $this->safeReturnPath((string)($_POST['return_to'] ?? '/'));
        } else {
            flash('error', 'Phiên làm việc hết hạn. Vui lòng thử lại.');
        }
        $this->redirect($returnTo);
    }

    private function safeReturnPath(string $uri): string {
        $parts = parse_url($uri);
        if (!is_array($parts) || isset($parts['scheme']) || isset($parts['host'])
            || !isset($parts['path']) || !str_starts_with($parts['path'], '/')
            || str_starts_with($parts['path'], '//') || str_contains($parts['path'], '\\')) {
            return '/';
        }

        return $parts['path'] . (isset($parts['query']) ? '?' . $parts['query'] : '');
    }
}
