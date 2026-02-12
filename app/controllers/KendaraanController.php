<?php
/**
 * Kendaraan Controller
 * Handle CRUD kendaraan (Admin only)
 */

class KendaraanController extends Controller
{
    private $kendaraanModel;
    private $logModel;

    public function __construct()
    {
        $this->requireRole('admin');
        require_once __DIR__ . '/../models/KendaraanModel.php';
        require_once __DIR__ . '/../models/LogAktivitasModel.php';
        $this->kendaraanModel = new KendaraanModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        $kendaraan = $this->kendaraanModel->getAllKendaraan();

        $data = [
            'title' => 'Kelola Kendaraan - ' . APP_NAME,
            'user' => currentUser(),
            'kendaraan' => $kendaraan
        ];

        $this->view('kendaraan/index', $data);
    }

    public function create()
    {
        if (isPost()) {
            $platNomor = strtoupper(sanitize($_POST['plat_nomor']));

            error_log("=== KENDARAAN CREATE DEBUG ===");
            error_log("POST data: " . print_r($_POST, true));
            error_log("Plat Nomor: " . $platNomor);

            if ($this->kendaraanModel->platExists($platNomor)) {
                $this->setFlash('danger', 'Plat nomor sudah terdaftar!');
                $this->redirect('kendaraan/create');
            }

            $data = [
                'plat_nomor' => $platNomor,
                'jenis_kendaraan' => sanitize($_POST['jenis_kendaraan']),
                'warna' => sanitize($_POST['warna']),
                'pemilik' => sanitize($_POST['pemilik'])
            ];

            error_log("Data to insert: " . print_r($data, true));

            $result = $this->kendaraanModel->createKendaraan($data);
            error_log("Insert result: " . ($result ? "SUCCESS (ID: $result)" : "FAILED"));

            if ($result) {
                $this->logModel->log($_SESSION['user_id'], "Menambah kendaraan {$platNomor}");
                $this->setFlash('success', 'Kendaraan berhasil ditambahkan!');
                $this->redirect('kendaraan');
            }
            else {
                error_log("Insert FAILED!");
                $this->setFlash('danger', 'Gagal menambahkan kendaraan!');
                $this->redirect('kendaraan/create');
            }
        }

        $data = [
            'title' => 'Tambah Kendaraan - ' . APP_NAME,
            'user' => currentUser()
        ];

        $this->view('kendaraan/create', $data);
    }

    public function edit($id)
    {
        $kendaraan = $this->kendaraanModel->getKendaraanById($id);

        if (!$kendaraan) {
            $this->setFlash('danger', 'Kendaraan tidak ditemukan!');
            $this->redirect('kendaraan');
        }

        if (isPost()) {
            $platNomor = strtoupper(sanitize($_POST['plat_nomor']));

            if ($this->kendaraanModel->platExists($platNomor, $id)) {
                $this->setFlash('danger', 'Plat nomor sudah terdaftar!');
                $this->redirect('kendaraan/edit/' . $id);
            }

            $data = [
                'plat_nomor' => $platNomor,
                'jenis_kendaraan' => sanitize($_POST['jenis_kendaraan']),
                'warna' => sanitize($_POST['warna']),
                'pemilik' => sanitize($_POST['pemilik'])
            ];

            if ($this->kendaraanModel->updateKendaraan($id, $data)) {
                $this->logModel->log($_SESSION['user_id'], "Mengubah kendaraan {$platNomor}");
                $this->setFlash('success', 'Kendaraan berhasil diupdate!');
                $this->redirect('kendaraan');
            }
            else {
                $this->setFlash('danger', 'Gagal mengupdate kendaraan!');
                $this->redirect('kendaraan/edit/' . $id);
            }
        }

        $data = [
            'title' => 'Edit Kendaraan - ' . APP_NAME,
            'user' => currentUser(),
            'kendaraan' => $kendaraan
        ];

        $this->view('kendaraan/edit', $data);
    }

    public function delete($id)
    {
        $kendaraan = $this->kendaraanModel->getKendaraanById($id);

        if (!$kendaraan) {
            $this->setFlash('danger', 'Kendaraan tidak ditemukan!');
            $this->redirect('kendaraan');
        }

        if ($this->kendaraanModel->deleteKendaraan($id)) {
            $this->logModel->log($_SESSION['user_id'], "Menghapus kendaraan {$kendaraan['plat_nomor']}");
            $this->setFlash('success', 'Kendaraan berhasil dihapus!');
        }
        else {
            $this->setFlash('danger', 'Gagal menghapus kendaraan!');
        }

        $this->redirect('kendaraan');
    }
}
