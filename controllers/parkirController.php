<?php
class ParkirController {
    private $db;
    private $transaksi;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->transaksi = new Transaksi($this->db);
    }

    public function index() {
        $data = $this->transaksi->readActive();
        include 'views/dashboard.php';
    }

    public function checkout() {
        if (isset($_GET['id'])) {
            $id_parkir = $_GET['id'];
            if ($this->transaksi->prosesKeluar($id_parkir)) {
                header("Location: index.php?status=success");
            } else {
                echo "Gagal memproses parkir.";
            }
        }
    }
}