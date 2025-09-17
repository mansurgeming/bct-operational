<?php
/**
 * Props:
 * @var string $name         Nama atribut untuk input.
 * @var string $label        Teks label untuk input.
 * @var string $type         Tipe input: 'text', 'date', 'number', 'password', etc. Default: 'text'.
 * @var string $value        Nilai awal dari input (untuk form edit).
 * @var string $placeholder  Placeholder untuk input (opsional).
 * @var string $error        Pesan error validasi (opsional).
 * @var bool   $required     Apakah input wajib diisi. Default: false.
 */
$name = $name ?? '';
$label = $label ?? '';
$type = $type ?? 'text';
$value = $value ?? '';
$placeholder = $placeholder ?? '';
$error = $error ?? null;
$required = $required ?? false;
?>
<div class="mb-4">
    <label for="<?= esc($name) ?>" class="block text-sm font-medium text-gray-700">
        <?= esc($label) ?>
        <?php if ($required): ?><span class="text-red-500">*</span><?php endif; ?>
    </label>
    <div class="mt-1">
        <input 
            type="<?= esc($type) ?>" 
            name="<?= esc($name) ?>" 
            id="<?= esc($name) ?>"
            value="<?= esc($value) ?>"
            placeholder="<?= esc($placeholder) ?>"
            class="shadow-sm focus:ring-theme-primary focus:border-theme-primary block w-full sm:text-sm border-gray-300 rounded-md <?= $error ? 'border-red-500' : '' ?>"
            <?= $required ? 'required' : '' ?>
        >
    </div>
    <?php if ($error): ?>
        <p class="mt-2 text-sm text-red-600"><?= esc($error) ?></p>
    <?php endif; ?>
</div>