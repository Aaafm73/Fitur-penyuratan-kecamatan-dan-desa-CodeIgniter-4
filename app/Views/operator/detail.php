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
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <a href="<?= base_url('operator/dashboard') ?>" class="font-bold text-sm">← Kembali ke Dashboard Desa</a>
            <span class="font-mono text-xs bg-blue-800 px-2.5 py-1 rounded"><?= esc($surat['nomor_tiket']) ?></span>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto p-6 space-y-6">
        <!-- Detail Data Pemohon -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200">
            <div class="flex justify-between items-start border-b pb-4 mb-4">
                <div>
                    <h1 class="text-xl font-bold text-blue-900"><?= esc($surat['nama_surat']) ?></h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Alur Pengesahan: <strong class="uppercase text-slate-700"><?= esc(str_replace('_', ' ', $surat['level_pengesahan'])) ?></strong>
                    </p>
                </div>
                <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-3 py-1 rounded-full">
                    <?= esc(str_replace('_', ' ', $surat['status'])) ?>
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div><span class="text-slate-400 block text-xs">NIK Pemohon</span><strong><?= esc($surat['nik_pemohon']) ?></strong></div>
                <div><span class="text-slate-400 block text-xs">Nama Lengkap</span><strong><?= esc($surat['nama_pemohon']) ?></strong></div>
                <div><span class="text-slate-400 block text-xs">Tempat, Tanggal Lahir</span><?= esc($surat['tempat_lahir']) ?>, <?= esc($surat['tanggal_lahir']) ?></div>
                <div><span class="text-slate-400 block text-xs">Jenis Kelamin / Pekerjaan</span><?= $surat['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?> / <?= esc($surat['pekerjaan']) ?></div>
                <div><span class="text-slate-400 block text-xs">No. WhatsApp</span><?= esc($surat['no_wa_pemohon']) ?></div>
                <div><span class="text-slate-400 block text-xs">Alamat KTP</span><?= esc($surat['alamat_ktp']) ?></div>
            </div>
        </div>

        <?php $dataTambahan = json_decode($surat['data_tambahan'] ?? '', true); ?>
        <?php if (!empty($dataTambahan)): ?>
            <div class="mt-4 pt-4 border-t border-slate-200">
                <h3 class="text-xs font-bold uppercase text-blue-900 mb-3">Rincian Data Khusus Surat</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm bg-slate-50 p-3 rounded border border-slate-200">
                    <?php foreach ($dataTambahan as $label => $nilai): ?>
                        <div>
                            <span class="text-slate-400 block text-xs"><?= esc($label) ?></span>
                            <strong><?= esc($nilai) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="mt-4 pt-4 border-t border-slate-200">
            <h3 class="text-xs font-bold uppercase text-blue-900 mb-3">Lampiran Dokumen Warga</h3>
            <div class="flex flex-wrap gap-3 text-xs">
                <?php if (!empty($surat['file_ktp'])): ?>
                    <a href="<?= base_url('berkas/lihat/' . $surat['file_ktp']) ?>" target="_blank" class="bg-slate-800 text-white px-3 py-2 rounded hover:bg-slate-700">📄 Lihat KTP</a>
                <?php endif; ?>
                <?php if (!empty($surat['file_kk'])): ?>
                    <a href="<?= base_url('berkas/lihat/' . $surat['file_kk']) ?>" target="_blank" class="bg-slate-800 text-white px-3 py-2 rounded hover:bg-slate-700">📄 Lihat Kartu Keluarga</a>
                <?php endif; ?>
                <?php if (!empty($surat['file_pendukung'])): ?>
                    <a href="<?= base_url('berkas/lihat/' . $surat['file_pendukung']) ?>" target="_blank" class="bg-slate-800 text-white px-3 py-2 rounded hover:bg-slate-700">📄 Dokumen Pendukung</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Form Keputusan Operator Desa -->
        <form action="<?= base_url('operator/proses/' . $surat['nomor_tiket']) ?>" method="post" class="bg-white p-6 rounded-lg shadow-sm border border-slate-200 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="level_pengesahan" value="<?= esc($surat['level_pengesahan']) ?>">

            <h2 class="font-bold text-base border-b pb-2">Keputusan Verifikasi Desa</h2>

            <div>
                <label class="block text-sm font-medium mb-1">Nomor Surat / Pengantar Desa</label>
                <input type="text" name="nomor_surat_desa" value="<?= esc($surat['nomor_surat_desa'] ?? '') ?>" placeholder="Contoh: 474.2 / 015 / PEM-PWJ / XII / 2026" class="w-full border rounded p-2 text-sm">
                <p class="text-xs text-slate-400 mt-1">Wajib diisi jika berkas disetujui atau diteruskan ke Kecamatan.</p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Catatan Revisi (Isi hanya jika berkas ditolak/dikembalikan)</label>
                <textarea name="catatan_revisi" rows="2" placeholder="Contoh: Alamat pada isian belum sesuai dengan KTP." class="w-full border rounded p-2 text-sm"><?= esc($surat['catatan_revisi'] ?? '') ?></textarea>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" name="aksi" value="setujui" class="bg-emerald-700 text-white px-4 py-2 rounded text-sm font-semibold hover:bg-emerald-600">
                    <?= $surat['level_pengesahan'] === 'kecamatan' ? '✓ Verifikasi & Teruskan ke Kecamatan' : '✓ Setujui & Selesaikan di Desa' ?>
                </button>
                <button type="submit" name="aksi" value="revisi" class="bg-amber-600 text-white px-4 py-2 rounded text-sm font-semibold hover:bg-amber-500">
                    ↺ Kembalikan untuk Revisi
                </button>
            </div>
        </form>
    </main>
</body>

</html>