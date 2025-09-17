<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Master Komoditas
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="space-y-4">
    <?php
    $session = session();
    if ($session->getFlashdata('success')) {
        echo view('components/alert', ['type' => 'success', 'message' => $session->getFlashdata('success')]);
    }

    $card_header = '
    <div class="flex justify-between items-center">
        <h3 class="font-bold text-gray-800 text-lg">Daftar Komoditas</h3>
        ' . view('components/button', [
                'type' => 'link',
                'href' => url_to('Crops::new'), // Gunakan url_to()
                'text' => 'Tambah Baru',
                'color' => 'primary'
            ]) . '
    </div>';
    
    // Siapkan data untuk tabel
    $table_data = [];
    foreach ($crops as $crop) {
        $status_badge = view('components/badge', [
            'text' => ucfirst($crop['status']),
            'color' => $crop['status'] === 'active' ? 'green' : 'gray'
        ]);
        $table_data[] = [
            'code' => $crop['code'],
            'name' => $crop['name'],
            'status' => $status_badge,
            'id' => $crop['id'] // Wajib sertakan ID untuk actions
        ];
    }

    $table = view('components/table', [
        'columns' => [
            'code' => 'Kode',
            'name' => 'Nama Komoditas',
            'status' => 'Status'
        ],
        'data' => $table_data,
        'actions' => 'crops/partials/actions',
        'rawColumns' => ['status'] // Beritahu tabel kolom 'status' berisi HTML
    ]);
    
    echo view('components/card', [
        'slot' => $card_header . '<div class="mt-4">' . $table . '</div>'
    ]);
    ?>
</div>
<?= $this->endSection() ?>