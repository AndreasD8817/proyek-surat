<?php
// File: app/Models/SuratMasuk.php

class SuratMasuk {
    private $pdo;

    // Constructor untuk menerima koneksi PDO
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Menyimpan data surat masuk baru ke database.
     * @param array $data Data dari form.
     * @return bool True jika berhasil, false jika gagal.
     */
    public function create($data) {
        $sql = "INSERT INTO surat_masuk 
                    (nomor_surat_diterima, tanggal_surat, tanggal_diterima, asal_surat, perihal, opd_penerima_id, dicatat_oleh_id) 
                VALUES 
                    (:nomor_surat_diterima, :tanggal_surat, :tanggal_diterima, :asal_surat, :perihal, :opd_penerima_id, :dicatat_oleh_id)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Mengambil riwayat surat masuk berdasarkan OPD.
     * @param int $opd_id ID Organisasi Perangkat Daerah (OPD).
     * @return array Daftar riwayat surat masuk.
     */
    public function getHistoryByOpd($opd_id) {
        if (!$opd_id) {
            return [];
        }
        // Query ini menggabungkan (JOIN) tabel surat_masuk dengan opd untuk mendapatkan nama OPD
        $sql = "SELECT sm.*, o.nama_opd 
                FROM surat_masuk sm 
                JOIN opd o ON sm.opd_penerima_id = o.id 
                WHERE sm.opd_penerima_id = ? 
                ORDER BY sm.tanggal_diterima DESC, sm.id DESC 
                LIMIT 20";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$opd_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Gunakan FETCH_ASSOC
    }

    /**
     * Mengambil semua riwayat surat masuk (untuk admin/superadmin).
     * @return array Daftar semua riwayat surat masuk.
     */
    public function getAllHistory() {
        // Query ini menggabungkan (JOIN) tabel surat_masuk dengan opd untuk mendapatkan nama OPD
        $sql = "SELECT sm.*, o.nama_opd 
                FROM surat_masuk sm 
                JOIN opd o ON sm.opd_penerima_id = o.id 
                ORDER BY sm.tanggal_diterima DESC, sm.id DESC 
                LIMIT 50";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Gunakan FETCH_ASSOC
    }
}