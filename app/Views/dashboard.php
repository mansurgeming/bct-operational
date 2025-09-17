<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
    Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <h3 class="text-gray-700 text-3xl font-medium">Selamat Datang, Admin!</h3>

    <div class="mt-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-md border p-6">
                <h5 class="text-xl font-semibold text-gray-600">Total Petani</h5>
                <p class="text-4xl font-bold text-gray-800 mt-2">150</p>
            </div>
            <div class="bg-white rounded-md border p-6">
                <h5 class="text-xl font-semibold text-gray-600">Kontrak Aktif</h5>
                <p class="text-4xl font-bold text-gray-800 mt-2">42</p>
            </div>
            <div class="bg-white rounded-md border p-6">
                <h5 class="text-xl font-semibold text-gray-600">Pinjaman Beredar</h5>
                <p class="text-4xl font-bold text-gray-800 mt-2">Rp 1.2 M</p>
            </div>
            <div class="bg-white rounded-md border p-6">
                <h5 class="text-xl font-semibold text-gray-600">Target Panen</h5>
                <p class="text-4xl font-bold text-gray-800 mt-2">3 Ton</p>
            </div>
        </div>
    </div>

    <div class="mt-8 flex justify-end">
        <a href="#" class="bg-theme-primary hover:bg-theme-secondary text-white font-bold py-2 px-4 rounded transition duration-300">
            + Tambah Kontrak Baru
        </a>
    </div>
<?= $this->endSection() ?>