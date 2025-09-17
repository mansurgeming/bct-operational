<?php
/**
 * Props:
 * @var string $type      Tipe alert: 'success', 'danger', 'warning', 'info'.
 * @var string $message   Pesan yang akan ditampilkan.
 * @var bool   $closable  Apakah bisa ditutup. Default: false.
 */
$type = $type ?? 'info';
$message = $message ?? '';
$closable = $closable ?? false;

$baseClasses = "rounded-md p-4 mb-4";
$colorClasses = [
    'success' => 'bg-green-50 text-green-800',
    'danger'  => 'bg-red-50 text-red-800',
    'warning' => 'bg-yellow-50 text-yellow-800',
    'info'    => 'bg-blue-50 text-blue-800',
];

$finalClasses = "{$baseClasses} {$colorClasses[$type]}";
?>
<?php if ($message): ?>
<div class="<?= $finalClasses ?>" role="alert">
    <p class="font-bold"><?= ucfirst($type) ?>!</p>
    <p><?= esc($message) ?></p>
</div>
<?php endif; ?>