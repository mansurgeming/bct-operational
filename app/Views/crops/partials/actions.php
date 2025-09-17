<?php
echo view('components/button', [
    'type' => 'link',
    'href' => url_to('Crops::edit', $item['id']), // Wajib url_to()
    'text' => 'Edit',
    'color' => 'primary',
    'size' => 'sm'
]);
?>

<form action="<?= url_to('Crops::delete', $item['id']) // Wajib url_to() ?>" method="post" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="DELETE">
    <?= view('components/button', [
        'type' => 'submit',
        'text' => 'Hapus',
        'color' => 'danger',
        'size' => 'sm'
    ]) ?>
</form>