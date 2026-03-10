<?php
class UserModel {
    private $table = 'users';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllUsers() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY id DESC");
        return $this->db->resultSet();
    }

    public function getUserById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id=:id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataUser($data) {
        $query = "INSERT INTO users (nama, username, password, role) VALUES (:nama, :username, :password, :role)";
        $this->db->query($query);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('username', $data['username']);
        // Password harus langsung dienkripsi sebelum masuk database
        $this->db->bind('password', password_hash($data['password'], PASSWORD_BCRYPT));
        $this->db->bind('role', $data['role']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusDataUser($id) {
        $query = "DELETE FROM users WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahDataUser($data) {
        // Logika Pintar: Jika admin mengosongkan kolom password, password lama tidak berubah
        if(empty($data['password'])) {
            $query = "UPDATE users SET nama = :nama, username = :username, role = :role WHERE id = :id";
            $this->db->query($query);
        } else {
            $query = "UPDATE users SET nama = :nama, username = :username, password = :password, role = :role WHERE id = :id";
            $this->db->query($query);
            $this->db->bind('password', password_hash($data['password'], PASSWORD_BCRYPT));
        }
        
        $this->db->bind('id', $data['id']);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('username', $data['username']);
        $this->db->bind('role', $data['role']);
        $this->db->execute();
        return $this->db->rowCount();
    }
}