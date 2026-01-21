<?php include_once __DIR__ . '/../layout/header.php'; ?>

<div class="container mt-5 mb-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="text-decoration-none" href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a class="text-decoration-none" href="index.php?page=mahasiswa&action=list">Data Mahasiswa</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Mahasiswa</li>
        </ol>
    </nav>
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-dark text-white text-center rounded-top-4">
            <h4 class="mt-2">Data Mahasiswa</h4>
        </div>
        
        <div class="card-body p-4">
            
            <form action="?page=mahasiswa&action=input" method="POST" class="needs-validation" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required pattern="[0-9]+">
                        <div class="invalid-feedback">
                            *NIM wajib diisi dan harus berupa angka.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                        <div class="invalid-feedback">
                            Nama wajib diisi.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" placeholder="Contoh: Subang" required>
                        <div class="invalid-feedback">
                            Tempat lahir wajib diisi.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" class="form-control" required>
                        <div class="invalid-feedback">
                            Tanggal lahir wajib diisi.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label d-block">Jenis Kelamin</label>
                        <div class="row">
                            <div class="col-auto">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="lakiLaki" value="Laki-laki" required>
                                    <label class="form-check-label" for="lakiLaki">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan">
                                    <label class="form-check-label" for="perempuan">Perempuan</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="invalid-feedback mt-0">
                                    Pilihan jenis kelamin wajib diisi.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="tlpn" class="form-control" placeholder="Masukkan nomor telepon" required pattern="[0-9]+">
                        <div class="invalid-feedback">
                            **Nomor telepon wajib diisi dan harus berupa angka.
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                        <div class="invalid-feedback">
                            Alamat wajib diisi.
                        </div>
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <button type="submit" class="btn btn-primary text-white px-4 me-2">Simpan</button>
                    <a href="?page=mahasiswa&action=list" class="btn btn-secondary px-4">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include_once __DIR__ . '/../layout/footer.php'; ?>

<script>
// Example starter JavaScript for disabling form submissions if there are invalid fields
(function () {
    'use strict'
    
    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.querySelectorAll('.needs-validation')
    
    // Loop over them and prevent submission
    Array.prototype.slice.call(forms)
    .forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            
            form.classList.add('was-validated')
        }, false)
    })
})()
</script>