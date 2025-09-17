<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Master Varietas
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
        <h3 class="font-bold text-gray-800 text-lg">Daftar Varietas</h3>
        ' . view('components/button', [
                'type' => 'link',
                'href' => url_to('Varieties::new'),
                'text' => 'Tambah Baru',
                'color' => 'primary'
            ]) . '
    </div>';
    
    $table_data = [];
    foreach ($varieties as $variety) {
        $status_badge = view('components/badge', [
            'text' => ucfirst($variety['status']),
            'color' => $variety['status'] === 'active' ? 'green' : 'gray'
        ]);
        $table_data[] = [
            'cultivar_group_name' => $variety['cultivar_group_name'],
            'code' => $variety['code'],
            'name' => $variety['name'],
            'status' => $status_badge,
            'id' => $variety['id']
        ];
    }

    $table = view('components/table', [
        'columns' => [
            'cultivar_group_name' => 'Kelompok Kultivar',
            'code' => 'Kode',
            'name' => 'Nama Varietas',
            'status' => 'Status'
        ],
        'data' => $table_data,
        'actions' => 'varieties/partials/actions',
        'rawColumns' => ['status']
    ]);
    
    echo view('components/card', [
        'slot' => $card_header . '<div class="mt-4">' . $table . '</div>'
    ]);
    ?>
</div>
<?= $this->endSection() ?>