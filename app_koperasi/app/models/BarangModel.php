<?php
class BarangModel {
    private $table = 'barang';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllBarang() {
        // Tambahan ORDER BY id DESC agar barang yang baru ditambah muncul di atas
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY id DESC");
        return $this->db->resultSet();
    }

    public function getBarangById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id=:id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataBarang($data) {
        // FIX: Menyebutkan nama kolom secara spesifik agar Auto Increment berjalan otomatis
        $query = "INSERT INTO barang (kode, nama, harga_beli, harga_jual, stok, min_stok) 
                  VALUES (:kode, :nama, :harga_beli, :harga_jual, :stok, :min_stok)";
        
        $this->db->query($query);
        $this->db->bind('kode', $data['kode']);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('harga_beli', $data['harga_beli']);
        $this->db->bind('harga_jual', $data['harga_jual']);
        $this->db->bind('stok', $data['stok']);
        $this->db->bind('min_stok', $data['min_stok']);
        $this->db->execute();
        
        return $this->db->rowCount();
    }

    public function hapusDataBarang($id) {
        $query = "DELETE FROM barang WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();
        
        return $this->db->rowCount();
    }

    public function ubahDataBarang($data) {
        $query = "UPDATE barang SET 
                    kode = :kode, 
                    nama = :nama, 
                    harga_beli = :harga_beli, 
                    harga_jual = :harga_jual, 
                    stok = :stok, 
                    min_stok = :min_stok 
                  WHERE id = :id";
                  
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('kode', $data['kode']);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('harga_beli', $data['harga_beli']);
        $this->db->bind('harga_jual', $data['harga_jual']);
        $this->db->bind('stok', $data['stok']);
        $this->db->bind('min_stok', $data['min_stok']);
        $this->db->execute();
        
        return $this->db->rowCount();
    }
}