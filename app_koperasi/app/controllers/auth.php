<?php
class Auth extends Controller {
    public function index() {
        // Jika user sudah login, tendang balik ke Dashboard
        if(isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/index.php?url=home');
            exit;
        }
        $data['judul'] = 'Login Sistem Koperasi';
        $this->view('auth/login', $data); 
    }

    public function proses_login() {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Cari user di database
        $user = $this->model('AuthModel')->getUser($username);

        if($user) {
            // Verifikasi Password Enkripsi Bcrypt
            if(password_verify($password, $user['password'])) {
                
                // BUAT KTP DIGITAL (SESSION)
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['role'] = $user['role'];

                header('Location: ' . BASEURL . '/index.php?url=home');
                exit;
            } else {
                echo "<script>alert('Password yang Anda masukkan salah!'); window.location.href = '" . BASEURL . "/index.php?url=auth';</script>";
            }
        } else {
            echo "<script>alert('Username tidak terdaftar!'); window.location.href = '" . BASEURL . "/index.php?url=auth';</script>";
        }
    }

    public function logout() {
        // Hapus KTP Digital
        session_destroy();
        header('Location: ' . BASEURL . '/index.php?url=auth');
        exit;
    }
}