<?php
// File: app/Models/User.php

class User {
    private $pdo; // Properti untuk menampung koneksi database

    // Constructor untuk menerima koneksi PDO saat objek dibuat
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Cari user berdasarkan username.
     * Menggunakan prepared statement untuk keamanan.
     * @param string $username
     * @return mixed Array data user jika ditemukan, false jika tidak.
     */
    public function findByUsername($username) {
        // Siapkan query dengan placeholder (?) untuk mencegah SQL Injection
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ? AND is_active = 1");
        
        // Eksekusi query dengan data yang aman
        $stmt->execute([$username]);
        
        // Ambil hasilnya
        return $stmt->fetch();
    }
}