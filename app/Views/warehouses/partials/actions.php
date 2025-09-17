<?php
// Tombol Edit
echo view('components/button', [
    'type' => 'link',
    'href' => url_to('Warehouses::edit', $item['id']),
    'text' => 'Edit',
    'color' => 'primary',
    'size' => 'sm'
]);
?>

<form action="<?= url_to('Warehouses::delete', $item['id']) ?>" method="post" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="DELETE">
    <?= view('components/button', [
        'type' => 'submit',
        'text' => 'Hapus',
        'color' => 'danger',
        'size' => 'sm'
    ]) ?>
</form>