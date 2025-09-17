<?= $this->extend('layout/main') ?>

<?php 
$isEditing = isset($product);
$title = $isEditing ? 'Edit Produk' : 'Tambah Produk Baru';
$formAction = $isEditing ? url_to('Products::update', $product['id']) : url_to('Products::create');
$currentVariety = old('variety_id', $product['variety_id'] ?? '');
$currentStatus = old('status', $product['status'] ?? 'active');
?>

<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<form action="<?= $formAction ?>" method="post">
    <?= csrf_field() ?>
    <?php if ($isEditing): ?>
        <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <?php
    $variety_options = '';
    foreach($varieties as $variety) {
        $selected = ($variety['id'] === $currentVariety) ? 'selected' : '';
        $variety_options .= '<option value="'.esc($variety['id']).'" '.$selected.'>'.esc($variety['name']).'</option>';
    }

    $form_body = '
        <div class="mb-4">
            <label for="variety_id" class="block text-sm font-medium text-gray-700">Varietas <span class="text-red-500">*</span></label>
            <select id="variety_id" name="variety_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md '. (isset($errors['variety_id']) ? 'border-red-500' : '') .'">
                <option value="">Pilih Varietas...</option>
                '. $variety_options .'
            </select>
            '. (isset($errors['variety_id']) ? '<p class="mt-2 text-sm text-red-600">'.esc($errors['variety_id']).'</p>' : '') .'
        </div>' .
        view('components/form_input', [ 'name' => 'sku', 'label' => 'SKU (Kode Produk)', 'required' => true,
            'value' => old('sku', $product['sku'] ?? ''), 'error' => $errors['sku'] ?? null ]) . 
        view('components/form_input', [ 'name' => 'name', 'label' => 'Nama Produk', 'required' => true,
            'value' => old('name', $product['name'] ?? ''), 'error' => $errors['name'] ?? null ]) . 
        view('components/form_input', [ 'name' => 'unit', 'label' => 'Unit (Contoh: kg, pcs)', 'required' => true,
            'value' => old('unit', $product['unit'] ?? 'kg'), 'error' => $errors['unit'] ?? null ]) . '
        <div class="mb-4">
            <label for="notes" class="block text-sm font-medium text-gray-700">Catatan</label>
            <textarea name="notes" id="notes" rows="3" class="shadow-sm focus:ring-theme-primary focus:border-theme-primary mt-1 block w-full sm:text-sm border-gray-300 rounded-md">' . old('notes', $product['notes'] ?? '') . '</textarea>
        </div>
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" name="status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md">
                <option value="active" ' . ($currentStatus === 'active' ? 'selected' : '') . '>Active</option>
                <option value="inactive" ' . ($currentStatus === 'inactive' ? 'selected' : '') . '>Inactive</option>
            </select>
        </div>';

    $form_footer = 
        view('components/button', ['type' => 'link', 'href' => url_to('Products::index'), 'text' => 'Batal', 'color' => 'light']) . ' ' .
        view('components/button', ['type' => 'submit', 'text' => 'Simpan', 'color' => 'primary']);

    echo view('components/card', ['title' => $title, 'slot' => $form_body, 'footer' => $form_footer]);
    ?>
</form>
<?= $this->endSection() ?>