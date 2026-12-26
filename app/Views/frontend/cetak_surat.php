<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        /* Pengaturan Kertas Standar Surat Dinas (A4) */
        @page {
            size: A4 portrait;
            margin: 2cm 2.5cm;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
            background: #f1f5f9;
            margin: 0;
            padding: 20px;
        }

        .kertas {
            background: #fff;
            max-width: 21cm;
            min-height: 29.7cm;
            margin: 0 auto;
            padding: 2cm 2.5cm;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        /* Kop Surat */
        .kop {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop h2,
        .kop h3,
        .kop p {
            margin: 0;
        }

        .kop h3 {
            font-size: 14pt;
            text-transform: uppercase;
        }

        .kop h2 {
            font-size: 16pt;
            text-transform: uppercase;
        }

        .kop p {
            font-size: 10pt;
            font-style: italic;
        }

        /* Judul Surat */
        .judul-surat {
            text-align: center;
            margin-bottom: 20px;
        }

        .judul-surat h4 {
            margin: 0;
            font-size: 13pt;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .judul-surat p {
            margin: 2px 0 0 0;
            font-size: 11pt;
        }

        /* Tabel Biodata */
        table.biodata {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0 16px 25px;
        }

        table.biodata td {
            padding: 3px 5px;
            vertical-align: top;
        }

        table.biodata td:first-child {
            width: 190px;
        }

        table.biodata td:nth-child(2) {
            width: 15px;
        }

        /* Blok Tanda Tangan */
        .ttd-wrapper {
            margin-top: 40px;
            width: 100%;
        }

        .ttd-box {
            float: right;
            width: 260px;
            text-align: center;
        }

        .ttd-space {
            height: 75px;
        }

        /* Tombol Kontrol (Otomatis hilang saat diprint) */
        .no-print {
            max-width: 21cm;
            margin: 0 auto 15px auto;
            display: flex;
            justify-content: space-between;
            font-family: sans-serif;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-print {
            background: #1e3a8a;
            color: #fff;
        }

        .btn-back {
            background: #e2e8f0;
            color: #1e293b;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .kertas {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <!-- Bar Tombol Cetak -->
    <div class="no-print">
        <button onclick="window.history.back()" class="btn btn-back">← Kembali</button>
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak / Simpan sebagai PDF</button>
    </div>

    <div class="kertas">
        <!-- 1. KOP SURAT DINAMIS (Desa vs Kecamatan) -->
        <div class="kop">
            <h3>PEMERINTAH KABUPATEN LAMANDAU</h3>
            <?php if ($surat['status'] === 'selesai_kecamatan'): ?>
                <h2>KECAMATAN SEMATU JAYA</h2>
                <p>Jl. Ahmad Yani, Desa Purwareja, Kec. Sematu Jaya, Kab. Lamandau, Kalimantan Tengah</p>
            <?php else: ?>
                <h3>KECAMATAN SEMATU JAYA</h3>
                <h2>PEMERINTAH DESA <?= esc(strtoupper($surat['nama_desa'])) ?></h2>
                <p><?= esc($surat['alamat_kantor']) ?></p>
            <?php endif; ?>
        </div>

        <!-- 2. JUDUL & NOMOR SURAT -->
        <div class="judul-surat">
            <h4><?= esc($surat['nama_surat']) ?></h4>
            <p>Nomor: <strong><?= esc($surat['status'] === 'selesai_kecamatan' ? $surat['nomor_surat_kecamatan'] : $surat['nomor_surat_desa']) ?></strong></p>
        </div>

        <!-- 3. PARAGRAF PEMBUKA -->
        <p style="text-indent: 40px; text-align: justify;">
            Yang bertanda tangan di bawah ini,
            <?= $surat['status'] === 'selesai_kecamatan' ? 'Camat Sematu Jaya Kabupaten Lamandau' : 'Kepala Desa ' . esc($surat['nama_desa']) . ' Kecamatan Sematu Jaya Kabupaten Lamandau' ?>,
            menerangkan dengan sesungguhnya bahwa:
        </p>

        <!-- 4. BIODATA PEMOHON -->
        <table class="biodata">
            <tr>
                <td>Nama Lengkap</td>
                <td>:</td>
                <td><strong><?= esc(strtoupper($surat['nama_pemohon'])) ?></strong></td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>:</td>
                <td><?= esc($surat['nik_pemohon']) ?></td>
            </tr>
            <tr>
                <td>Tempat, Tanggal Lahir</td>
                <td>:</td>
                <td><?= esc($surat['tempat_lahir']) ?>, <?= date('d-m-Y', strtotime($surat['tanggal_lahir'])) ?></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td><?= $surat['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
            </tr>
            <tr>
                <td>Pekerjaan</td>
                <td>:</td>
                <td><?= esc($surat['pekerjaan']) ?></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><?= esc($surat['alamat_ktp']) ?>, Desa <?= esc($surat['nama_desa']) ?></td>
            </tr>
        </table>

        <!-- 5. DATA KHUSUS SURAT (Otomatis dari kolom JSON data_tambahan) -->
        <?php
        // Pastikan $data_tambahan diubah menjadi array meskipun tersimpan sebagai string/double-encoded JSON
        if (is_string($data_tambahan)) {
            $data_tambahan = json_decode($data_tambahan, true);
            if (is_string($data_tambahan)) {
                $data_tambahan = json_decode($data_tambahan, true);
            }
        }
        ?>
        <!-- 6. PARAGRAF PENUTUP -->
        <p style="text-indent: 40px; text-align: justify;">
            Demikian surat keterangan/rekomendasi ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
        </p>

        <!-- 7. BLOK TANDA TANGAN -->
        <div class="ttd-wrapper">
            <div class="ttd-box">
                <div>
                    <?= $surat['status'] === 'selesai_kecamatan' ? 'Sematu Jaya' : esc($surat['nama_desa']) ?>,
                    <?= date('d F Y') ?>
                </div>
                <div>
                    <?= $surat['status'] === 'selesai_kecamatan' ? 'Camat Sematu Jaya,' : 'Kepala Desa ' . esc($surat['nama_desa']) . ',' ?>
                </div>
                <div class="ttd-space"></div>
                <div>
                    <strong><u><?= $surat['status'] === 'selesai_kecamatan' ? 'CAMAT SEMATU JAYA' : esc(strtoupper($surat['nama_kades'])) ?></u></strong>
                </div>
                <?php if ($surat['status'] !== 'selesai_kecamatan' && !empty($surat['nip_desa'])): ?>
                    <div style="font-size: 10pt;">NIP. <?= esc($surat['nip_desa']) ?></div>
                <?php endif; ?>
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>

</body>

</html>