<?php
/**
 * Props:
 * @var string $type      Tipe: 'link', 'button', 'submit'. Default: 'button'.
 * @var string $href      URL tujuan jika tipenya 'link'. Default: '#'.
 * @var string $text      Teks yang ditampilkan di tombol.
 * @var string $color     Warna tema: 'primary', 'danger', 'secondary', 'light'. Default: 'primary'.
 * @var string $size      Ukuran: 'sm', 'md', 'lg'. Default: 'md'.
 * @var string $icon      Kode SVG untuk ikon (opsional).
 * @var string $addClass  Kelas CSS tambahan (opsional).
 */
$type = $type ?? 'button';
$href = $href ?? '#';
$text = $text ?? 'Button';
$color = $color ?? 'primary';
$size = $size ?? 'md';
$icon = $icon ?? '';
$addClass = $addClass ?? '';

$baseClasses = "inline-flex items-center justify-center font-bold rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150";

$colorClasses = [
    'primary'   => 'bg-theme-primary text-white hover:bg-theme-secondary focus:ring-theme-primary',
    'danger'    => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500',
    'secondary' => 'bg-gray-600 text-white hover:bg-gray-700 focus:ring-gray-500',
    'light'     => 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 focus:ring-indigo-500',
];

$sizeClasses = [
    'sm' => 'px-3 py-1.5 text-xs',
    'md' => 'px-4 py-2 text-sm',
    'lg' => 'px-6 py-3 text-base',
];

$finalClasses = trim("{$baseClasses} {$colorClasses[$color]} {$sizeClasses[$size]} {$addClass}");

?>

<?php if ($type === 'link'): ?>
    <a href="<?= $href ?>" class="<?= $finalClasses ?>">
        <?php if ($icon): ?><span class="mr-2 -ml-1"><?= $icon ?></span><?php endif; ?>
        <?= esc($text) ?>
    </a>
<?php else: ?>
    <button type="<?= $type ?>" class="<?= $finalClasses ?>">
        <?php if ($icon): ?><span class="mr-2 -ml-1"><?= $icon ?></span><?php endif; ?>
        <?= esc($text) ?>
    </button>
<?php endif; ?>