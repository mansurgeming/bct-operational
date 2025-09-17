<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Master Petani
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
        <h3 class="font-bold text-gray-800 text-lg">Daftar Petani</h3>
        ' . view('components/button', [
                'type' => 'link',
                'href' => url_to('Farmers::new'),
                'text' => 'Tambah Baru',
                'color' => 'primary'
            ]) . '
    </div>';
    
    $table_data = [];
    foreach ($farmers as $farmer) {
        $status_badge = view('components/badge', [
            'text' => ucfirst($farmer['status']),
            'color' => $farmer['status'] === 'active' ? 'green' : 'gray'
        ]);
        $table_data[] = [
            'code' => $farmer['code'],
            'name' => $farmer['name'],
            'phone' => $farmer['phone'],
            'area_name' => $farmer['area_name'],
            'status' => $status_badge,
            'id' => $farmer['id']
        ];
    }

    $table = view('components/table', [
        'columns' => [
            'code' => 'Kode',
            'name' => 'Nama Petani',
            'phone' => 'No. Telepon',
            'area_name' => 'Wilayah',
            'status' => 'Status'
        ],
        'data' => $table_data,
        'actions' => 'farmers/partials/actions',
        'rawColumns' => ['status']
    ]);
    
    echo view('components/card', [
        'slot' => $card_header . '<div class="mt-4">' . $table . '</div>'
    ]);
    ?>
</div>
<?= $this->endSection() ?>