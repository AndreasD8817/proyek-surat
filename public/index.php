<?php
// File: public/index.php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// Sekarang kita hanya perlu require_once file Router
require_once __DIR__ . '/../app/Core/Router.php';

// Buat instance baru dari Router
$router = new Router();

// ==========================================================
// == DAFTAR RUTE APLIKASI ANDA ADA DI SINI ==
// ==========================================================
// Format: $router->method('/URL', ['NamaController', 'namaMethod']);

// Rute untuk Halaman Utama & Login
$router->get('/', ['AuthController', 'showLoginForm']);
$router->post('/login', ['AuthController', 'loginProcess']);
$router->get('/logout', ['AuthController', 'logout']);
$router->post('/surat/keluar/simpan', ['SuratController', 'saveSuratKeluar']);
// Rute BARU untuk Surat Masuk
$router->post('/surat/masuk/simpan', ['SuratController', 'saveSuratMasuk']);

// Rute untuk Dashboard
$router->get('/dashboard', ['SuratController', 'showDashboard']);

// ==========================================================

// Jalankan Router untuk menangani permintaan
$router->dispatch();