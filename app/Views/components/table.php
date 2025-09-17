<?php
/**
 * Props:
 * @var array $columns      Array asosiatif ['kode_kolom' => 'Nama Tampilan Kolom'].
 * @var array $data         Array dari objek atau array asosiatif yang berisi data baris.
 * @var string $actions     Nama view untuk kolom aksi (opsional).
 * @var array $rawColumns   Array berisi key kolom yang tidak perlu di-escape (opsional).
 */
$columns = $columns ?? [];
$data = $data ?? [];
$actions = $actions ?? null;
$rawColumns = $rawColumns ?? []; // <-- TAMBAHKAN INI

?>
<div class="flex flex-col">
    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
            <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <?php foreach ($columns as $key => $label): ?>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <?= esc($label) ?>
                                </th>
                            <?php endforeach; ?>
                            <?php if ($actions): ?>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Actions</span>
                                </th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (empty($data)): ?>
                            <tr>
                                <td colspan="<?= count($columns) + ($actions ? 1 : 0) ?>" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    Tidak ada data yang tersedia.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data as $item): ?>
                                <tr>
                                    <?php foreach ($columns as $key => $label): ?>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            <?php if (in_array($key, $rawColumns)): ?>
                                                <?= $item[$key] ?? '' // Tampilkan langsung tanpa escape ?>
                                            <?php else: ?>
                                                <?= esc($item[$key] ?? '') // Amankan dengan escape ?>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>

                                    <?php if ($actions): ?>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <?= view($actions, ['item' => $item]) ?>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>