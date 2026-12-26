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
        <div class="max-w-3xl mx-auto flex justify-between items-center">
            <a href="<?= base_url('/') ?>" class="font-bold">← Beranda Kecamatan</a>
            <span class="text-sm">Pelacakan Berkas</span>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto p-6">
        <?php if (session()->getFlashdata('sukses')): ?>
            <div class="bg-emerald-50 border border-emerald-400 text-emerald-800 p-4 rounded mb-4 text-sm font-medium">
                <?= esc(session()->getFlashdata('sukses')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('lacak') ?>" method="get" class="bg-white p-6 rounded-lg shadow-sm border border-slate-200 mb-6">
            <h1 class="font-bold text-lg mb-4">Lacak Status Permohonan Surat</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <input type="text" name="tiket" value="<?= esc($tiket ?? '') ?>" placeholder="Nomor Tiket (Contoh: SJ-2612-XXXX)" required class="border rounded p-2 text-sm">
                <input type="text" name="nik" value="<?= esc($nik ?? '') ?>" placeholder="NIK Pemohon (16 Digit)" required class="border rounded p-2 text-sm">
            </div>
            <button type="submit" class="bg-blue-800 text-white px-4 py-2 rounded text-sm font-semibold hover:bg-blue-700">Cek Status</button>
        </form>

        <?php if ($tiket && $nik): ?>
            <?php if (!$hasil): ?>
                <div class="bg-red-50 border border-red-300 text-red-700 p-4 rounded text-sm">
                    Data permohonan tidak ditemukan. Pastikan kombinasi Nomor Tiket dan NIK sudah sesuai.
                </div>
            <?php else: ?>
                <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200">
                    <div class="flex justify-between items-start border-b pb-4 mb-4">
                        <div>
                            <div class="text-xs text-slate-500">Nomor Tiket: <span class="font-mono font-bold text-blue-700"><?= esc($hasil['nomor_tiket']) ?></span></div>
                            <h2 class="font-bold text-lg mt-1"><?= esc($hasil['nama_surat']) ?></h2>
                            <p class="text-sm text-slate-600">Pemohon: <?= esc($hasil['nama_pemohon']) ?> — Desa <?= esc($hasil['nama_desa']) ?></p>
                        </div>
                        <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-3 py-1 rounded-full uppercase">
                            <?= esc(str_replace('_', ' ', $hasil['status'])) ?>
                        </span>
                    </div>

                    <h3 class="font-semibold text-sm mb-3">Riwayat Proses Berkas:</h3>
                    <ul class="space-y-3 text-sm border-l-2 border-blue-600 pl-4">
                        <?php foreach ($logs as $log): ?>
                            <li>
                                <div class="text-xs text-slate-400"><?= esc($log['created_at']) ?></div>
                                <div class="font-medium text-slate-800"><?= esc($log['keterangan']) ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <?php if (in_array($hasil['status'], ['selesai_desa', 'selesai_kecamatan'])): ?>
                        <div class="mt-4 p-3 bg-emerald-50 border border-emerald-200 rounded flex justify-between items-center">
                            <span class="text-xs text-emerald-800 font-medium">Surat Anda telah selesai disahkan dan siap dicetak.</span>
                            <a href="<?= base_url('cetak/' . $hasil['nomor_tiket']) ?>" target="_blank" class="bg-emerald-700 text-white px-4 py-2 rounded text-xs font-semibold hover:bg-emerald-600">
                                Cetak / Unduh PDF
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if (in_array($hasil['status'], ['revisi_desa', 'revisi_kecamatan'])): ?>
                        <div class="mb-4 p-4 bg-amber-50 border border-amber-300 rounded-lg">
                            <div class="text-xs font-bold uppercase text-amber-800 mb-1">⚠️ Berkas Memerlukan Perbaikan (Revisi)</div>
                            <p class="text-sm text-amber-900 mb-3">
                                <strong>Catatan Petugas:</strong> <?= esc($hasil['catatan_revisi'] ?? 'Silakan periksa kembali kelengkapan data Anda.') ?>
                            </p>
                            <a href="<?= base_url('revisi/' . $hasil['nomor_tiket'] . '?nik=' . $hasil['nik_pemohon']) ?>" class="inline-block bg-amber-600 text-white px-4 py-2 rounded text-xs font-semibold hover:bg-amber-500">
                                ✎ Perbaiki Data & Berkas Sekarang
                            </a>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endif; ?>
        <?php endif; ?>

    </main>
</body>

</html>