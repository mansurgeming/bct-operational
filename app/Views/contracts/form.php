<?= $this->extend('layout/main') ?>

<?php 
$isEditing = isset($contract);
$title = $isEditing ? 'Edit Kontrak' : 'Buat Kontrak Baru';
$formAction = $isEditing ? url_to('Contracts::update', $contract['id']) : url_to('Contracts::create');
?>

<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<form action="<?= $formAction ?>" method="post">
    <?= csrf_field() ?>
    <?php if ($isEditing): ?>
        <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <?php
            $currentFarmer = old('farmer_id', $contract['farmer_id'] ?? '');
            $currentVariety = old('variety_id', $contract['variety_id'] ?? '');
            $currentSeason = old('season_id', $contract['season_id'] ?? '');
            $currentArea = old('area_id', $contract['area_id'] ?? '');
            $currentGroup = old('farmer_group_id', $contract['farmer_group_id'] ?? '');
            
            $main_form_body = 
                view('components/form_input', ['name' => 'contract_code', 'label' => 'Nomor Kontrak', 'required' => true, 'value' => old('contract_code', $contract['contract_code'] ?? ''), 'error' => $errors['contract_code'] ?? null]) .
                '<div class="mb-4">
                    <label for="farmer_id" class="block text-sm font-medium text-gray-700">Petani Penanggung Jawab <span class="text-red-500">*</span></label>
                    <select id="farmer_id" name="farmer_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 rounded-md">
                        <option value="">Pilih Petani...</option>';
                        foreach($farmers as $item) { $selected = ($item['id'] === $currentFarmer) ? 'selected' : ''; $main_form_body .= '<option value="'.esc($item['id']).'" '.$selected.'>'.esc($item['name']).'</option>'; }
            $main_form_body .= '</select></div>' .
                '<div class="mb-4">
                    <label for="farmer_group_id" class="block text-sm font-medium text-gray-700">Kelompok Tani (Opsional)</label>
                    <select id="farmer_group_id" name="farmer_group_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 rounded-md">
                        <option value="">Tidak Ditautkan ke Kelompok</option>';
                        foreach($farmer_groups as $item) { $selected = ($item['id'] === $currentGroup) ? 'selected' : ''; $main_form_body .= '<option value="'.esc($item['id']).'" '.$selected.'>'.esc($item['name']).'</option>'; }
            $main_form_body .= '</select></div>' .
                '<div class="mb-4">
                    <label for="variety_id" class="block text-sm font-medium text-gray-700">Varietas <span class="text-red-500">*</span></label>
                    <select id="variety_id" name="variety_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 rounded-md">
                        <option value="">Pilih Varietas...</option>';
                        foreach($varieties as $item) { $selected = ($item['id'] === $currentVariety) ? 'selected' : ''; $main_form_body .= '<option value="'.esc($item['id']).'" '.$selected.'>'.esc($item['name']).'</option>'; }
            $main_form_body .= '</select></div>' .
                '<div class="mb-4">
                    <label for="season_id" class="block text-sm font-medium text-gray-700">Musim Tanam <span class="text-red-500">*</span></label>
                    <select id="season_id" name="season_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 rounded-md">
                        <option value="">Pilih Musim Tanam...</option>';
                        foreach($seasons as $item) { $selected = ($item['id'] === $currentSeason) ? 'selected' : ''; $main_form_body .= '<option value="'.esc($item['id']).'" '.$selected.'>'.esc($item['name']).'</option>'; }
            $main_form_body .= '</select></div>' .
                '<div class="mb-4">
                    <label for="area_id" class="block text-sm font-medium text-gray-700">Wilayah Lahan <span class="text-red-500">*</span></label>
                    <select id="area_id" name="area_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 rounded-md">
                        <option value="">Pilih Wilayah Lahan...</option>';
                        foreach($areas as $item) { $selected = ($item['id'] === $currentArea) ? 'selected' : ''; $main_form_body .= '<option value="'.esc($item['id']).'" '.$selected.'>'.esc($item['name']).'</option>'; }
            $main_form_body .= '</select></div>' .
                view('components/form_input', ['type' => 'date', 'name' => 'start_date', 'label' => 'Tanggal Mulai Kontrak', 'required' => true, 'value' => old('start_date', $contract['start_date'] ?? ''), 'error' => $errors['start_date'] ?? null]);
            
            echo view('components/card', ['title' => 'Detail Utama Kontrak', 'slot' => $main_form_body]);
            ?>
        </div>

        <div>
            <?php
            $currentFeeType = old('group_leader_fee_type', $contract['group_leader_fee_type'] ?? 'none');

            $finance_form_body = 
                view('components/form_input', ['type' => 'number', 'name' => 'land_area', 'label' => 'Luas Lahan (Ha)', 'required' => true, 'step' => '0.01', 'value' => old('land_area', $contract['land_area'] ?? ''), 'error' => $errors['land_area'] ?? null]) .
                view('components/form_input', ['type' => 'number', 'name' => 'contract_value', 'label' => 'Plafon Pinjaman (Rp)', 'required' => true, 'value' => old('contract_value', $contract['contract_value'] ?? ''), 'error' => $errors['contract_value'] ?? null]) .
                view('components/form_input', ['type' => 'number', 'name' => 'agreed_price_per_kg', 'label' => 'Harga Beli per Kg (Rp)', 'required' => true, 'value' => old('agreed_price_per_kg', $contract['agreed_price_per_kg'] ?? ''), 'error' => $errors['agreed_price_per_kg'] ?? null]) .
                '<div class="mb-4">
                    <label for="group_leader_fee_type" class="block text-sm font-medium text-gray-700">Skema Fee Ketua Kelompok</label>
                    <select id="group_leader_fee_type" name="group_leader_fee_type" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 rounded-md">
                        <option value="none" '.($currentFeeType === 'none' ? 'selected' : '').'>Tidak Ada Fee</option>
                        <option value="fixed" '.($currentFeeType === 'fixed' ? 'selected' : '').'>Nominal Tetap (Rp)</option>
                        <option value="percent" '.($currentFeeType === 'percent' ? 'selected' : '').'>Persentase (%)</option>
                    </select>
                </div>
                <div id="fee_value_wrapper" class="mb-4">'.
                view('components/form_input', ['type' => 'number', 'name' => 'group_leader_fee_value', 'label' => 'Nilai Fee', 'value' => old('group_leader_fee_value', $contract['group_leader_fee_value'] ?? '0'), 'error' => $errors['group_leader_fee_value'] ?? null]) .
                '</div>
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Catatan</label>
                    <textarea name="notes" id="notes" rows="4" class="shadow-sm mt-1 block w-full sm:text-sm border-gray-300 rounded-md">' . old('notes', $contract['notes'] ?? '') . '</textarea>
                </div>';
            
            $form_footer = view('components/button', ['type' => 'submit', 'text' => 'Simpan Kontrak', 'color' => 'primary', 'addClass' => 'w-full']);

            echo view('components/card', ['title' => 'Finansial & Lainnya', 'slot' => $finance_form_body, 'footer' => $form_footer]);
            ?>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const feeTypeSelect = document.getElementById('group_leader_fee_type');
        const feeValueWrapper = document.getElementById('fee_value_wrapper');

        function toggleFeeValue() {
            if (feeTypeSelect.value === 'none') {
                feeValueWrapper.style.display = 'none';
            } else {
                feeValueWrapper.style.display = 'block';
            }
        }

        toggleFeeValue(); // Panggil saat halaman dimuat
        feeTypeSelect.addEventListener('change', toggleFeeValue); // Panggil saat pilihan berubah
    });
</script>
<?= $this->endSection() ?>