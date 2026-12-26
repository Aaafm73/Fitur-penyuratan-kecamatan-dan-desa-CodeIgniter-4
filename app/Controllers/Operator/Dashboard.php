<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\DesaModels;
use App\Models\PengajuanModels;
use App\Models\LogStatusModels;

class Dashboard extends BaseController
{
    public function index()
    {
        $desaId = session()->get('desa_id');
        $desaModel = new DesaModels();
        $pengajuanModel = new PengajuanModels();

        $desa = $desaModel->find($desaId);

        $daftarPengajuan = $pengajuanModel
            ->select('pengajuan.*, jenis_surat.nama_surat, jenis_surat.level_pengesahan')
            ->join('jenis_surat', 'jenis_surat.id = pengajuan.jenis_surat_id')
            ->where('pengajuan.desa_id', $desaId)
            ->orderBy('pengajuan.created_at', 'DESC')
            ->findAll();

        return view('operator/dashboard', [
            'title' => 'Dashboard Operator - Desa ' . ($desa['nama_desa'] ?? ''),
            'desa' => $desa,
            'pengajuan' => $daftarPengajuan,
        ]);
    }

    public function detail($tiket)
    {
        $desaId         = session()->get('desa_id');
        $pengajuanModel = new PengajuanModels();

        $surat = $pengajuanModel
            ->select('pengajuan.*, jenis_surat.nama_surat, jenis_surat.level_pengesahan')
            ->join('jenis_surat', 'jenis_surat.id = pengajuan.jenis_surat_id')
            ->where('pengajuan.nomor_tiket', $tiket)
            ->where('pengajuan.desa_id', $desaId)
            ->first();

        if (!$surat) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Surat Tidak Ditemukan atau Bukan Wewenang Desa Anda');
        }

        return view('operator/detail', [
            'title' => 'Verifikasi Berkas ' . $surat['nomor_tiket'],
            'surat' => $surat
        ]);
    }

    public function proses($tiket)
    {
        $desaId         = session()->get('desa_id');
        $pengajuanModel = new PengajuanModels();
        $logModel       = new LogStatusModels();

        $surat = $pengajuanModel
            ->where('nomor_tiket', $tiket)
            ->where('desa_id', $desaId)
            ->first();

        if (!$surat) {
            return redirect()->to('operator/detail')->with('error', 'Berkas Tidak Ditemukan');
        }

        $aksi       = $this->request->getPost('aksi');
        $nomorSurat = $this->request->getPost('nomor_surat_desa');
        $catatan    = $this->request->getPost('catatan_revisi');
        $levelSurat = $this->request->getpost('level_pengesahan');

        if ($aksi ===  'revisi') {
            $statusBaru = 'revisi_desa';
            $keterangan = 'Berkas Dikembalikan Operator untuk Diperbaiki: ' . $catatan;
        } else {
            if ($levelSurat === 'kecamatan') {
                $statusBaru = 'diteruskan_kecamatan';
                $keterangan = 'Berkas Diverifikasi Desa (No. Pengantar ' . $nomorSurat . ') Diteruskan Ke Kecamatan Sematu Jaya';
            } else {
                $statusBaru = 'selesai_desa';
                $keterangan = 'Surat Disetujui dan Diterbitkan oleh Desa (No. Surat ' . $nomorSurat . ').';
            }
        }

        $pengajuanModel->update($surat['id'], [
            'nomor_surat_desa' => $nomorSurat ?: $surat['nomor_surat_desa'],
            'status'           => $statusBaru,
            'catatan_revisi'   => ($aksi === 'revisi') ? $catatan : null,
        ]);

        $logModel->insert([
            'pengajuan_id' => $surat['id'],
            'user_id'      => session()->get('user_id'),
            'status_baru'  => $statusBaru,
            'keterangan'   => $keterangan,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('operator/dashboard')->with('sukses', 'Status Berkas ' . $tiket . ' Berhasil Diperbarui');
    }
}
