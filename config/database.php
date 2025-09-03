<?php
// File: config/database.php

// Komentar: File ini hanya mengambil konfigurasi dari variabel 
// environment (.env) dan mengembalikannya sebagai array.
// Tanda ?? 'nilai_default' digunakan untuk memberikan nilai default
// jika variabel di .env tidak ditemukan.

return [
    'host' => $_ENV['DB_HOST'] ?? 'localhost',
    'port' => $_ENV['DB_PORT'] ?? '3306',
    'dbname' => $_ENV['DB_DATABASE'] ?? '',
    'user' => $_ENV['DB_USERNAME'] ?? 'root',
    'password' => $_ENV['DB_PASSWORD'] ?? ''
];