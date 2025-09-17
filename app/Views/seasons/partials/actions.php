<?php
// Tombol Edit
echo view('components/button', [
    'type' => 'link',
    // MENGGUNAKAN url_to() UNTUK MEMBUAT LINK EDIT YANG BENAR
    'href' => url_to('Seasons::edit', $item['id']),
    'text' => 'Edit',
    'color' => 'primary',
    'size' => 'sm'
]);
?>

<form action="<?= url_to('Seasons::delete', $item['id']) // MENGGUNAKAN url_to() UNTUK ACTION FORM YANG BENAR ?>" method="post" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="DELETE">
    
    <?= view('components/button', [
        'type' => 'submit',
        'text' => 'Hapus',
        'color' => 'danger',
        'size' => 'sm'
    ]) ?>
</form>