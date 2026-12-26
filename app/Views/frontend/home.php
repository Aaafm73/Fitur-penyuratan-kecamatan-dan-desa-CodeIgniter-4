<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
    <nav class="bg-blue-900 text-white p-4 shadow">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="<?= base_url('/') ?>" class="font-bold text-lg">Kecamatan Sematu Jaya</a>
            <div class="space-x-4 text-sm">
                <a href="<?= base_url('/lacak') ?>" class="hover:underline">Lacak Resi</a>
                <a href="<?= base_url('/login') ?>" class="bg-blue-700 px-3 py-1.5 rounded hover:bg-blue-600">Login Staf</a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto p-6">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200 mb-6">
            <h1 class="text-2xl font-bold text-blue-900 mb-2">Portal Pelayanan Administrasi Terpadu</h1>
            <p class="text-slate-600 text-sm">Pilih desa asal Anda di bawah ini untuk mengajukan surat keterangan maupun rekomendasi kecamatan.</p>
        </div>

        <h2 class="font-semibold text-lg mb-3">Pilih Wilayah Desa</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            <?php foreach ($desa as $d): ?>
                <a href="<?= base_url('desa/' . $d['slug']) ?>" class="bg-white p-4 rounded-lg border border-slate-200 hover:border-blue-600 shadow-sm transition">
                    <div class="text-xs text-slate-400"><?= esc($d['kode_desa']) ?></div>
                    <div class="font-bold text-slate-800 mt-1">Desa <?= esc($d['nama_desa']) ?></div>
                    <div class="text-xs text-blue-600 mt-3">Ajukan Surat →</div>
                </a>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>