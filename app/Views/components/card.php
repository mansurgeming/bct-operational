<?php
/**
 * Props:
 * @var string $title       Judul yang ditampilkan di header card.
 * @var string $slot        Konten utama yang akan dirender di dalam card body.
 * @var string $footer      Konten untuk bagian footer card (opsional).
 */
$title = $title ?? '';
$slot = $slot ?? '';
$footer = $footer ?? '';
?>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <?php if ($title): ?>
    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <h3 class="font-bold text-gray-800 text-lg"><?= esc($title) ?></h3>
    </div>
    <?php endif; ?>

    <div class="p-6">
        <?= $slot ?>
    </div>

    <?php if ($footer): ?>
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
        <?= $footer ?>
    </div>
    <?php endif; ?>
</div>