<?php
// app/Core/Controller.php

abstract class Controller {

    protected function render($view, $data = [], $layout = 'main') {
        extract($data);

        $viewFile = ROOT_PATH . '/app/Views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            die("Vue introuvable : " . htmlspecialchars($view));
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = ROOT_PATH . '/app/Views/layouts/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    protected function redirect($path) {
        $url = BASE_URL . 'index.php' . ($path ? '?' . $path : '');
        header('Location: ' . $url);
        exit();
    }

    protected function checkAuth($requiredRole = null) {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('page=auth&action=login');
        }
        if ($requiredRole && $_SESSION['role'] !== $requiredRole) {
            $this->redirect('page=auth&action=login');
        }
    }

    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function post($key, $default = '') {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    protected function get($key, $default = '') {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }
}
