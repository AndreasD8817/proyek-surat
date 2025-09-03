<?php
// File: app/Models/Klasifikasi.php

class Klasifikasi {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Mengambil semua data klasifikasi.
     * @return array Daftar semua klasifikasi.
     */
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM kode_klasifikasi ORDER BY kode ASC");
        return $stmt->fetchAll();
    }

    /**
     * Mengambil satu data klasifikasi berdasarkan ID.
     * @param int $id
     * @return mixed Array data klasifikasi jika ditemukan, false jika tidak.
     */
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM kode_klasifikasi WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}

