<?php
/**
 * Log Controller - View activity logs (Admin only)
 */

class LogController extends Controller
{
    private $logModel;

    public function __construct()
    {
        $this->requireRole('admin');
        require_once __DIR__ . '/../models/LogAktivitasModel.php';
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        $logs = $this->logModel->getAllLogs(100);

        $data = [
            'title' => 'Log Aktivitas - ' . APP_NAME,
            'user' => currentUser(),
            'logs' => $logs
        ];

        $this->view('log/index', $data);
    }
}
