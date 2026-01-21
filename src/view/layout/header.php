<!doctype html>
<html lang="en" class="h-100">  
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Latihan CRUD</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" 
        rel="stylesheet">
    </head>

<body class="d-flex flex-column h-100">
    <!-- Navbar -->
    <?php
    // Ambil halaman saat ini dari URL, jika kosong default ke 'home'
    $page = isset($_GET['page']) ? $_GET['page'] : 'home';
    ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand mb-0 h1" href="index.php?page=home">Latihan CRUD</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>                
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-danger fw-bold" href="index.php?page=auth&action=logout">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

      <!-- Konten utama -->
      <main class="flex-shrink-0">
      <div class="container mt-4 mb-5">