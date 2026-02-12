<?php
/**
 * User Controller - Admin CRUD Users
 */

class UserController extends Controller
{
    private $userModel;
    private $logModel;

    public function __construct()
    {
        $this->requireRole('admin');
        $this->userModel = $this->model('UserModel');
        require_once __DIR__ . '/../models/LogAktivitasModel.php';
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        $users = $this->userModel->getAllUsers();

        $data = [
            'title' => 'Kelola User - ' . APP_NAME,
            'user' => currentUser(),
            'users' => $users
        ];

        $this->view('user/index', $data);
    }

    public function create()
    {
        if (isPost()) {
            $username = sanitize($_POST['username']);

            if ($this->userModel->usernameExists($username)) {
                $this->setFlash('danger', 'Username sudah digunakan!');
                $this->redirect('user/create');
            }

            $data = [
                'nama_lengkap' => sanitize($_POST['nama_lengkap']),
                'username' => $username,
                'password' => $_POST['password'],
                'role' => sanitize($_POST['role'])
            ];

            if ($this->userModel->createUser($data)) {
                $this->logModel->log($_SESSION['user_id'], "Menambah user {$username}");
                $this->setFlash('success', 'User berhasil ditambahkan!');
                $this->redirect('user');
            }
            else {
                $this->setFlash('danger', 'Gagal menambahkan user!');
                $this->redirect('user/create');
            }
        }

        $data = [
            'title' => 'Tambah User - ' . APP_NAME,
            'user' => currentUser()
        ];

        $this->view('user/create', $data);
    }

    public function edit($id)
    {
        $editUser = $this->userModel->getUserById($id);

        if (!$editUser) {
            $this->setFlash('danger', 'User tidak ditemukan!');
            $this->redirect('user');
        }

        if (isPost()) {
            $username = sanitize($_POST['username']);

            if ($this->userModel->usernameExists($username, $id)) {
                $this->setFlash('danger', 'Username sudah digunakan!');
                $this->redirect('user/edit/' . $id);
            }

            $data = [
                'nama_lengkap' => sanitize($_POST['nama_lengkap']),
                'username' => $username,
                'role' => sanitize($_POST['role'])
            ];

            // Only update password if provided
            if (!empty($_POST['password'])) {
                $data['password'] = $_POST['password'];
            }

            if ($this->userModel->updateUser($id, $data)) {
                $this->logModel->log($_SESSION['user_id'], "Mengubah user {$username}");
                $this->setFlash('success', 'User berhasil diupdate!');
                $this->redirect('user');
            }
            else {
                $this->setFlash('danger', 'Gagal mengupdate user!');
                $this->redirect('user/edit/' . $id);
            }
        }

        $data = [
            'title' => 'Edit User - ' . APP_NAME,
            'user' => currentUser(),
            'userData' => $editUser
        ];

        $this->view('user/edit', $data);
    }

    public function delete($id)
    {
        // Prevent deleting self
        if ($id == $_SESSION['user_id']) {
            $this->setFlash('danger', 'Tidak dapat menghapus akun sendiri!');
            $this->redirect('user');
        }

        $deleteUser = $this->userModel->getUserById($id);

        if (!$deleteUser) {
            $this->setFlash('danger', 'User tidak ditemukan!');
            $this->redirect('user');
        }

        if ($this->userModel->deleteUser($id)) {
            $this->logModel->log($_SESSION['user_id'], "Menghapus user {$deleteUser['username']}");
            $this->setFlash('success', 'User berhasil dihapus!');
        }
        else {
            $this->setFlash('danger', 'Gagal menghapus user!');
        }

        $this->redirect('user');
    }
}
