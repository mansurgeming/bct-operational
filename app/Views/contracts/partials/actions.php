<?php
echo view('components/button', [
    'type' => 'link',
    'href' => url_to('Contracts::edit', $item['id']),
    'text' => 'Edit',
    'color' => 'primary',
    'size' => 'sm'
]);
?>

<form action="<?= url_to('Contracts::delete', $item['id']) ?>" method="post" class="inline-block" onsubmit="return confirm('PERHATIAN: Menghapus kontrak akan menghapus semua data transaksi terkait (penyaluran dana, biaya, panen). Lanjutkan?');">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="DELETE">
    <?= view('components/button', [
        'type' => 'submit',
        'text' => 'Hapus',
        'color' => 'danger',
        'size' => 'sm'
    ]) ?>
</form>