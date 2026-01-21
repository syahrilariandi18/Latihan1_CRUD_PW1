<?php if (isset($_GET['status'])): 

    $status = $_GET['status']; 
    
    // Daftar semua jenis alert dan pesannya
    $alerts = [
        // Input
        'input_success' => [
            'type' => 'success',
            'message' => 'Data berhasil disimpan!'
        ],
        'input_error' => [
            'type' => 'danger',
            'message' => 'Gagal menyimpan data. Silakan coba lagi.'
        ],

        // Edit
        'edit_success' => [
            'type' => 'info',
            'message' => 'Data berhasil diperbarui!'
        ],
        'edit_error' => [
            'type' => 'danger',
            'message' => 'Gagal memperbarui data. Silakan coba lagi.'
        ],

        // Delete
        'delete_success' => [
            'type' => 'warning',
            'message' => 'Data berhasil dihapus!'
        ],
        'delete_error' => [
            'type' => 'danger',
            'message' => 'Gagal menghapus data. Silakan coba lagi.'
        ]
    ];

    // Tampilkan alert sesuai status di URL
    if (array_key_exists($status, $alerts)): 
        $alert = $alerts[$status];
?>
<div class="alert alert-<?= $alert['type']; ?> alert-dismissible fade show mt-3" role="alert">
    <?= $alert['message']; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>
<?php endif; ?>