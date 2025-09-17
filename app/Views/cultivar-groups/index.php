<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Master Kelompok Kultivar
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
        <h3 class="font-bold text-gray-800 text-lg">Daftar Kelompok Kultivar</h3>
        ' . view('components/button', [
                'type' => 'link',
                'href' => url_to('CultivarGroups::new'),
                'text' => 'Tambah Baru',
                'color' => 'primary'
            ]) . '
    </div>';
    
    // Siapkan data untuk tabel
    $table_data = [];
    foreach ($cultivar_groups as $cg) {
        $status_badge = view('components/badge', [
            'text' => ucfirst($cg['status']),
            'color' => $cg['status'] === 'active' ? 'green' : 'gray'
        ]);
        $table_data[] = [
            'crop_name' => $cg['crop_name'],
            'code' => $cg['code'],
            'name' => $cg['name'],
            'status' => $status_badge,
            'id' => $cg['id']
        ];
    }

    $table = view('components/table', [
        'columns' => [
            'crop_name' => 'Komoditas',
            'code' => 'Kode',
            'name' => 'Nama Kelompok',
            'status' => 'Status'
        ],
        'data' => $table_data,
        'actions' => 'cultivar-groups/partials/actions',
        'rawColumns' => ['status']
    ]);
    
    echo view('components/card', [
        'slot' => $card_header . '<div class="mt-4">' . $table . '</div>'
    ]);
    ?>
</div>
<?= $this->endSection() ?>