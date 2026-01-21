<?php include_once __DIR__ . '/../layout/header.php'; ?>
<?php include_once __DIR__ . '/../layout/alert.php'; ?>

<div class="container mt-5 mb-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="text-decoration-none" href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a class="text-decoration-none" href="index.php?page=mahasiswa&action=list">Data Mahasiswa</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Data Mahasiswa</li>
        </ol>
    </nav>
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-info text-white text-center rounded-top-4">
            <h4 class="mt-2">Edit Data Mahasiswa</h4>
        </div>
        
        <div class="card-body p-4">
            
            <form action="?page=mahasiswa&action=update" method="POST" class="needs-validation" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" value="<?= htmlspecialchars($data['nim']); ?>" readonly>
                        <div class="invalid-feedback">
                            *NIM wajib diisi dan harus berupa angka.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']); ?>" required>
                        <div class="invalid-feedback">
                            Nama wajib diisi.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($data['tempat_lahir']); ?>" required>
                        <div class="invalid-feedback">
                            Tempat lahir wajib diisi.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" class="form-control" value="<?= htmlspecialchars($data['tanggal_lahir']); ?>" required>
                        <div class="invalid-feedback">
                            Tanggal lahir wajib diisi.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">--- Pilih ---</option>
                            <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                        <div class="invalid-feedback">
                            Pilihan jenis kelamin wajib diisi.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="tlpn" class="form-control" value="<?= htmlspecialchars($data['telepon']); ?>" required pattern="[0-9]+">
                        <div class="invalid-feedback">
                            Nomor telepon wajib diisi dan harus berupa angka.
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($data['alamat']); ?></textarea>
                        <div class="invalid-feedback">
                            Alamat wajib diisi.
                        </div>
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <button type="submit" class="btn btn-info text-white px-4 me-2">Simpan Perubahan</button>
                    <a href="?page=mahasiswa&action=list" class="btn btn-secondary px-4">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include_once __DIR__ . '/../layout/footer.php'; ?>