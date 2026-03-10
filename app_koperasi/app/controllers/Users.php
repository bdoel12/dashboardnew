<?php
class Users extends Controller {
    
    public function __construct() {
        // Satpam 1: Harus Login
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/index.php?url=auth');
            exit;
        }
        // Satpam 2: Hanya Admin yang boleh masuk!
        if($_SESSION['role'] != 'Admin') {
            echo "<script>alert('Akses Ditolak! Anda bukan Admin, Anda tidak berhak masuk ke halaman ini.'); window.location.href = '" . BASEURL . "/index.php?url=home';</script>";
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Manajemen User';
        $data['users'] = $this->model('UserModel')->getAllUsers();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('users/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        try {
            $this->model('UserModel')->tambahDataUser($_POST);
            echo "<script>alert('User Baru Berhasil Ditambahkan!'); window.location.href = '" . BASEURL . "/index.php?url=users';</script>";
        } catch (Exception $e) {
            die("<div style='color:red; padding:20px;'><b>GAGAL SIMPAN:</b> <br> Username sudah ada / Error Database.</div>");
        }
    }

    public function hapus($id) {
        // Proteksi: Admin tidak boleh tidak sengaja menghapus akunnya sendiri yang sedang dipakai
        if($id == $_SESSION['user_id']) {
            echo "<script>alert('Peringatan! Anda tidak bisa menghapus akun Anda sendiri.'); window.location.href = '" . BASEURL . "/index.php?url=users';</script>";
            exit;
        }
        try {
            $this->model('UserModel')->hapusDataUser($id);
            echo "<script>alert('Data User Berhasil Dihapus.'); window.location.href = '" . BASEURL . "/index.php?url=users';</script>";
        } catch (Exception $e) {
            die("Gagal Hapus User: " . $e->getMessage());
        }
    }

    public function getubah() {
        echo json_encode($this->model('UserModel')->getUserById($_POST['id']));
    }

    public function ubah() {
        try {
            $this->model('UserModel')->ubahDataUser($_POST);
            echo "<script>alert('Data Akun Berhasil Diperbarui!'); window.location.href = '" . BASEURL . "/index.php?url=users';</script>";
        } catch (Exception $e) {
            die("<div style='color:red; padding:20px;'><b>GAGAL UPDATE:</b> <br> Username sudah terpakai.</div>");
        }
    }
}