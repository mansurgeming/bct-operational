<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Master Gudang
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
        <h3 class="font-bold text-gray-800 text-lg">Daftar Gudang</h3>
        ' . view('components/button', [
                'type' => 'link',
                'href' => base_url('warehouses/new'),
                'text' => 'Tambah Baru',
                'color' => 'primary'
            ]) . '
    </div>';
    
    // Siapkan data untuk tabel
    $table_data = [];
    foreach ($warehouses as $wh) {
        $status_badge = view('components/badge', [
            'text' => ucfirst($wh['status']),
            'color' => $wh['status'] === 'active' ? 'green' : 'gray'
        ]);
        $table_data[] = [
            'code' => $wh['code'],
            'name' => $wh['name'],
            'location' => $wh['location'],
            'status' => $status_badge,
            'id' => $wh['id'] // <-- TAMBAHKAN BARIS INI
        ];
    }

    $table = view('components/table', [
        'columns' => [
            'code' => 'Kode',
            'name' => 'Nama Gudang',
            'location' => 'Lokasi',
            'status' => 'Status'
        ],
        'data' => $table_data,
        'actions' => 'warehouses/partials/actions',
        'rawColumns' => ['status']
    ]);
    
    echo view('components/card', [
        'slot' => $card_header . '<div class="mt-4">' . $table . '</div>'
    ]);
    ?>
</div>
<?= $this->endSection() ?>