<?php
// File: app/Models/SuratKeluar.php

class SuratKeluar {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // ... (method getHistoryByOpd dan getAllHistory tetap sama) ...
    public function getHistoryByOpd($opd_id) { if (!$opd_id) return []; $sql = "SELECT sk.*, o.nama_opd, k.kode as kode_klasifikasi FROM surat_keluar sk JOIN opd o ON sk.opd_id = o.id JOIN kode_klasifikasi k ON sk.klasifikasi_id = k.id WHERE sk.opd_id = ? ORDER BY sk.tanggal_surat DESC, sk.id DESC LIMIT 20"; $stmt = $this->pdo->prepare($sql); $stmt->execute([$opd_id]); return $stmt->fetchAll(); }
    public function getAllHistory() { $sql = "SELECT sk.*, o.nama_opd, k.kode as kode_klasifikasi FROM surat_keluar sk JOIN opd o ON sk.opd_id = o.id JOIN kode_klasifikasi k ON sk.klasifikasi_id = k.id ORDER BY sk.tanggal_surat DESC, sk.id DESC LIMIT 50"; $stmt = $this->pdo->query($sql); return $stmt->fetchAll(); }


    /**
     * Mengambil nomor urut terakhir (normal) untuk OPD dan tahun tertentu.
     */
    public function getLastNomorUrut($opd_id, $tahun) {
        $stmt = $this->pdo->prepare(
            "SELECT MAX(nomor_urut) as max_nomor FROM surat_keluar WHERE opd_id = ? AND tahun = ?"
        );
        $stmt->execute([$opd_id, $tahun]);
        $result = $stmt->fetch();
        return $result['max_nomor'] ?? 0;
    }

    /**
     * FUNGSI BARU: Memeriksa apakah sebuah nomor urut sudah digunakan.
     * Penting untuk fitur "Lompat Nomor".
     * @return bool True jika tersedia, false jika sudah ada.
     */
    public function isNomorUrutAvailable($nomor_urut, $opd_id, $tahun) {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM surat_keluar WHERE nomor_urut = ? AND opd_id = ? AND tahun = ?"
        );
        $stmt->execute([$nomor_urut, $opd_id, $tahun]);
        return $stmt->fetchColumn() == 0;
    }

    /**
     * FUNGSI BARU: Mendapatkan nomor sisipan berikutnya.
     * Contoh: Jika 4997.1 sudah ada, fungsi ini akan mengembalikan 2.
     */
    public function getNextSubNomorUrut($nomor_induk, $opd_id, $tahun) {
        $stmt = $this->pdo->prepare(
            "SELECT MAX(sub_nomor_urut) as max_sub FROM surat_keluar WHERE nomor_urut = ? AND opd_id = ? AND tahun = ?"
        );
        $stmt->execute([$nomor_induk, $opd_id, $tahun]);
        $result = $stmt->fetch();
        return ($result['max_sub'] ?? 0) + 1;
    }

    /**
     * Menyimpan data surat keluar baru ke database.
     */
    public function create($data) {
        $sql = "INSERT INTO surat_keluar (klasifikasi_id, opd_id, nomor_urut, sub_nomor_urut, tahun, nomor_lengkap, tanggal_surat, perihal, pemohon, tujuan_surat, dibuat_oleh_id) 
                VALUES (:klasifikasi_id, :opd_id, :nomor_urut, :sub_nomor_urut, :tahun, :nomor_lengkap, :tanggal_surat, :perihal, :pemohon, :tujuan_surat, :dibuat_oleh_id)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }
}

