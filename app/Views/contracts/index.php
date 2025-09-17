<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Manajemen Kontrak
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
        <h3 class="font-bold text-gray-800 text-lg">Daftar Kontrak Kemitraan</h3>
        ' . view('components/button', [
                'type' => 'link',
                'href' => url_to('Contracts::new'),
                'text' => 'Buat Kontrak Baru',
                'color' => 'primary'
            ]) . '
    </div>';
    
    $table_data = [];
    foreach ($contracts as $contract) {
        $status_colors = [
            'draft' => 'gray', 'approved' => 'blue', 'active' => 'green',
            'harvested' => 'yellow', 'settled' => 'green', 'closed' => 'gray', 'cancelled' => 'red'
        ];
        $status_badge = view('components/badge', [
            'text' => ucfirst($contract['status']),
            'color' => $status_colors[$contract['status']] ?? 'gray'
        ]);
        $table_data[] = [
            'contract_code' => $contract['contract_code'],
            'farmer_name' => $contract['farmer_name'],
            'variety_name' => $contract['variety_name'],
            'season_name' => $contract['season_name'],
            'land_area' => number_format($contract['land_area'], 2) . ' Ha',
            'status' => $status_badge,
            'id' => $contract['id']
        ];
    }

    $table = view('components/table', [
        'columns' => [
            'contract_code' => 'No. Kontrak',
            'farmer_name' => 'Petani',
            'variety_name' => 'Varietas',
            'season_name' => 'Musim',
            'land_area' => 'Luas Lahan',
            'status' => 'Status'
        ],
        'data' => $table_data,
        'actions' => 'contracts/partials/actions',
        'rawColumns' => ['status']
    ]);
    
    echo view('components/card', [
        'slot' => $card_header . '<div class="mt-4">' . $table . '</div>'
    ]);
    ?>
</div>
<?= $this->endSection() ?>