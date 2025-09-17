<?= $this->extend('layout/main') ?>

<?php 
$isEditing = isset($cultivar_group);
$title = $isEditing ? 'Edit Kelompok Kultivar' : 'Tambah Kelompok Baru';
$formAction = $isEditing ? url_to('CultivarGroups::update', $cultivar_group['id']) : url_to('CultivarGroups::create');
$currentCrop = old('crop_id', $cultivar_group['crop_id'] ?? '');
$currentStatus = old('status', $cultivar_group['status'] ?? 'active');
?>

<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<form action="<?= $formAction ?>" method="post">
    <?= csrf_field() ?>
    <?php if ($isEditing): ?>
        <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <?php
    // Dropdown untuk Komoditas
    $crop_options = '';
    foreach($crops as $crop) {
        $selected = ($crop['id'] === $currentCrop) ? 'selected' : '';
        $crop_options .= '<option value="'.esc($crop['id']).'" '.$selected.'>'.esc($crop['name']).'</option>';
    }

    $form_body = '
        <div class="mb-4">
            <label for="crop_id" class="block text-sm font-medium text-gray-700">Komoditas <span class="text-red-500">*</span></label>
            <select id="crop_id" name="crop_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md '. (isset($errors['crop_id']) ? 'border-red-500' : '') .'">
                <option value="">Pilih Komoditas...</option>
                '. $crop_options .'
            </select>
            '. (isset($errors['crop_id']) ? '<p class="mt-2 text-sm text-red-600">'.esc($errors['crop_id']).'</p>' : '') .'
        </div>' .
        view('components/form_input', [ 
            'name' => 'code', 
            'label' => 'Kode Kelompok', 
            'required' => true,
            'value' => old('code', $cultivar_group['code'] ?? ''), 
            'error' => $errors['code'] ?? null 
        ]) . 
        view('components/form_input', [ 
            'name' => 'name', 
            'label' => 'Nama Kelompok', 
            'required' => true,
            'value' => old('name', $cultivar_group['name'] ?? ''), 
            'error' => $errors['name'] ?? null 
        ]) . '
        <div class="mb-4">
            <label for="notes" class="block text-sm font-medium text-gray-700">Catatan</label>
            <textarea name="notes" id="notes" rows="3" class="shadow-sm focus:ring-theme-primary focus:border-theme-primary mt-1 block w-full sm:text-sm border-gray-300 rounded-md">' . old('notes', $cultivar_group['notes'] ?? '') . '</textarea>
        </div>
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" name="status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md">
                <option value="active" ' . ($currentStatus === 'active' ? 'selected' : '') . '>Active</option>
                <option value="inactive" ' . ($currentStatus === 'inactive' ? 'selected' : '') . '>Inactive</option>
            </select>
        </div>';

    $form_footer = 
        view('components/button', ['type' => 'link', 'href' => url_to('CultivarGroups::index'), 'text' => 'Batal', 'color' => 'light']) . ' ' .
        view('components/button', ['type' => 'submit', 'text' => 'Simpan', 'color' => 'primary']);

    echo view('components/card', ['title' => $title, 'slot' => $form_body, 'footer' => $form_footer]);
    ?>
</form>
<?= $this->endSection() ?>