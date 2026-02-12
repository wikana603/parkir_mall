<?php
/**
 * Auth Controller
 * Handle login, logout, dan session management
 */

class AuthController extends Controller
{
    private $userModel;
    private $logModel;

    public function __construct()
    {
        $this->userModel = $this->model('UserModel');
        $this->logModel = $this->model('LogAktivitasModel');
    }

    /**
     * Show login page
     */
    public function login()
    {
        // Redirect if already logged in
        if ($this->isLoggedIn()) {
            $this->redirect('dashboard');
        }

        $data = [
            'title' => 'Login - ' . APP_NAME
        ];

        $this->view('auth/login', $data);
    }

    /**
     * Process login
     */
    public function processLogin()
    {
        if (!isPost()) {
            $this->redirect('auth/login');
        }

        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // DEBUG: Log attempt
        error_log("=== LOGIN ATTEMPT ===");
        error_log("Username: " . $username);

        // Validate input
        if (empty($username) || empty($password)) {
            error_log("ERROR: Empty username or password");
            $this->setFlash('danger', 'Username dan password harus diisi!');
            $this->redirect('auth/login');
        }

        // Validate credentials
        $user = $this->userModel->validateLogin($username, $password);

        // DEBUG: Log validation result
        error_log("Validation result: " . ($user ? "SUCCESS" : "FAILED"));
        if ($user) {
            error_log("User data: " . print_r($user, true));
        }

        if ($user) {
            // Set session
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['nama'] = $user['nama_lengkap'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // DEBUG: Log session
            error_log("Session set - Role: " . $user['role']);

            // Log aktivitas
            $this->logModel->log($user['id_user'], 'Login ke sistem');

            // Redirect based on role
            $this->setFlash('success', 'Selamat datang, ' . $user['nama_lengkap'] . '!');
            error_log("Redirecting to dashboard");
            $this->redirect('dashboard');
        }
        else {
            error_log("ERROR: Invalid credentials");
            $this->setFlash('danger', 'Username atau password salah!');
            $this->redirect('auth/login');
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        if (isset($_SESSION['user_id'])) {
            // Log aktivitas
            $this->logModel->log($_SESSION['user_id'], 'Logout dari sistem');
        }

        // Destroy session
        session_destroy();

        $this->setFlash('success', 'Anda telah berhasil logout!');
        $this->redirect('auth/login');
    }
}
