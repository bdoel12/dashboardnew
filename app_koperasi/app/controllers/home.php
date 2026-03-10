<?php
class Home extends Controller {
    
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/index.php?url=auth');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Dashboard Koperasi';
        
        // Memanggil data dari Model agar tidak kosong
        $data['total_anggota'] = $this->model('DashboardModel')->getTotalAnggota();
        $data['total_simpanan'] = $this->model('DashboardModel')->getTotalSimpanan();
        $data['trx_terakhir'] = $this->model('DashboardModel')->getTransaksiTerakhir();
        $data['barang'] = $this->model('DashboardModel')->getDataBarang();
        
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('home/index', $data);
        $this->view('templates/footer');
    }
}