<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> | CI4 Sistem Keuangan</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Definisikan palet warna hijau kita
                        'theme-primary': '#16a34a', // green-600
                        'theme-secondary': '#15803d', // green-700
                        'theme-light': '#f0fdf4', // green-50
                        'theme-dark': '#14532d', // green-900
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100">

    <div class="flex h-screen bg-gray-200">
        <?= $this->include('partials/sidebar') ?>

        <div class="flex flex-col flex-1 overflow-hidden">
            <?= $this->include('partials/navbar') ?>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
                <div class="container mx-auto px-6 py-8">
                    <?= $this->renderSection('content') ?>
                </div>
            </main>
        </div>
    </div>
    <?= $this->renderSection('modals') ?>
</body>
</html>