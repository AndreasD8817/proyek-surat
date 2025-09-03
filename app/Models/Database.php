<?php
// File: app/Models/Database.php

class Database {
    // Properti untuk menyimpan instance koneksi
    private static $instance = null;
    private $pdo;

    // Constructor dibuat private agar tidak bisa dibuat instance dari luar
    private function __construct() {
        // Ambil konfigurasi dari file config/database.php
        $config = require_once __DIR__ . '/../../config/database.php';
        
        // Siapkan DSN (Data Source Name)
        $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset=utf8mb4";
        
        // Opsi untuk koneksi PDO
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Tampilkan error sebagai exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Hasil query sebagai associative array
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        // Coba buat koneksi
        try {
            $this->pdo = new PDO($dsn, $config['user'], $config['password'], $options);
        } catch (\PDOException $e) {
            // Jika gagal, tampilkan pesan error dan hentikan aplikasi
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    // Metode static untuk mendapatkan satu-satunya instance koneksi
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->pdo;
    }
}