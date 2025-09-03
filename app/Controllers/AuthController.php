<?php
// File: app/Controllers/AuthController.php

// Muat semua file yang dibutuhkan di awal
require_once __DIR__ . '/../Models/Database.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Core/helpers.php'; // <--- INI BARIS YANG DITAMBAHKAN

class AuthController {

    /**
     * Menampilkan halaman form login.
     */
    public function showLoginForm() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        $csrf_token = $_SESSION['csrf_token'];
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    /**
     * Memproses data dari form login.
     */
    public function loginProcess() {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('CSRF token validation failed!');
        }
        unset($_SESSION['csrf_token']);

        if (empty($_POST['username']) || empty($_POST['password'])) {
            $_SESSION['error_message'] = 'Username dan password tidak boleh kosong.';
            redirect('/'); // Sekarang fungsi redirect() sudah dikenali
        }

        try {
            $pdo = Database::getInstance();
            $userModel = new User($pdo);
            
            $user = $userModel->findByUsername($_POST['username']);

            if ($user && password_verify($_POST['password'], $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['opd_id'] = $user['opd_id'];
                
                redirect('/dashboard'); // Sekarang fungsi redirect() sudah dikenali
            } else {
                $_SESSION['error_message'] = 'Username atau password salah.';
                redirect('/'); // Sekarang fungsi redirect() sudah dikenali
            }
        } catch (\PDOException $e) {
            die("Error saat login: " . $e->getMessage());
        }
    }

    /**
     * Menghapus session dan mengarahkan ke halaman login.
     */
    public function logout() {
        session_unset();
        session_destroy();
        redirect('/'); // Sekarang fungsi redirect() sudah dikenali
    }
}
