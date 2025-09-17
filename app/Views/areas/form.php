<?= $this->extend('layout/main') ?>

<?php 
$isEditing = isset($area);
$title = $isEditing ? 'Edit Wilayah' : 'Tambah Wilayah Baru';
$formAction = $isEditing ? url_to('Areas::update', $area['id']) : url_to('Areas::create');
$currentParent = old('parent_id', $area['parent_id'] ?? '');
$currentType = old('type', $area['type'] ?? 'village');
$currentStatus = old('status', $area['status'] ?? 'active');

$areaTypes = ['village' => 'Desa', 'district' => 'Kecamatan', 'city' => 'Kota/Kabupaten', 'province' => 'Provinsi', 'other' => 'Lainnya'];
?>

<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<form action="<?= $formAction ?>" method="post">
    <?= csrf_field() ?>
    <?php if ($isEditing): ?>
        <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <?php
    $parent_options = '';
    foreach($all_areas as $parent_area) {
        $selected = ($parent_area['id'] === $currentParent) ? 'selected' : '';
        $parent_options .= '<option value="'.esc($parent_area['id']).'" '.$selected.'>'.esc($parent_area['name']).'</option>';
    }

    $type_options = '';
    foreach($areaTypes as $key => $value) {
        $selected = ($key === $currentType) ? 'selected' : '';
        $type_options .= '<option value="'.esc($key).'" '.$selected.'>'.esc($value).'</option>';
    }

    $form_body = 
        view('components/form_input', [ 'name' => 'name', 'label' => 'Nama Wilayah', 'required' => true,
            'value' => old('name', $area['name'] ?? ''), 'error' => $errors['name'] ?? null ]) . '
        <div class="mb-4">
            <label for="type" class="block text-sm font-medium text-gray-700">Tipe Wilayah <span class="text-red-500">*</span></label>
            <select id="type" name="type" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md">
                '. $type_options .'
            </select>
        </div>
        <div class="mb-4">
            <label for="parent_id" class="block text-sm font-medium text-gray-700">Wilayah Induk</label>
            <select id="parent_id" name="parent_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md">
                <option value="">-- Tidak Ada Induk --</option>
                '. $parent_options .'
            </select>
        </div>
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" name="status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md">
                <option value="active" ' . ($currentStatus === 'active' ? 'selected' : '') . '>Active</option>
                <option value="inactive" ' . ($currentStatus === 'inactive' ? 'selected' : '') . '>Inactive</option>
            </select>
        </div>';

    $form_footer = 
        view('components/button', ['type' => 'link', 'href' => url_to('Areas::index'), 'text' => 'Batal', 'color' => 'light']) . ' ' .
        view('components/button', ['type' => 'submit', 'text' => 'Simpan', 'color' => 'primary']);

    echo view('components/card', ['title' => $title, 'slot' => $form_body, 'footer' => $form_footer]);
    ?>
</form>
<?= $this->endSection() ?>