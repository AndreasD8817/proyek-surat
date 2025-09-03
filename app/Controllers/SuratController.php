<?php
// File: app/Controllers/SuratController.php

// Muat semua model dan helper yang dibutuhkan di awal
require_once __DIR__ . '/../Models/Database.php';
require_once __DIR__ . '/../Models/Klasifikasi.php';
require_once __DIR__ . '/../Models/Opd.php';
require_once __DIR__ . '/../Models/SuratKeluar.php';
require_once __DIR__ . '/../Core/helpers.php';

class SuratController {

    /**
     * Menampilkan halaman dashboard utama.
     * Method ini menyiapkan semua data yang dibutuhkan oleh view.
     */
    public function showDashboard() {
        // 1. Pastikan pengguna sudah login, jika belum, lempar ke halaman login
        if (!is_logged_in()) {
            redirect('/');
        }
        
        try {
            // 2. Siapkan koneksi dan semua model yang diperlukan
            $pdo = Database::getInstance();
            $klasifikasiModel = new Klasifikasi($pdo);
            $opdModel = new Opd($pdo);
            $suratKeluarModel = new SuratKeluar($pdo);

            // 3. Siapkan data dasar untuk dikirim ke view
            $data['title'] = 'Dashboard';
            $data['klasifikasi_list'] = $klasifikasiModel->getAll();
            $data['riwayat_masuk'] = []; // Masih data dummy untuk sekarang

            // 4. Logika untuk mengambil data berdasarkan hak akses (role) pengguna
            $user_role = $_SESSION['role'];
            $user_opd_id = $_SESSION['opd_id'] ?? null;

            // Semua role akan butuh daftar OPD untuk dropdown (di view nanti diatur)
            $data['opd_list'] = $opdModel->getAll();
            
            // Ambil data spesifik OPD user (bisa null jika superadmin)
            $data['user_opd'] = $user_opd_id ? $opdModel->findById($user_opd_id) : null;

            // Ambil riwayat surat keluar sesuai role
            if ($user_role === 'user' && $user_opd_id) {
                // User biasa hanya lihat riwayat OPD-nya
                $data['riwayat_keluar'] = $suratKeluarModel->getHistoryByOpd($user_opd_id);
            } else {
                // Admin & Super Admin bisa melihat semua riwayat surat keluar
                $data['riwayat_keluar'] = $suratKeluarModel->getAllHistory(); 
            }

            // 5. Buat token CSRF baru setiap kali dashboard dimuat
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            // 6. Tampilkan view dashboard dan kirim semua data yang sudah disiapkan
            view('surat/dashboard', $data);

        } catch (\PDOException $e) {
            // Tangani jika ada error koneksi atau query database
            die("Error saat memuat dashboard: " . $e->getMessage());
        }
    }
    
    /**
     * Memproses dan menyimpan data dari form registrasi surat keluar.
     */
    /**
     * Memproses dan menyimpan data dari form registrasi surat keluar.
     * SEKARANG DENGAN LOGIKA FITUR SUPER ADMIN.
     */
    public function saveSuratKeluar() {
        if (!is_logged_in()) redirect('/');

        if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
            set_message('Sesi tidak valid, silakan coba lagi.', 'danger');
            redirect('/dashboard');
        }

        $required_fields = ['klasifikasi_id', 'pemohon', 'tujuan_surat', 'perihal', 'tanggal_surat'];
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                set_message('Semua kolom wajib diisi.', 'danger');
                redirect('/dashboard');
            }
        }

        try {
            $pdo = Database::getInstance();
            $suratKeluarModel = new SuratKeluar($pdo);
            $opdModel = new Opd($pdo);
            $klasifikasiModel = new Klasifikasi($pdo);

            $opd_id = ($_SESSION['role'] === 'user') ? $_SESSION['opd_id'] : $_POST['opd_id'];
            if (empty($opd_id)) {
                 set_message('Silakan pilih OPD.', 'danger');
                 redirect('/dashboard');
            }

            $tahun = date('Y', strtotime($_POST['tanggal_surat']));
            $nomor_urut_utama = 0;
            $sub_nomor_urut = 0;

            // === LOGIKA BARU UNTUK FITUR SUPER ADMIN ===
            if (is_superadmin() && isset($_POST['is_manual'])) {
                // KASUS 1: LOMPAT NOMOR (MANUAL)
                $nomor_urut_utama = (int) $_POST['nomor_manual'];
                if ($nomor_urut_utama <= 0) {
                    set_message('Nomor manual harus lebih dari 0.', 'danger');
                    redirect('/dashboard');
                }
                if (!$suratKeluarModel->isNomorUrutAvailable($nomor_urut_utama, $opd_id, $tahun)) {
                    set_message("Nomor manual '{$nomor_urut_utama}' sudah digunakan tahun ini.", 'danger');
                    redirect('/dashboard');
                }
            } elseif (is_superadmin() && isset($_POST['is_sisipan'])) {
                // KASUS 2: NOMOR SISIPAN
                $nomor_urut_utama = (int) $_POST['nomor_induk'];
                if ($nomor_urut_utama <= 0) {
                    set_message('Nomor induk untuk sisipan harus valid.', 'danger');
                    redirect('/dashboard');
                }
                $sub_nomor_urut = $suratKeluarModel->getNextSubNomorUrut($nomor_urut_utama, $opd_id, $tahun);
            } else {
                // KASUS 3: PENOMORAN OTOMATIS (NORMAL)
                $nomor_urut_utama = $suratKeluarModel->getLastNomorUrut($opd_id, $tahun) + 1;
            }
            // === AKHIR LOGIKA BARU ===

            $opd = $opdModel->findById($opd_id);
            $klasifikasi = $klasifikasiModel->findById($_POST['klasifikasi_id']);
            if (!$opd || !$klasifikasi) {
                set_message('Data OPD atau Klasifikasi tidak valid.', 'danger');
                redirect('/dashboard');
            }

            // Susun nomor urut (dengan atau tanpa sisipan)
            $nomor_display = $nomor_urut_utama . ($sub_nomor_urut > 0 ? ".{$sub_nomor_urut}" : "");
            $nomor_lengkap = "{$klasifikasi['kode']}/{$nomor_display}/{$opd['kode_opd']}/{$tahun}";

            $data_to_save = [
                'klasifikasi_id' => $_POST['klasifikasi_id'],
                'opd_id'         => $opd_id,
                'nomor_urut'     => $nomor_urut_utama,
                'sub_nomor_urut' => $sub_nomor_urut,
                'tahun'          => $tahun,
                'nomor_lengkap'  => $nomor_lengkap,
                'tanggal_surat'  => $_POST['tanggal_surat'],
                'perihal'        => $_POST['perihal'],
                'pemohon'        => $_POST['pemohon'],
                'tujuan_surat'   => $_POST['tujuan_surat'],
                'dibuat_oleh_id' => $_SESSION['user_id']
            ];

            if ($suratKeluarModel->create($data_to_save)) {
                set_message("Nomor surat berhasil dibuat: <strong>{$nomor_lengkap}</strong>", 'success');
            } else {
                set_message('Gagal menyimpan nomor surat ke database.', 'danger');
            }

        } catch (\PDOException $e) {
            set_message("Error database: " . $e->getMessage(), 'danger');
        }

        redirect('/dashboard');
    }
}

