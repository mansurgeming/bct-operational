<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Master Produk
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
        <h3 class="font-bold text-gray-800 text-lg">Daftar Produk</h3>
        ' . view('components/button', [
                'type' => 'link',
                'href' => url_to('Products::new'),
                'text' => 'Tambah Baru',
                'color' => 'primary'
            ]) . '
    </div>';
    
    $table_data = [];
    foreach ($products as $product) {
        $status_badge = view('components/badge', [
            'text' => ucfirst($product['status']),
            'color' => $product['status'] === 'active' ? 'green' : 'gray'
        ]);
        $table_data[] = [
            'sku' => $product['sku'],
            'name' => $product['name'],
            'variety_name' => $product['variety_name'],
            'unit' => $product['unit'],
            'status' => $status_badge,
            'id' => $product['id']
        ];
    }

    $table = view('components/table', [
        'columns' => [
            'sku' => 'SKU',
            'name' => 'Nama Produk',
            'variety_name' => 'Varietas',
            'unit' => 'Unit',
            'status' => 'Status'
        ],
        'data' => $table_data,
        'actions' => 'products/partials/actions',
        'rawColumns' => ['status']
    ]);
    
    echo view('components/card', [
        'slot' => $card_header . '<div class="mt-4">' . $table . '</div>'
    ]);
    ?>
</div>
<?= $this->endSection() ?>