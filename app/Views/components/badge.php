<?php
/**
 * Props:
 * @var string $text      Teks yang ditampilkan di dalam badge.
 * @var string $color     Warna tema: 'green', 'red', 'yellow', 'blue', 'gray'. Default: 'gray'.
 * @var string $addClass  Kelas CSS tambahan (opsional).
 */
$text = $text ?? '';
$color = $color ?? 'gray';
$addClass = $addClass ?? '';

$colorClasses = [
    'green'     => 'bg-green-100 text-green-800',
    'red'       => 'bg-red-100 text-red-800',
    'yellow'    => 'bg-yellow-100 text-yellow-800',
    'blue'      => 'bg-blue-100 text-blue-800',
    'gray'      => 'bg-gray-100 text-gray-800',
];

$finalClasses = trim("inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {$colorClasses[$color]} {$addClass}");

?>

<span class="<?= $finalClasses ?>">
    <?= esc($text) ?>
</span>