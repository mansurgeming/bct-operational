<?= $this->extend('layout/main') ?>

<?php 
$isEditing = isset($variety);
$title = $isEditing ? 'Edit Varietas' : 'Tambah Varietas Baru';
$formAction = $isEditing ? url_to('Varieties::update', $variety['id']) : url_to('Varieties::create');
$currentCultivarGroup = old('cultivar_group_id', $variety['cultivar_group_id'] ?? '');
$currentStatus = old('status', $variety['status'] ?? 'active');
?>

<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<form action="<?= $formAction ?>" method="post">
    <?= csrf_field() ?>
    <?php if ($isEditing): ?>
        <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <?php
    $cultivar_group_options = '';
    foreach($cultivar_groups as $cg) {
        $selected = ($cg['id'] === $currentCultivarGroup) ? 'selected' : '';
        $cultivar_group_options .= '<option value="'.esc($cg['id']).'" '.$selected.'>'.esc($cg['name']).'</option>';
    }

    $form_body = '
        <div class="mb-4">
            <label for="cultivar_group_id" class="block text-sm font-medium text-gray-700">Kelompok Kultivar <span class="text-red-500">*</span></label>
            <select id="cultivar_group_id" name="cultivar_group_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md '. (isset($errors['cultivar_group_id']) ? 'border-red-500' : '') .'">
                <option value="">Pilih Kelompok Kultivar...</option>
                '. $cultivar_group_options .'
            </select>
            '. (isset($errors['cultivar_group_id']) ? '<p class="mt-2 text-sm text-red-600">'.esc($errors['cultivar_group_id']).'</p>' : '') .'
        </div>' .
        view('components/form_input', [ 
            'name' => 'code', 'label' => 'Kode Varietas', 'required' => true,
            'value' => old('code', $variety['code'] ?? ''), 'error' => $errors['code'] ?? null 
        ]) . 
        view('components/form_input', [ 
            'name' => 'name', 'label' => 'Nama Varietas', 'required' => true,
            'value' => old('name', $variety['name'] ?? ''), 'error' => $errors['name'] ?? null 
        ]) . '
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="description" id="description" rows="3" class="shadow-sm focus:ring-theme-primary focus:border-theme-primary mt-1 block w-full sm:text-sm border-gray-300 rounded-md">' . old('description', $variety['description'] ?? '') . '</textarea>
        </div>
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" name="status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md">
                <option value="active" ' . ($currentStatus === 'active' ? 'selected' : '') . '>Active</option>
                <option value="inactive" ' . ($currentStatus === 'inactive' ? 'selected' : '') . '>Inactive</option>
            </select>
        </div>';

    $form_footer = 
        view('components/button', ['type' => 'link', 'href' => url_to('Varieties::index'), 'text' => 'Batal', 'color' => 'light']) . ' ' .
        view('components/button', ['type' => 'submit', 'text' => 'Simpan', 'color' => 'primary']);

    echo view('components/card', ['title' => $title, 'slot' => $form_body, 'footer' => $form_footer]);
    ?>
</form>
<?= $this->endSection() ?>