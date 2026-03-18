<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $file = APP_PATH . '/views/' . $view . '.php';
        if (!file_exists($file)) {
            http_response_code(500);
            echo "<h1>View {$view} not found</h1>";
            return;
        }
        require APP_PATH . '/views/layout/header.php';
        require $file;
        require APP_PATH . '/views/layout/footer.php';
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id']);
    }

    protected function requireAuth(): void
    {
        if (!$this->isAuthenticated()) {
            $this->redirect('/login');
        }
    }
}
