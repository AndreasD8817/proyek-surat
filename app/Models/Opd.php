<?php
// File: app/Models/Opd.php

class Opd {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Mengambil satu OPD berdasarkan ID-nya.
     * @param int $id
     * @return mixed Array data OPD jika ditemukan, false jika tidak.
     */
    public function findById($id) {
        // Tambahkan pengecekan jika ID null
        if (is_null($id)) {
            return false;
        }
        $stmt = $this->pdo->prepare("SELECT * FROM opd WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Method baru: Mengambil semua data OPD.
     * @return array Daftar semua OPD.
     */
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM opd ORDER BY nama_opd ASC");
        return $stmt->fetchAll();
    }
}

