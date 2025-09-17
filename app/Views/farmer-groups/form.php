<?= $this->extend('layout/main') ?>

<?php 
$isEditing = isset($farmer_group);
$title = $isEditing ? 'Edit Kelompok Tani' : 'Tambah Kelompok Tani Baru';
$formAction = $isEditing ? url_to('FarmerGroups::update', $farmer_group['id']) : url_to('FarmerGroups::create');
$currentArea = old('area_id', $farmer_group['area_id'] ?? '');
$currentLeader = old('leader_farmer_id', $farmer_group['leader_farmer_id'] ?? '');
$currentStatus = old('status', $farmer_group['status'] ?? 'active');
?>

<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<form action="<?= $formAction ?>" method="post">
    <?= csrf_field() ?>
    <?php if ($isEditing): ?>
        <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <?php
    // Opsi untuk dropdown Wilayah
    $area_options = '';
    foreach($areas as $area) {
        $selected = ($area['id'] === $currentArea) ? 'selected' : '';
        $area_options .= '<option value="'.esc($area['id']).'" '.$selected.'>'.esc($area['name']).'</option>';
    }

    // Opsi untuk dropdown Ketua
    $leader_options = '';
    foreach($farmers as $farmer) {
        $selected = ($farmer['id'] === $currentLeader) ? 'selected' : '';
        $leader_options .= '<option value="'.esc($farmer['id']).'" '.$selected.'>'.esc($farmer['name']).'</option>';
    }

    $form_body = 
        view('components/form_input', [ 'name' => 'code', 'label' => 'Kode Kelompok Tani', 'required' => true,
            'value' => old('code', $farmer_group['code'] ?? ''), 'error' => $errors['code'] ?? null ]) . 
        view('components/form_input', [ 'name' => 'name', 'label' => 'Nama Kelompok Tani', 'required' => true,
            'value' => old('name', $farmer_group['name'] ?? ''), 'error' => $errors['name'] ?? null ]) . '
        <div class="mb-4">
            <label for="area_id" class="block text-sm font-medium text-gray-700">Wilayah <span class="text-red-500">*</span></label>
            <select id="area_id" name="area_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md '. (isset($errors['area_id']) ? 'border-red-500' : '') .'">
                <option value="">Pilih Wilayah...</option>
                '. $area_options .'
            </select>
            '. (isset($errors['area_id']) ? '<p class="mt-2 text-sm text-red-600">'.esc($errors['area_id']).'</p>' : '') .'
        </div>
        <div class="mb-4">
            <label for="leader_farmer_id" class="block text-sm font-medium text-gray-700">Ketua Kelompok</label>
            <select id="leader_farmer_id" name="leader_farmer_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md">
                <option value="">-- Tidak Ada Ketua --</option>
                '. $leader_options .'
            </select>
        </div>
        <div class="mb-4">
            <label for="address" class="block text-sm font-medium text-gray-700">Alamat</label>
            <textarea name="address" id="address" rows="3" class="shadow-sm focus:ring-theme-primary focus:border-theme-primary mt-1 block w-full sm:text-sm border-gray-300 rounded-md">' . old('address', $farmer_group['address'] ?? '') . '</textarea>
        </div>
        <div class="mb-4">
            <label for="notes" class="block text-sm font-medium text-gray-700">Catatan</label>
            <textarea name="notes" id="notes" rows="3" class="shadow-sm focus:ring-theme-primary focus:border-theme-primary mt-1 block w-full sm:text-sm border-gray-300 rounded-md">' . old('notes', $farmer_group['notes'] ?? '') . '</textarea>
        </div>
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" name="status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md">
                <option value="active" ' . ($currentStatus === 'active' ? 'selected' : '') . '>Active</option>
                <option value="inactive" ' . ($currentStatus === 'inactive' ? 'selected' : '') . '>Inactive</option>
            </select>
        </div>';

    $form_footer = 
        view('components/button', ['type' => 'link', 'href' => url_to('FarmerGroups::index'), 'text' => 'Batal', 'color' => 'light']) . ' ' .
        view('components/button', ['type' => 'submit', 'text' => 'Simpan', 'color' => 'primary']);

    echo view('components/card', ['title' => $title, 'slot' => $form_body, 'footer' => $form_footer]);
    ?>
</form>
<?= $this->endSection() ?>