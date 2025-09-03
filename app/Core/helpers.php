<?php
// File: app/Core/helpers.php

if (!function_exists('is_logged_in')) {
    /**
     * Memeriksa apakah pengguna sudah login.
     * @return bool
     */
    function is_logged_in() {
        return isset($_SESSION['user_id']);
    }
}

if (!function_exists('redirect')) {
    /**
     * Mengarahkan pengguna ke URL lain.
     * @param string $url
     */
    function redirect($url) {
        header('Location: ' . $url);
        exit();
    }
}

if (!function_exists('set_message')) {
    /**
     * Fungsi baru: Menyiapkan notifikasi untuk ditampilkan di halaman berikutnya.
     * @param string $message Pesan notifikasi.
     * @param string $type Tipe notifikasi (success, danger, warning, info).
     */
    function set_message($message, $type = 'info') {
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $type;
    }
}

if (!function_exists('view')) {
    /**
     * Fungsi baru: Memuat file view dan meneruskan data ke dalamnya.
     * @param string $path Path ke file view (tanpa .php). Contoh: 'surat/dashboard'
     * @param array $data Data yang akan diekstrak menjadi variabel di dalam view.
     */
    function view($path, $data = []) {
        // Mengubah kunci array menjadi variabel (misal: $data['title'] menjadi $title)
        extract($data);

        // Membangun path lengkap ke file view
        $file = __DIR__ . '/../Views/' . $path . '.php';

        if (file_exists($file)) {
            // Jika file ada, muat file tersebut
            require_once $file;
        } else {
            // Jika file tidak ditemukan, tampilkan error
            die("View not found at path: {$file}");
        }
    }
}

if (!function_exists('is_superadmin')) {
    /**
     * Fungsi baru: Memeriksa apakah role pengguna adalah superadmin.
     * @return bool
     */
    function is_superadmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin';
    }
}