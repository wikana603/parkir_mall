<?php
/**
 * Transaksi Controller
 * Handle check-in, check-out, dan cetak struk
 */

class TransaksiController extends Controller
{
    private $transaksiModel;
    private $kendaraanModel;
    private $areaModel;
    private $tarifModel;
    private $logModel;

    public function __construct()
    {
        $this->requireLogin();

        // Only admin and petugas can access transactions
        if (!in_array($_SESSION['role'], ['admin', 'petugas'])) {
            $this->setFlash('danger', 'Akses ditolak! Hanya admin dan petugas yang dapat mengakses fitur transaksi.');
            $this->redirect('dashboard');
        }

        $this->transaksiModel = $this->model('TransaksiModel');
        require_once __DIR__ . '/../models/KendaraanModel.php';
        require_once __DIR__ . '/../models/AreaParkirModel.php';
        require_once __DIR__ . '/../models/TarifModel.php';
        require_once __DIR__ . '/../models/LogAktivitasModel.php';
        $this->kendaraanModel = new KendaraanModel();
        $this->areaModel = new AreaParkirModel();
        $this->tarifModel = new TarifModel();
        $this->logModel = new LogAktivitasModel();
    }

    /**
     * List all transactions
     */
    public function index()
    {
        $transaksis = $this->transaksiModel->getAllTransaksi();

        $data = [
            'title' => 'Transaksi - ' . APP_NAME,
            'user' => currentUser(),
            'transaksis' => $transaksis
        ];

        $this->view('transaksi/index', $data);
    }

    /**
     * Check-in form
     */
    public function checkin()
    {


        if (isPost()) {
            $idKendaraan = sanitize($_POST['id_kendaraan']);
            $idArea = sanitize($_POST['id_area']);

            // Validate required fields
            if (empty($idKendaraan) || empty($idArea)) {
                $this->setFlash('danger', 'Pilih kendaraan dan area parkir!');
                $this->redirect('transaksi/checkin');
            }

            // Check if area is full
            if ($this->areaModel->isFull($idArea)) {
                $this->setFlash('danger', 'Area parkir sudah penuh!');
                $this->redirect('transaksi/checkin');
            }

            // Check if already parked
            if ($this->transaksiModel->isKendaraanParked($idKendaraan)) {
                $this->setFlash('danger', 'Kendaraan ini sedang parkir!');
                $this->redirect('transaksi/checkin');
            }

            // Get kendaraan info for logging
            $kendaraan = $this->kendaraanModel->find($idKendaraan, 'id_kendaraan');

            // Create transaction
            $idTransaksi = $this->transaksiModel->checkIn([
                'id_kendaraan' => $idKendaraan,
                'id_area' => $idArea,
                'id_user' => $_SESSION['user_id']
            ]);

            if ($idTransaksi) {
                // Increment area terisi
                $this->areaModel->incrementTerisi($idArea);

                // Log aktivitas
                $this->logModel->log($_SESSION['user_id'], "Check-in kendaraan {$kendaraan['plat_nomor']}");

                $this->setFlash('success', 'Check-in berhasil!');
                $this->redirect('transaksi/struk/' . $idTransaksi);
            }
            else {
                $this->setFlash('danger', 'Check-in gagal!');
                $this->redirect('transaksi/checkin');
            }
        }

        // Get available areas and kendaraan list
        $areas = $this->areaModel->getAllArea();
        $kendaraans = $this->kendaraanModel->getAllKendaraan();

        $data = [
            'title' => 'Check-in Kendaraan - ' . APP_NAME,
            'user' => currentUser(),
            'areas' => $areas,
            'kendaraans' => $kendaraans
        ];

        $this->view('transaksi/checkin', $data);
    }

    /**
     * Check-out form
     */
    public function checkout()
    {

        if (isPost()) {
            $idTransaksi = sanitize($_POST['id_transaksi']);

            // Get transaction
            $transaksi = $this->transaksiModel->getTransaksiById($idTransaksi);

            if (!$transaksi) {
                $this->setFlash('danger', 'Transaksi tidak ditemukan!');
                $this->redirect('transaksi/checkout');
            }

            if ($transaksi['status'] == 'keluar') {
                $this->setFlash('danger', 'Transaksi sudah selesai!');
                $this->redirect('transaksi/checkout');
            }

            // Get tarif
            $tarif = $this->tarifModel->getTarifByJenis($transaksi['jenis_kendaraan']);

            // Calculate duration and fee
            $waktuKeluar = date('Y-m-d H:i:s');
            $duration = calculateDuration($transaksi['waktu_masuk'], $waktuKeluar);
            $biaya = calculateParkingFee($duration, $tarif['tarif_perjam']);

            // Update transaction
            if ($this->transaksiModel->checkOut($idTransaksi, $biaya, $duration)) {
                // Decrement area terisi
                $this->areaModel->decrementTerisi($transaksi['id_area']);

                // Log aktivitas
                $this->logModel->log($_SESSION['user_id'], "Check-out kendaraan {$transaksi['plat_nomor']}");

                $this->setFlash('success', 'Check-out berhasil! Biaya parkir: ' . formatRupiah($biaya));
                $this->redirect('transaksi/struk/' . $idTransaksi);
            }
            else {
                $this->setFlash('danger', 'Check-out gagal!');
                $this->redirect('transaksi/checkout');
            }
        }

        // Get active transactions
        $activeTransaksis = $this->transaksiModel->getActiveTransactions();

        // Get transaction by ID if provided
        $transaksi = null;
        if (isset($_GET['id'])) {
            $transaksi = $this->transaksiModel->getTransaksiById($_GET['id']);
        }

        $data = [
            'title' => 'Check-out Kendaraan - ' . APP_NAME,
            'user' => currentUser(),
            'activeTransaksis' => $activeTransaksis,
            'transaksi' => $transaksi
        ];

        $this->view('transaksi/checkout', $data);
    }

    /**
     * Print receipt
     */
    public function struk($id)
    {
        $transaksi = $this->transaksiModel->getTransaksiById($id);

        if (!$transaksi) {
            $this->setFlash('danger', 'Transaksi tidak ditemukan!');
            $this->redirect('dashboard');
        }

        $data = [
            'title' => 'Struk Parkir - ' . APP_NAME,
            'transaksi' => $transaksi
        ];

        $this->view('transaksi/struk', $data);
    }
}
