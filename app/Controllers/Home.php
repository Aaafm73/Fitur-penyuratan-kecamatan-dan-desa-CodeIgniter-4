<?php

namespace App\Controllers;

use App\Models\DesaModels;
use App\Models\JenisSuratModels;
use App\Models\PengajuanModels;
use App\Models\LogStatusModels;

class Home extends BaseController
{
    public function index()
    {
        $desaModel = new DesaModels();
        $data = [
            'title' => 'Halaman Utama Kecamatan',
            'desa' => $desaModel->findAll()
        ];
        return view('frontend/home', $data);
    }

    public function desa($slug)
    {
        $desaModel = new DesaModels();
        $jenisSuratModel = new JenisSuratModels();

        $desa = $desaModel->where('slug', $slug)->first();

        if (!$desa) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Desa Tidak Ditemukan');
        }

        $data = [
            'title' => 'Halaman Desa ' . $desa['nama_desa'] . ' - Kecamatan Sematu Jaya',
            'description' => $desa['deskripsi_seo'],
            'desa' => $desa,
            'jenis_surat' => $jenisSuratModel->findAll()

        ];

        return view('frontend/desa', $data);
    }

    public function simpanPengajuan()
    {
        // dd($this->request->getPost())

        //ini untuk nyimpan data pemohon ke database
        $tiketRevisi    = $this->request->getPost('tiket_revisi');
        $isRevisi       = !empty($tiketRevisi);
        $pengajuanModel = new PengajuanModels();
        $logModel       = new LogStatusModels();

        // Data lama kalau masuk mode Revisi
        $suratLama = null;
        if ($isRevisi) {
            $suratLama = $pengajuanModel
                ->where('nomor_tiket', $tiketRevisi)
                ->where('nik_pemohon', $this->request->getPost('nik_pemohon'))
                ->first;

            if (!$suratLama || !in_array($suratLama['status'], ['revisi_desa', 'revisi_kecamatan'])) {
                return redirect()->to('/lacak')->with('error', 'Data Revisi tidak valid');
            }
        }


        // validasi data
        $wajibAtauOpsional = $isRevisi ? 'permit_empty' : 'uploaded[file_ktp]';
        $wajibKk           = $isRevisi ? 'permit_empty' : 'uploaded[file_kk]';

        $rules = [
            'file_ktp'      => $wajibAtauOpsional . '|max_size[file_ktp,2048]|ext_in[file_ktp,jpg,jpeg,png,pdf]',
            'file_kk'       => $wajibKk . '|max_size[file_kk,2048]|ext_in[file_kk,jpg,jpeg,png,pdf]',
            'file_pendukung' => 'permit_empty|max_size[file_pendukung,2048]|ext_in[file_pendukung,jpg,jpeg,png,pdf]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getErrors());
        }

        $tujuanFolder = WRITEPATH . 'upload/berkas';

        $namaKtp = $suratLama['file_ktp'] ?? null;
        $fileKtp = $this->request->getFile('file_ktp');
        if ($fileKtp && $fileKtp->isValid() && !$fileKtp->hasMoved()) {
            $namaKtp = $fileKtp->getRandomName();
            $fileKtp->move($tujuanFolder, $namaKtp);
        }

        $namaKk = $suratLama['file_kk'] ?? null;
        $fileKk = $this->request->getFile('file_kk');
        if ($fileKk && $fileKk->isValid() && !$fileKk->hasMoved()) {
            $namaKk = $fileKk->getRandomName();
            $fileKk->move($tujuanFolder, $namaKk);
        }

        $namaPendukung = $suratLama['file_pendukung'] ?? null;
        $filePendukung = $this->request->getFile('file_pendukung');
        if ($filePendukung && $filePendukung->isValid() && !$filePendukung->hasMoved()) {
            $namaPendukung = $filePendukung->getRandomName();
            $filePendukung->move($tujuanFolder, $namaPendukung);
        }

        // Ini untuk validasi file biar aman (kayaknya) (versi lama)
        // $rules = [
        //     'file_ktp' => [
        //         'rules' => 'uploaded[file_ktp]|max_size[file_ktp,2048]|ext_in[file_ktp,jpg,jpeg,png,pdf]',
        //         'errors' => [
        //             'uploaded' => 'File KTP wajib diunggah.',
        //             'max_size' => 'Ukuran file KTP maksimal 2 MB.',
        //             'ext_in'   => 'Format file KTP wajib menggunakan "jpg, jpeg, png, pdf".',
        //         ]
        //     ],

        //     'file_kk' => [
        //         'rules' => 'uploaded[file_kk]|max_size[file_kk,2048]|ext_in[file_kk,jpg,jpeg,png,pdf]',
        //         'errors' => [
        //             'uploaded' => 'File KK wajib diunggah.',
        //             'max_size' => 'File KK maksimal berukuran 2 MB.',
        //             'ext_in'   => 'File KK wajib menggunakan format "jpg, jpeg, png, pdf".',
        //         ]
        //     ],

        //     'file_pendukung' => [
        //         'rules' => 'permit_empty|max_size[file_pendukung,2048]|ext_in[file_pendukung,jpg,jprg,png,pdf]',
        //     ],
        // ];

        // if (!$this->validate($rules)) {
        //     return redirect()->back()->withInput()->with('error', $this->validator->getErrors());
        // }

        // // ini untuk proses nyimpan file ke folder isolated (writeable/uploads/berkas)

        // $tujuanFolder = WRITEPATH . 'upload/berkas';

        // $fileKtp = $this->request->getFile('file_ktp');
        // $namaKtp = $fileKtp->getRandomName();
        // $fileKtp->move($tujuanFolder, $namaKtp);

        // $fileKk = $this->request->getFile('file_kk');
        // $namaKk = $fileKk->getRandomName();
        // $fileKk->move($tujuanFolder, $namaKk);

        // $namaPendukung = null;
        // $filePendukung = $this->request->getFile('file_pendukung');
        // if ($filePendukung && $filePendukung->isValid() && !$filePendukung->hasMoved()) {
        //     $namaPendukung = $filePendukung->getRandomName();
        //     $filePendukung->move($tujuanFolder, $namaPendukung);
        // }




        $tambahan = $this->request->getPost('tambahan');
        $nik      = $this->request->getPost('nik_pemohon');

        $dataSimpan = [
            'desa_id'        => $this->request->getPost('desa_id'),
            'jenis_surat_id' => $this->request->getPost('jenis_surat_id'),
            'nik_pemohon'    => $nik,
            'nama_pemohon'   => $this->request->getPost('nama_pemohon'),
            'tempat_lahir'   => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir'  => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin'  => $this->request->getPost('jenis_kelamin'),
            'pekerjaan'      => $this->request->getPost('pekerjaan'),
            'alamat_ktp'     => $this->request->getPost('alamat_ktp'),
            'no_wa_pemohon'  => $this->request->getPost('no_wa_pemohon'),
            'data_tambahan'  => !empty($tambahan) ? json_encode($tambahan) : null,
            'file_ktp'       => $namaKtp,
            'file_kk'        => $namaKk,
            'file_pendukung' => $namaPendukung,
            'status'         => 'menunggu_desa',
            'catatan_revisi' => null,
        ];

        if ($isRevisi) {

            $pengajuanId = $pengajuanModel->insert($dataSimpan, true);

            $logModel->insert([
                'pengajuan_id' => $pengajuanId,
                'user_id' => null,
                'status_baru' => 'menunggu_desa',
                'keterangan' => 'Surat Permohonan Berhasil dikirimkan melalui Portal Desa',
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            return redirect()->to('/lacak?tiket=' . $tiketRevisi . '&nik=' . $nik)
                ->with('sukses', 'Perbaikan sudah dikirim!.');
        } else {

            $nomorTiket = 'SJ-' . date('ym') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
            $dataSimpan['nomor_tiket'] = $nomorTiket;

            $pengajuanId = $pengajuanModel->insert($dataSimpan, true);

            $logModel->insert([
                'pengajuan_id' => $pengajuanId,
                'user_id' => null,
                'status_baru' => 'menunggu_desa',
                'keterangan' => 'Surat Permohonan Berhasil dikirimkan melalui Portal Desa',
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            return redirect()->to('/lacak?tiket=' . $nomorTiket . '&nik=' . $dataSimpan['nik_pemohon'])
                ->with('sukses', 'Pengajuan Surat Berhasil dikirimkan. Simpan Nomor Tiket anda! Silahkan cek status pengajuan melalui fitur Lacak Pengajuan.');
        }
    }

    public function lihatBerkas($namaFile)
    {
        $namaAman = basename($namaFile);
        $pathFile = WRITEPATH . 'upload/berkas/' . $namaAman;

        if (!is_file($pathFile)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('File lampiran tidak ditemukan.');
        }

        // Ambil ekstensi file dan tentukan MIME type yang pasti dikenali browser
        $ext  = pathinfo($pathFile, PATHINFO_EXTENSION);
        $mime = \Config\Mimes::guessTypeFromExtension($ext) ?? 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . $namaAman . '"')
            ->setBody(file_get_contents($pathFile));
    }

    // ini function buat melacak progres pengajuan surat
    public function lacak()
    {
        $tiket = $this->request->getGet('tiket');
        $nik   = $this->request->getGet('nik');

        $hasil = null;
        $logs  = [];

        if ($tiket && $nik) {
            $pengajuanModel = new PengajuanModels();
            $logModel       = new LogStatusModels();

            $hasil = $pengajuanModel
                ->select('pengajuan.*, desa.nama_desa, jenis_surat.nama_surat')
                ->join('desa', 'desa.id = pengajuan.desa_id')
                ->join('jenis_surat', 'jenis_surat.id = pengajuan.jenis_surat_id')
                ->where('pengajuan.nomor_tiket', $tiket)
                ->where('pengajuan.nik_pemohon', $nik)
                ->first();

            if ($hasil) {
                $logs = $logModel->where('pengajuan_id', $hasil['id'])
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
            }
        }

        return view('frontend/lacak', [
            'title' => 'Lacak Status Permohonan - Sematu Jaya',
            'tiket' => $tiket,
            'nik'   => $nik,
            'hasil' => $hasil,
            'logs'  => $logs
        ]);
    }

    //function untuk cetak surat
    public function cetakSurat($tiket)
    {
        $pengajuanModel = new PengajuanModels();

        $surat = $pengajuanModel
            ->select('pengajuan.*, desa.nama_desa, desa.kode_desa, desa.nama_kades, desa.nip_desa, desa.alamat_kantor, jenis_surat.nama_surat, jenis_surat.kode_klasifikasi, jenis_surat.level_pengesahan')
            ->join('desa', 'desa.id = pengajuan.desa_id')
            ->join('jenis_surat', 'jenis_surat.id = jenis_surat_id')
            ->where('pengajuan.nomor_tiket', $tiket)
            ->first();

        if (!$surat) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Dokumen surat tidak ditemukan');
        }

        if (!in_array($surat['status'], ['selesai_desa', 'selesai_kecamatan'])) {
            return redirect()->back()->with('error', 'Surat belum disahkan, sehingga belum dapat dicetak.');
        }

        return view('frontend/cetak_surat', [
            'title' => $surat['nama_surat'] . ' - ' . $surat['nama_pemohon'],
            'surat' => $surat,
            'data_tambahan' => json_encode($surat['data_tambahan'] ?? '', true) ?? [],
        ]);
    }

    // Function untuk revisi pengajuan
    public function revisi($tiket)
    {
        $nik             = $this->request->getGet('nik');
        $pengajuanModel  = new PengajuanModels();
        $desaModel       = new DesaModels();
        $jenisSuratModel = new JenisSuratModels();

        $surat = $pengajuanModel
            ->select('pengajuan.*, jenis_surat.slug as slug_surat')
            ->join('jenis_surat', 'jenis_surat.id = pengajuan.jenis_surat_id')
            ->where('pengajuan.nomor_tiket', $tiket)
            ->where('pengajuan.nik_pemohon', $nik)
            ->first();

        // dd([
        //     'tiket_dari_url' => $tiket,
        //     'nik_dari_get'   => $nik,
        //     'hasil_query'    => $surat,
        // ]);


        if (!$surat || !in_array($surat['status'], ['revisi_desa', 'revisi_kecamatan'])) {
            return redirect()->to('/lacak')->with('error', 'Akses revisi tidak valid.');
        }


        $tambahan = $surat['data_tambahan'];
        if (is_string($tambahan)) {
            $tambahan = json_decode($tambahan, true);
            if (is_string($tambahan)) {
                $tambahan = json_decode($tambahan, true);
            }
        }

        return view('frontend/desa', [
            'title'          => 'Perbaikan berkas - ' . $surat['nomor_tiket'],
            'description'    => 'Perbaikan pengajuan surat',
            'desa'           => $desaModel->find($surat['desa_id']),
            'jenis_surat'    => $jenisSuratModel->findAll(),
            'surat_revisi'   => $surat,
            'tambahan_revisi' => is_array($tambahan) ? $tambahan : [],
        ]);
    }
}
