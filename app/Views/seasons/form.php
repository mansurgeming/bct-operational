<?= $this->extend('layout/main') ?>

<?php 
$isEditing = isset($season);
$title = $isEditing ? 'Edit Musim Tanam' : 'Tambah Musim Tanam Baru';
$formAction = $isEditing ? url_to('Seasons::update', $season['id']) : url_to('Seasons::create');
?>

<?= $this->section('title') ?>
<?= $title ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <?php
    $form_body = '
        <form action="'. $formAction .'" method="post" id="main-form">
            '. csrf_field() .'
            '. ($isEditing ? '<input type="hidden" name="_method" value="PUT">' : '') .'
            
            '. view('components/form_input', [
                'name' => 'name',
                'label' => 'Nama Musim',
                'value' => old('name', $season['name'] ?? ''),
                'placeholder' => 'Contoh: MK 2025',
                'required' => true,
                'error' => $errors['name'] ?? null
            ]) .'
            
            '. view('components/form_input', [
                'name' => 'start_date',
                'label' => 'Tanggal Mulai',
                'type' => 'date',
                'value' => old('start_date', $season['start_date'] ?? ''),
                'error' => $errors['start_date'] ?? null
            ]) .'

            '. view('components/form_input', [
                'name' => 'end_date',
                'label' => 'Tanggal Selesai',
                'type' => 'date',
                'value' => old('end_date', $season['end_date'] ?? ''),
                'error' => $errors['end_date'] ?? null
            ]) .'
        </form>
    ';

    $form_footer = 
        view('components/button', [
            'type' => 'link',
            'href' => url_to('Seasons::index'),
            'text' => 'Batal',
            'color' => 'light'
        ]) . ' ' .
        view('components/button', [
            'type' => 'submit',
            'text' => 'Simpan',
            'color' => 'primary',
            'addClass' => 'form-submit-btn'
        ]);

    echo view('components/card', [
        'title' => $title,
        'slot' => $form_body,
        'footer' => $form_footer
    ]);
    ?>

    <script>
        // kaitkan tombol submit di footer ke form
        document.querySelector('.form-submit-btn').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('main-form').submit();
        });
    </script>
<?= $this->endSection() ?>