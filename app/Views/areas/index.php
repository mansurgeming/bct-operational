<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Master Wilayah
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
        <h3 class="font-bold text-gray-800 text-lg">Daftar Wilayah</h3>
        ' . view('components/button', [
                'type' => 'link',
                'href' => url_to('Areas::new'),
                'text' => 'Tambah Baru',
                'color' => 'primary'
            ]) . '
    </div>';
    
    $table_data = [];
    foreach ($areas as $area) {
        $status_badge = view('components/badge', [
            'text' => ucfirst($area['status']),
            'color' => $area['status'] === 'active' ? 'green' : 'gray'
        ]);
        $table_data[] = [
            'name' => $area['name'],
            'type' => ucfirst($area['type']),
            'parent_name' => $area['parent_name'] ?? '-',
            'status' => $status_badge,
            'id' => $area['id']
        ];
    }

    $table = view('components/table', [
        'columns' => [
            'name' => 'Nama Wilayah',
            'type' => 'Tipe',
            'parent_name' => 'Wilayah Induk',
            'status' => 'Status'
        ],
        'data' => $table_data,
        'actions' => 'areas/partials/actions',
        'rawColumns' => ['status']
    ]);
    
    echo view('components/card', [
        'slot' => $card_header . '<div class="mt-4">' . $table . '</div>'
    ]);
    ?>
</div>
<?= $this->endSection() ?>