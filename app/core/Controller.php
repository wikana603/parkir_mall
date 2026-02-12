<?php
/**
 * Base Controller Class
 * Parent class untuk semua controller
 */

class Controller
{

    /**
     * Load view
     */
    protected function view($view, $data = [])
    {
        // Extract data untuk mengubah array menjadi variable
        extract($data);

        // Include view file
        $viewFile = __DIR__ . '/../views/' . $view . '.php';

        if (file_exists($viewFile)) {
            require_once $viewFile;
        }
        else {
            die("View tidak ditemukan: {$view}");
        }
    }

    /**
     * Load model
     */
    protected function model($model)
    {
        $modelFile = __DIR__ . '/../models/' . $model . '.php';

        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        }
        else {
            die("Model tidak ditemukan: {$model}");
        }
    }

    /**
     * Redirect to URL
     */
    protected function redirect($url)
    {
        header('Location: ' . BASE_URL . '/' . $url);
        exit;
    }

    /**
     * Set flash message
     */
    protected function setFlash($type, $message)
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    /**
     * Get and clear flash message
     */
    protected function getFlash()
    {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    /**
     * Check if user is logged in
     */
    protected function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Check user role
     */
    protected function hasRole($role)
    {
        return isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }

    /**
     * Require login
     */
    protected function requireLogin()
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('auth/login');
        }
    }

    /**
     * Require role
     */
    protected function requireRole($role)
    {
        $this->requireLogin();
        if (!$this->hasRole($role)) {
            $this->redirect('dashboard');
        }
    }
}
