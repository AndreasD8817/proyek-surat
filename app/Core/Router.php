<?php
// File: app/Core/Router.php

class Router {
    // Array untuk menyimpan semua rute yang terdaftar
    protected $routes = [
        'GET' => [],
        'POST' => []
    ];

    // Metode untuk mendaftarkan rute GET
    public function get($uri, $controllerAction) {
        $this->routes['GET'][$uri] = $controllerAction;
    }

    // Metode untuk mendaftarkan rute POST
    public function post($uri, $controllerAction) {
        $this->routes['POST'][$uri] = $controllerAction;
    }

    // Metode utama untuk menangani permintaan
    public function dispatch() {
        // Ambil URI dan method dari request saat ini
        $uri = '/' . ($_GET['url'] ?? '');
        $method = $_SERVER['REQUEST_METHOD'];

        // Cek apakah rute ada di daftar untuk method yang sesuai
        if (array_key_exists($uri, $this->routes[$method])) {
            // Ambil nama Controller dan method dari daftar rute
            [$controller, $action] = $this->routes[$method][$uri];
            
            // Panggil metode untuk menjalankan controller
            $this->callAction($controller, $action);
        } else {
            // Jika rute tidak ditemukan, tampilkan halaman 404
            $this->showNotFound();
        }
    }

    // Metode untuk memanggil controller dan action
    protected function callAction($controller, $action) {
        // Cek apakah file controller ada
        $controllerFile = __DIR__ . "/../Controllers/{$controller}.php";
        if (!file_exists($controllerFile)) {
            $this->showNotFound("Controller file not found: {$controllerFile}");
            return;
        }
        require_once $controllerFile;

        // Cek apakah class controller ada
        if (!class_exists($controller)) {
            $this->showNotFound("Controller class not found: {$controller}");
            return;
        }
        $controllerInstance = new $controller();

        // Cek apakah method/action ada di dalam controller
        if (!method_exists($controllerInstance, $action)) {
            $this->showNotFound("Action not found: {$action} in {$controller}");
            return;
        }

        // Panggil method/action
        $controllerInstance->$action();
    }

    // Metode untuk menampilkan halaman 'Not Found'
    protected function showNotFound($message = 'Halaman tidak ditemukan.') {
        http_response_code(404);
        echo "<h1>404 Not Found</h1>";
        echo "<p>{$message}</p>";
        // Di aplikasi nyata, Anda akan me-load sebuah view 404 yang cantik
        // require '../app/Views/errors/404.php';
    }
}