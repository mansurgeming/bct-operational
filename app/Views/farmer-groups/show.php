<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Detail Kelompok Tani: <?= esc($group['name']) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="space-y-8">
    
    <?php
    $session = session();
    if ($session->getFlashdata('success')) {
        echo view('components/alert', ['type' => 'success', 'message' => $session->getFlashdata('success')]);
    }
    
    // Card untuk Info Detail
    $info_body = '
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
        <div>
            <div class="font-semibold text-gray-500">Kode Kelompok</div>
            <div class="text-gray-900">'. esc($group['code']) .'</div>
        </div>
        <div>
            <div class="font-semibold text-gray-500">Nama Kelompok</div>
            <div class="text-gray-900 font-bold">'. esc($group['name']) .'</div>
        </div>
        <div>
            <div class="font-semibold text-gray-500">Ketua</div>
            <div class="text-gray-900">'. esc($group['leader_name'] ?? '-') .'</div>
        </div>
        <div>
            <div class="font-semibold text-gray-500">Wilayah</div>
            <div class="text-gray-900">'. esc($group['area_name']) .'</div>
        </div>
        <div class="md:col-span-2">
            <div class="font-semibold text-gray-500">Alamat</div>
            <div class="text-gray-900 whitespace-pre-wrap">'. esc($group['address']) .'</div>
        </div>
        <div class="md:col-span-2">
            <div class="font-semibold text-gray-500">Catatan</div>
            <div class="text-gray-900 whitespace-pre-wrap">'. esc($group['notes']) .'</div>
        </div>
        <div>
            <div class="font-semibold text-gray-500">Status</div>
            <div>'. view('components/badge', ['text' => ucfirst($group['status']), 'color' => $group['status'] === 'active' ? 'green' : 'gray']) .'</div>
        </div>
    </div>
    ';

    $info_footer = view('components/button', ['type' => 'link', 'href' => url_to('FarmerGroups::index'), 'text' => 'Kembali ke Daftar', 'color' => 'light']);

    echo view('components/card', [
        'title' => 'Informasi Kelompok Tani',
        'slot' => $info_body,
        'footer' => $info_footer,
    ]);
    ?>


    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="font-bold text-gray-800 text-lg">Manajemen Anggota</h3>
        </div>
        
        <div class="p-6 border-b border-gray-200">
            <h4 class="font-semibold text-md text-gray-700 mb-2">Tambah Anggota Baru</h4>
            <form action="<?= url_to('FarmerGroups::addMember', $group['id']) ?>" method="post" class="flex items-center space-x-2">
                <?= csrf_field() ?>
                <div class="flex-grow">
                    <select name="farmer_id" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-theme-primary focus:border-theme-primary sm:text-sm rounded-md">
                        <option value="">Pilih petani untuk ditambahkan...</option>
                        <?php foreach($non_members as $farmer): ?>
                            <option value="<?= esc($farmer['id']) ?>"><?= esc($farmer['name']) ?> (<?= esc($farmer['code']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['farmer_id'])): ?>
                        <p class="mt-1 text-sm text-red-600"><?= esc($errors['farmer_id']) ?></p>
                    <?php endif; ?>
                </div>
                <?= view('components/button', ['type' => 'submit', 'text' => 'Tambahkan']) ?>
            </form>
        </div>
        
        <div class="p-6">
            <h4 class="font-semibold text-md text-gray-700 mb-3">Daftar Anggota Saat Ini (<?= count($members) ?>)</h4>
            <?php if(empty($members)): ?>
                <p class="text-gray-500">Belum ada anggota di kelompok ini.</p>
            <?php else: ?>
            <ul class="divide-y divide-gray-200">
                <?php foreach($members as $member): ?>
                <li class="py-3 flex justify-between items-center">
                    <div>
                        <p class="font-medium text-gray-800"><?= esc($member['farmer_name']) ?></p>
                        <p class="text-sm text-gray-500">Kode: <?= esc($member['farmer_code']) ?> | Bergabung: <?= esc($member['joined_at']) ?></p>
                    </div>
                    
                    <form action="<?= url_to('FarmerGroups::removeMember', $group['id'], $member['farmer_id']) ?>" method="post" onsubmit="return confirm('Anda yakin ingin menghapus anggota ini dari kelompok?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="DELETE">
                        <?= view('components/button', ['type' => 'submit', 'text' => 'Hapus', 'color' => 'danger', 'size' => 'sm']) ?>
                    </form>

                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>