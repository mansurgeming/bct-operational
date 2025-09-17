<?= $this->extend('layout/main') ?>

<?php
$isEditing = isset($warehouse);
$title = $isEditing ? 'Edit Gudang' : 'Tambah Gudang Baru';
$formAction = $isEditing ? url_to('Warehouses::update', $warehouse['id']) : url_to('Warehouses::create');
$currentStatus = old('status', $warehouse['status'] ?? 'active');
?>

<?= $this->section('title') ?>
<?= $title ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<form action="<?= $formAction ?>" method="post">
    <?= csrf_field() ?>
    <?php if ($isEditing): ?>
        <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <?php
    $form_body = 
        view('components/form_input', [
            'name' => 'code', 'label' => 'Kode Gudang', 'required' => true,
            'value' => old('code', $warehouse['code'] ?? ''),
            'error' => $errors['code'] ?? null
        ]) . 
        view('components/form_input', [
            'name' => 'name', 'label' => 'Nama Gudang', 'required' => true,
            'value' => old('name', $warehouse['name'] ?? ''),
            'error' => $errors['name'] ?? null
        ]) . 
        view('components/form_input', [
            'name' => 'location', 'label' => 'Lokasi',
            'value' => old('location', $warehouse['location'] ?? ''),
            'error' => $errors['location'] ?? null
        ]) . '
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" name="status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md">
                <option value="active" ' . ($currentStatus === 'active' ? 'selected' : '') . '>Active</option>
                <option value="inactive" ' . ($currentStatus === 'inactive' ? 'selected' : '') . '>Inactive</option>
            </select>
        </div>';

    $form_footer = 
        view('components/button', ['type' => 'link', 'href' => url_to('Warehouses::index'), 'text' => 'Batal', 'color' => 'light']) . ' ' .
        view('components/button', ['type' => 'submit', 'text' => 'Simpan', 'color' => 'primary']);

    echo view('components/card', ['title' => $title, 'slot' => $form_body, 'footer' => $form_footer]);
    ?>
</form>
<?= $this->endSection() ?>