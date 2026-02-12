<?php
/**
 * Laporan Controller
 * Generate laporan untuk owner
 */

class LaporanController extends Controller
{
    private $transaksiModel;

    public function __construct()
    {
        $this->requireLogin();

        // Check if user is admin or owner
        if (!in_array($_SESSION['role'], ['admin', 'owner'])) {
            $this->setFlash('danger', 'Akses ditolak!');
            $this->redirect('dashboard');
        }

        require_once __DIR__ . '/../models/TransaksiModel.php';
        $this->transaksiModel = new TransaksiModel();
    }

    public function index()
    {
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

        // Get transactions
        $transaksi = $this->transaksiModel->getByDateRange($startDate, $endDate);

        // Calculate statistics
        $totalTransaksi = count($transaksi);
        $totalRevenue = array_sum(array_column($transaksi, 'biaya_total'));
        $transaksiMotor = count(array_filter($transaksi, fn($t) => $t['jenis_kendaraan'] == 'motor'));
        $transaksiMobil = count(array_filter($transaksi, fn($t) => $t['jenis_kendaraan'] == 'mobil'));

        $data = [
            'title' => 'Laporan - ' . APP_NAME,
            'user' => currentUser(),
            'transaksi' => $transaksi,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalTransaksi' => $totalTransaksi,
            'totalRevenue' => $totalRevenue,
            'transaksiMotor' => $transaksiMotor,
            'transaksiMobil' => $transaksiMobil
        ];

        $this->view('laporan/index', $data);
    }
}
