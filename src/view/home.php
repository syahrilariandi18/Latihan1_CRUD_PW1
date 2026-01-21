<?php
require_once '../src/view/layout/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="p-5 mb-4 bg-light rounded-3 border">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold text-primary mb-4">Selamat Datang</h1>
            <p class="col-md-8 fs-4 text-muted">Ini adalah halaman dashboard Latihan CRUD Syahril.</p>
            <hr class="my-4">
            
            <a href="index.php?page=mahasiswa&action=list" class="btn btn-primary btn-lg px-4 shadow">
                <i class="bi bi-people-fill me-2"></i> Lihat Data Mahasiswa
            </a>
        </div>
    </div>
</div>

<?php
require_once '../src/view/layout/footer.php';
?>