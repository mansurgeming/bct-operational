<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Master Musim Tanam
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="space-y-4">
    <?php
    // Tampilkan notifikasi jika ada
    $session = session();
    if ($session->getFlashdata('success')) {
        echo view('components/alert', ['type' => 'success', 'message' => $session->getFlashdata('success')]);
    }

    // Buat card
    $card_header = '
    <div class="flex justify-between items-center">
        <h3 class="font-bold text-gray-800 text-lg">Daftar Musim Tanam</h3>
        ' . view('components/button', [
                'type' => 'link',
                'href' => base_url('seasons/new'),
                'text' => 'Tambah Baru',
                'color' => 'primary'
            ]) . '
    </div>';

    $table = view('components/table', [
        'columns' => [
            'name' => 'Nama Musim',
            'start_date' => 'Tanggal Mulai',
            'end_date' => 'Tanggal Selesai'
        ],
        'data' => $seasons,
        'actions' => 'seasons/partials/actions'
    ]);
    
    echo view('components/card', [
        'slot' => $card_header . '<div class="mt-4">' . $table . '</div>'
    ]);
    ?>
</div>
<?= $this->endSection() ?>