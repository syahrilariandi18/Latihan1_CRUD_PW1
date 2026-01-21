<?php
session_start();

// Aktifkan tampilan error agar mudah debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Ambil parameter dari URL
$page = $_GET['page'] ?? 'home'; 
$action = $_GET['action'] ?? 'index';

// Proteksi: Jika belum login dan tidak di halaman login, lempar ke login
if (!isset($_SESSION['user']) && $page !== 'auth') {
    header("Location: index.php?page=auth&action=view");
    exit;
}

// Routing berdasarkan nilai $page
switch ($page) {

    case 'auth':
        require_once '../src/controller/AuthController.php';
        $controller = new \src\controller\AuthController();

        if ($action == 'login') {
            $controller->login();
        } elseif ($action == 'logout') {
            $controller->logout();
        } else {
            $controller->showLoginForm();
        }
        break;

    case 'mahasiswa':
        require_once '../src/controller/MahasiswaController.php';
        $controller = new \src\controller\MahasiswaController();

        switch ($action) {
            case 'list':
                $controller->ListMahasiswa();
                break;

            case 'tambah':
                $controller->FormTambah();
                break;

            case 'input':
                $controller->InputData();
                break;

            case 'edit':
                $nim = $_GET['nim'] ?? null;
                $controller->FormEdit($nim);
                break;

            case 'update':
                $controller->UpdateData();
                break;

            case 'hapus':
                $nim = $_GET['nim'] ?? null;
                $controller->HapusData($nim);
                break;

            default:
                $controller->ListMahasiswa();
                break;
        }
        break;

    default:
        require_once '../src/view/home.php';
        break;
}
