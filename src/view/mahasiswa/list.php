<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container">
    <div class="row mt-4 mb-3">
        <div class="col d-flex justify-content-between align-items-center">
            
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0"> 
                    <li class="breadcrumb-item"><a class="text-decoration-none" href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Data Mahasiswa</li>
                </ol>
            </nav>

            <a href="?page=mahasiswa&action=tambah" class="btn btn-primary btn-sm btn-logout-anim">
                <i class="bi bi-plus-lg"></i> Tambah Data
            </a>
            
        </div>
    </div>
    
    <div class="row">
        <div class="col">
            <table class="table table-hover shadow-sm"> 
                <thead class="table-dark"> 
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">NIM</th>
                        <th scope="col">Nama</th>
                        <th scope="col">TTL</th>
                        <th scope="col">Telepon</th>
                        <th scope="col">Alamat</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($data as $m):
                    ?>
                    <tr>
                        <th scope="row"><?= $no++ ?></th>
                        <td><?= $m['nim'] ?></td>
                        <td><?= $m['nama'] ?></td>
                        <td><?= $m['tempat_lahir'] . ", " . $m['tanggal_lahir'] ?></td>
                        <td><?= $m['telepon'] ?></td>
                        <td><?= $m['alamat'] ?></td>
                        <td class="text-center">
                            <a href="?page=mahasiswa&action=hapus&nim=<?= $m['nim']; ?>" class="text-danger me-2" onclick="return confirm('Yakin ingin menghapus data <?= $m['nama']; ?>?');" title="Hapus">
                                <i class="bi bi-trash-fill"></i>
                            </a>
                            <a href="?page=mahasiswa&action=edit&nim=<?= $m['nim']; ?>" class="text-secondary" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>