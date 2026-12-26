<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800">
    <!-- Navbar Operator -->
    <nav class="bg-blue-900 text-white p-4 shadow">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div>
                <span class="font-bold text-lg">Dashboard Pemerintah Desa <?= esc($desa['nama_desa'] ?? '-') ?></span>
                <span class="text-xs bg-blue-700 px-2 py-0.5 rounded ml-2">Kode: <?= esc($desa['kode_desa'] ?? '-') ?></span>
            </div>
            <div class="flex items-center space-x-4 text-sm">
                <span>Halo, <strong><?= esc(session()->get('nama_lengkap')) ?></strong></span>
                <a href="<?= base_url('logout') ?>" class="bg-red-600 px-3 py-1.5 rounded hover:bg-red-500 text-xs font-semibold">Keluar</a>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="max-w-6xl mx-auto p-6">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-lg text-slate-800">Daftar Permohonan Surat Warga</h2>
                <span class="text-xs text-slate-500">Data terisolasi khusus wilayah Desa <?= esc($desa['nama_desa'] ?? '-') ?></span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-100 border-b border-slate-200 text-slate-600">
                            <th class="p-3">No. Tiket</th>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Pemohon (NIK)</th>
                            <th class="p-3">Jenis Surat</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pengajuan)): ?>
                            <tr>
                                <td colspan="6" class="p-6 text-center text-slate-400">
                                    Belum ada permohonan surat masuk untuk Desa <?= esc($desa['nama_desa'] ?? '-') ?>.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pengajuan as $p): ?>
                                <tr class="border-b hover:bg-slate-50">
                                    <td class="p-3 font-mono font-semibold text-blue-700"><?= esc($p['nomor_tiket']) ?></td>
                                    <td class="p-3 text-xs text-slate-500"><?= esc($p['created_at']) ?></td>
                                    <td class="p-3">
                                        <div class="font-medium"><?= esc($p['nama_pemohon']) ?></div>
                                        <div class="text-xs text-slate-400"><?= esc($p['nik_pemohon']) ?></div>
                                    </td>
                                    <td class="p-3"><?= esc($p['nama_surat']) ?></td>
                                    <td class="p-3">
                                        <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-1 rounded">
                                            <?= esc(str_replace('_', ' ', $p['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="p-3">
                                        <a href="<?= base_url('operator/detail/' . $p['nomor_tiket']) ?>" class="bg-blue-800 text-white px-3 py-1.5 rounded text-xs hover:bg-blue-700 inline-block">Proses</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if (in_array($p['status'], ['selesai_desa', 'selesai_kecamatan'])): ?>
                            <a href="<?= base_url('cetak/' . $p['nomor_tiket']) ?>" target="_blank" class="bg-slate-800 text-white px-3 py-1.5 rounded text-xs hover:bg-slate-700 inline-block ml-1">
                                Cetak
                            </a>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>

</html>