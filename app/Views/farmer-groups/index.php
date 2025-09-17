<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Master Kelompok Tani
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
        <h3 class="font-bold text-gray-800 text-lg">Daftar Kelompok Tani</h3>
        ' . view('components/button', [
                'type' => 'link',
                'href' => url_to('FarmerGroups::new'),
                'text' => 'Tambah Baru',
                'color' => 'primary'
            ]) . '
    </div>';
    
    $table_data = [];
    foreach ($farmer_groups as $group) {
        $status_badge = view('components/badge', [
            'text' => ucfirst($group['status']),
            'color' => $group['status'] === 'active' ? 'green' : 'gray'
        ]);

        // Buat link pada nama kelompok tani
        $group_name_link = '<a href="'. url_to('FarmerGroups::show', $group['id']) .'" class="text-theme-primary hover:underline font-semibold">'. esc($group['name']) .'</a>';

        $table_data[] = [
            'code' => $group['code'],
            'name' => $group_name_link, // Gunakan nama yang sudah menjadi link
            'leader_name' => $group['leader_name'] ?? '-',
            'area_name' => $group['area_name'],
            'status' => $status_badge,
            'id' => $group['id']
        ];
    }

    $table = view('components/table', [
        'columns' => [
            'code' => 'Kode',
            'name' => 'Nama Kelompok',
            'leader_name' => 'Ketua',
            'area_name' => 'Wilayah',
            'status' => 'Status'
        ],
        'data' => $table_data,
        'actions' => 'farmer-groups/partials/actions',
        'rawColumns' => ['status', 'name'] // Tambahkan 'name' agar link bisa dirender
    ]);
    
    echo view('components/card', [
        'slot' => $card_header . '<div class="mt-4">' . $table . '</div>'
    ]);
    ?>
</div>
<?= $this->endSection() ?>