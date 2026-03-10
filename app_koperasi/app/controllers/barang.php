<?php
class Barang extends Controller {

    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/index.php?url=auth');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Data Barang';
        $data['brg'] = $this->model('BarangModel')->getAllBarang();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('barang/index', $data);
        $this->view('templates/footer');
    }

    public function detail($id) {
        $data['judul'] = 'Detail Barang';
        $data['brg'] = $this->model('BarangModel')->getBarangById($id);
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('barang/detail', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        try {
            $this->model('BarangModel')->tambahDataBarang($_POST);
            echo "<script>alert('Mantap! Data Barang Berhasil Disimpan.'); window.location.href = '" . BASEURL . "/index.php?url=barang';</script>";
        } catch (Exception $e) {
            die("<div style='color:red; padding:20px;'><b>GAGAL SIMPAN:</b> <br> " . $e->getMessage() . "</div>");
        }
    }

    public function hapus($id) {
        // --- ROLE ACCESS: STAFF TIDAK BOLEH MENGHAPUS ---
        if($_SESSION['role'] == 'Staff') {
            echo "<script>
                    alert('Akses Ditolak! Staff tidak memiliki hak akses untuk menghapus data.');
                    window.location.href = '" . BASEURL . "/index.php?url=barang';
                  </script>";
            exit;
        }

        try {
            $this->model('BarangModel')->hapusDataBarang($id);
            echo "<script>alert('Data Barang Berhasil Dihapus.'); window.location.href = '" . BASEURL . "/index.php?url=barang';</script>";
        } catch (Exception $e) {
            die("Gagal Hapus: " . $e->getMessage());
        }
    }

    public function getubah() {
        echo json_encode($this->model('BarangModel')->getBarangById($_POST['id']));
    }

    public function ubah() {
        try {
            $this->model('BarangModel')->ubahDataBarang($_POST);
            echo "<script>alert('Data Barang Berhasil Diperbarui!'); window.location.href = '" . BASEURL . "/index.php?url=barang';</script>";
        } catch (Exception $e) {
            die("<div style='color:red; padding:20px;'><b>GAGAL UPDATE:</b> <br> " . $e->getMessage() . "</div>");
        }
    }
}