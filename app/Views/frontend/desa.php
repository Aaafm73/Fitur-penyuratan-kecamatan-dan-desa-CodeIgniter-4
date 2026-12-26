<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <meta name="description" content="<?= esc($description) ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-slate-50 text-slate-800">
    <nav class="bg-blue-900 text-white p-4 shadow">
        <div class="max-w-3xl mx-auto flex justify-between items-center">
            <a href="<?= base_url('/') ?>" class="font-bold">← Beranda Kecamatan</a>
            <span class="text-sm">Desa <?= esc($desa['nama_desa']) ?></span>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto p-6">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200 mb-6">
            <h1 class="text-2xl font-bold text-blue-900">Pelayanan Desa <?= esc($desa['nama_desa']) ?></h1>
            <p class="text-sm text-slate-600 mt-1"><?= esc($desa['alamat_kantor']) ?></p>
        </div>

        <?php
        $isRevisi  = !empty($surat_revisi);
        $slugAwal  = $surat_revisi['slug_surat'] ?? '';
        $jsonExtra = !empty($tambahan_revisi) ? json_encode($tambahan_revisi) : '{}';
        ?>

        <!-- Peringatan mode revisi -->
        <?php if ($isRevisi): ?>
            <div class="bg-amber-50 border border-amber-300 text-amber-900 p-4 rounded-lg mb-4 text-sm">
                <div class="font-bold text-amber-800 uppercase text-xs mb-1">⚠️ Mode Perbaikan Berkas (<?= esc($surat_revisi['nomor_tiket']) ?>)</div>
                <p><strong>Catatan Petugas:</strong> <?= esc($surat_revisi['catatan_revisi'] ?? 'Silakan perbaiki data yang diminta.') ?></p>
            </div>
        <?php endif; ?>

        <!-- Tampilkan error validasi jika ada -->
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="bg-red-50 border border-red-300 text-red-700 p-4 rounded-lg mb-4 text-xs space-y-1">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                    <div>• <?= esc($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('ajukan') ?>" method="post" enctype="multipart/form-data"
            x-data="{ jenisSlug: '<?= esc($slugAwal, 'js') ?>', extra: <?= esc($jsonExtra, 'attr') ?> }"
            class="bg-white p-6 rounded-lg shadow-sm border border-slate-200 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="desa_id" value="<?= esc($desa['id']) ?>">
            <?php if ($isRevisi): ?>
                <input type="hidden" name="tiket_revisi" value="<?= esc($surat_revisi['nomor_tiket']) ?>">
            <?php endif; ?>

            <h2 class="font-bold text-lg border-b pb-2">
                <?= $isRevisi ? 'Formulir Perbaikan Pengajuan Surat' : 'Formulir Pengajuan Surat' ?>
            </h2>

            <!-- Dropdown Jenis Surat -->
            <div>
                <label class="block text-sm font-medium mb-1">Jenis Surat</label>
                <select name="jenis_surat_id" required
                    @change="jenisSlug = $event.target.options[$event.target.selectedIndex].dataset.slug || ''"
                    class="w-full border rounded p-2 text-sm">
                    <option value="" data-slug="">-- Pilih Jenis Surat --</option>
                    <?php foreach ($jenis_surat as $js): ?>
                        <option value="<?= esc($js['id']) ?>"
                            data-slug="<?= esc($js['slug'] ?? '') ?>"
                            <?= ($surat_revisi['jenis_surat_id'] ?? '') == $js['id'] ? 'selected' : '' ?>>
                            <?= esc($js['nama_surat']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- BLOK DINAMIS 1: Surat Keterangan Usaha (SKU) -->
            <template x-if="jenisSlug === 'surat-keterangan-usaha'">
                <div class="bg-blue-50/70 border border-blue-200 p-4 rounded-lg space-y-3">
                    <h3 class="font-semibold text-sm text-blue-900">Detail Keterangan Usaha (SKU)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium mb-1">Nama Usaha / Toko</label>
                            <input type="text" name="tambahan[Nama Usaha]" :value="extra['Nama Usaha'] || ''" required placeholder="Contoh: Warung Sembako Berkah" class="w-full border rounded p-2 text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Bidang / Jenis Usaha</label>
                            <input type="text" name="tambahan[Bidang Usaha]" :value="extra['Bidang Usaha'] || ''" required placeholder="Contoh: Perdagangan / Perkebunan" class="w-full border rounded p-2 text-sm bg-white">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Alamat Lokasi Usaha</label>
                        <input type="text" name="tambahan[Alamat Usaha]" :value="extra['Alamat Usaha'] || ''" required placeholder="RT/RW dan Nama Desa" class="w-full border rounded p-2 text-sm bg-white">
                    </div>
                </div>
            </template>

            <!-- BLOK DINAMIS 2: Surat Keterangan Tidak Mampu (SKTM) -->
            <template x-if="jenisSlug === 'surat-keterangan-tidak-mampu'">
                <div class="bg-blue-50/70 border border-blue-200 p-4 rounded-lg space-y-3">
                    <h3 class="font-semibold text-sm text-blue-900">Detail Keterangan Tidak Mampu (SKTM)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium mb-1">Keperluan Pengajuan</label>
                            <input type="text" name="tambahan[Keperluan]" :value="extra['Keperluan'] || ''" required placeholder="Contoh: Beasiswa Kuliah / KIP / Berobat" class="w-full border rounded p-2 text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Penghasilan Rata-rata per Bulan</label>
                            <input type="text" name="tambahan[Penghasilan Per Bulan]" :value="extra['Penghasilan Per Bulan'] || ''" required placeholder="Contoh: Rp 1.000.000" class="w-full border rounded p-2 text-sm bg-white">
                        </div>
                    </div>
                </div>
            </template>

            <!-- BLOK DINAMIS 3: Rekomendasi Numpang Nikah -->
            <template x-if="jenisSlug === 'surat-numpang-nikah'">
                <div class="bg-blue-50/70 border border-blue-200 p-4 rounded-lg space-y-3">
                    <h3 class="font-semibold text-sm text-blue-900">Data Calon Pasangan & KUA Tujuan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium mb-1">Nama Lengkap Calon Pasangan</label>
                            <input type="text" name="tambahan[Nama Calon Pasangan]" :value="extra['Nama Calon Pasangan'] || ''" required class="w-full border rounded p-2 text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">NIK Calon Pasangan</label>
                            <input type="text" name="tambahan[NIK Calon Pasangan]" :value="extra['NIK Calon Pasangan'] || ''" maxlength="16" required class="w-full border rounded p-2 text-sm bg-white">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">KUA Kecamatan Tujuan</label>
                        <input type="text" name="tambahan[KUA Tujuan]" :value="extra['KUA Tujuan'] || ''" required placeholder="Contoh: KUA Kecamatan Bulik" class="w-full border rounded p-2 text-sm bg-white">
                    </div>
                </div>
            </template>

            <!-- Biodata KTP Pemohon -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">NIK (16 Digit)</label>
                    <input type="text" name="nik_pemohon" maxlength="16" value="<?= esc($surat_revisi['nik_pemohon'] ?? '') ?>" <?= $isRevisi ? 'readonly' : '' ?> required class="w-full border rounded p-2 text-sm <?= $isRevisi ? 'bg-slate-100 text-slate-500' : '' ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap (Sesuai KTP)</label>
                    <input type="text" name="nama_pemohon" value="<?= esc($surat_revisi['nama_pemohon'] ?? '') ?>" required class="w-full border rounded p-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="<?= esc($surat_revisi['tempat_lahir'] ?? '') ?>" required class="w-full border rounded p-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="<?= esc($surat_revisi['tanggal_lahir'] ?? '') ?>" required class="w-full border rounded p-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" required class="w-full border rounded p-2 text-sm">
                        <option value="L" <?= ($surat_revisi['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= ($surat_revisi['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Pekerjaan</label>
                    <input type="text" name="pekerjaan" value="<?= esc($surat_revisi['pekerjaan'] ?? '') ?>" required class="w-full border rounded p-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nomor WhatsApp Aktif</label>
                <input type="text" name="no_wa_pemohon" value="<?= esc($surat_revisi['no_wa_pemohon'] ?? '') ?>" required placeholder="08xxxxxxxxxx" class="w-full border rounded p-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Alamat Lengkap (Sesuai KTP)</label>
                <textarea name="alamat_ktp" rows="2" required class="w-full border rounded p-2 text-sm"><?= esc($surat_revisi['alamat_ktp'] ?? '') ?></textarea>
            </div>

            <div class="border-t pt-4 space-y-3">
                <h3 class="font-semibold text-sm text-slate-800">
                    Unggah Dokumen Persyaratan (JPG, PNG, atau PDF — Maks. 2MB)
                    <?php if ($isRevisi): ?>
                        <span class="block text-xs font-normal text-amber-700 mt-0.5">*Biarkan kosong jika berkas lama sudah benar.</span>
                    <?php endif; ?>
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium mb-1">
                            Foto / Scan KTP <?= $isRevisi ? '' : '<span class="text-red-500">*</span>' ?>
                        </label>
                        <input type="file" name="file_ktp" accept=".jpg,.jpeg,.png,.pdf" <?= $isRevisi ? '' : 'required' ?> class="w-full border rounded p-1.5 text-xs bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">
                            Foto / Scan Kartu Keluarga <?= $isRevisi ? '' : '<span class="text-red-500">*</span>' ?>
                        </label>
                        <input type="file" name="file_kk" accept=".jpg,.jpeg,.png,.pdf" <?= $isRevisi ? '' : 'required' ?> class="w-full border rounded p-1.5 text-xs bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Dokumen Pendukung (Opsional)</label>
                        <input type="file" name="file_pendukung" accept=".jpg,.jpeg,.png,.pdf" class="w-full border rounded p-1.5 text-xs bg-slate-50">
                    </div>
                </div>
            </div>

            <button type="submit" class="bg-blue-800 text-white px-5 py-2.5 rounded text-sm font-semibold hover:bg-blue-700">
                <?= $isRevisi ? '✓ Kirim Perbaikan Berkas' : 'Kirim Pengajuan Surat' ?>
            </button>
        </form>
    </main>
</body>

</html>