<?php
/**
 * Dashboard Controller
 * Handle dashboard untuk setiap role
 */

class DashboardController extends Controller
{
    private $userModel;
    private $transaksiModel;
    private $kendaraanModel;

    public function __construct()
    {
        $this->requireLogin();
        $this->userModel = $this->model('UserModel');
    }

    /**
     * Dashboard index - redirect based on role
     */
    public function index()
    {
        $role = $_SESSION['role'];

        switch ($role) {
            case 'admin':
                $this->admin();
                break;
            case 'petugas':
                $this->petugas();
                break;
            case 'owner':
                $this->owner();
                break;
            default:
                $this->redirect('auth/logout');
        }
    }

    /**
     * Admin Dashboard
     */
    private function admin()
    {
        // Load models
        require_once __DIR__ . '/../models/KendaraanModel.php';
        require_once __DIR__ . '/../models/TransaksiModel.php';
        require_once __DIR__ . '/../models/TarifModel.php';
        require_once __DIR__ . '/../models/AreaParkirModel.php';

        $kendaraanModel = new KendaraanModel();
        $transaksiModel = new TransaksiModel();
        $tarifModel = new TarifModel();
        $areaModel = new AreaParkirModel();

        // Get statistics
        $totalUsers = $this->userModel->count();
        $totalKendaraan = $kendaraanModel->count();
        $totalTransaksiToday = $transaksiModel->countByDate(date('Y-m-d'));
        $revenueToday = $transaksiModel->getRevenueByDate(date('Y-m-d'));

        // Get recent transactions
        $recentTransactions = $transaksiModel->getRecentTransactions(5);

        // Get area parkir status
        $areaParkir = $areaModel->all();

        $data = [
            'title' => 'Dashboard Admin - ' . APP_NAME,
            'user' => currentUser(),
            'totalUsers' => $totalUsers,
            'totalKendaraan' => $totalKendaraan,
            'totalTransaksiToday' => $totalTransaksiToday,
            'revenueToday' => $revenueToday,
            'recentTransactions' => $recentTransactions,
            'areaParkir' => $areaParkir
        ];

        $this->view('dashboard/admin', $data);
    }

    /**
     * Petugas Dashboard
     */
    private function petugas()
    {
        // Load models
        require_once __DIR__ . '/../models/TransaksiModel.php';
        require_once __DIR__ . '/../models/AreaParkirModel.php';

        $transaksiModel = new TransaksiModel();
        $areaModel = new AreaParkirModel();

        // Get statistics
        $transaksiAktif = $transaksiModel->countActiveTransactions();
        $transaksiToday = $transaksiModel->countByDate(date('Y-m-d'));

        // Get active transactions
        $activeTransactions = $transaksiModel->getActiveTransactions();

        // Get area parkir status
        $areaParkir = $areaModel->all();

        $data = [
            'title' => 'Dashboard Petugas - ' . APP_NAME,
            'user' => currentUser(),
            'transaksiAktif' => $transaksiAktif,
            'transaksiToday' => $transaksiToday,
            'activeTransactions' => $activeTransactions,
            'areaParkir' => $areaParkir
        ];

        $this->view('dashboard/petugas', $data);
    }

    /**
     * Owner Dashboard
     */
    private function owner()
    {
        // Load models
        require_once __DIR__ . '/../models/TransaksiModel.php';

        $transaksiModel = new TransaksiModel();

        // Get statistics
        $revenueToday = $transaksiModel->getRevenueByDate(date('Y-m-d'));
        $revenueThisMonth = $transaksiModel->getRevenueByMonth(date('Y'), date('m'));
        $revenueThisYear = $transaksiModel->getRevenueByYear(date('Y'));

        // Get daily revenue for chart (last 7 days)
        $dailyRevenue = $transaksiModel->getDailyRevenue(7);

        // Get monthly revenue for chart (last 12 months)
        $monthlyRevenue = $transaksiModel->getMonthlyRevenue(12);

        $data = [
            'title' => 'Dashboard Owner - ' . APP_NAME,
            'user' => currentUser(),
            'revenueToday' => $revenueToday,
            'revenueThisMonth' => $revenueThisMonth,
            'revenueThisYear' => $revenueThisYear,
            'dailyRevenue' => $dailyRevenue,
            'monthlyRevenue' => $monthlyRevenue
        ];

        $this->view('dashboard/owner', $data);
    }
}
