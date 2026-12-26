<?php

namespace App\Controllers\Kecamatan;

use App\Controllers\BaseController;
use App\Models\PengajuanModels;
use App\Models\LogStatusModels;

class Dashboard extends BaseController
{
    public function index()
    {
        $pengajuanModel = new PengajuanModels();

        $daftarPengajuan = $pengajuanModel
            ->select('pengajuan.*, desa.nama_desa, jenis_surat.nama_surat')
            ->join('desa', 'desa.id = pengajuan.desa_id')
            ->join('jenis_surat', 'jenis_surat.id = pengajuan.jenis_surat_id')
            ->whereIn('pengajuan.status', ['diteruskan_kecamatan', 'revisi_kecamatn', 'selesai_kecamatan'])
            ->orderBy('pengajuan.updated_at', 'DESC')
            ->findAll();

        return view('kecamatan/dashboard', [
            'title' => 'Dashboard Pelayanan Kecamatan Sematu Jaya',
            'pengajuan' => $daftarPengajuan,
        ]);
    }

    public function detail($tiket)
    {
        $pengajuanModel = new PengajuanModels();

        $surat = $pengajuanModel
            ->select('pengajuan.*, desa.nama_desa, jenis_surat.nama_surat')
            ->join('desa', 'desa.id = pengajuan.desa_id')
            ->join('jenis_surat', 'jenis_surat.id = pengajuan.jenis_surat_id')
            ->where('pengajuan.nomor_tiket', $tiket)
            ->first();

        if (!$surat) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Berkas Tidak Ditemukan');
        }

        return view('kecamatan/detail', [
            'title' => 'Pengesahan Kecamatan - ' . $surat['nomor_tiket'],
            'surat' => $surat,
        ]);
    }

    public function proses($tiket)
    {
        $pengajuanModel = new PengajuanModels();
        $logModel       = new LogStatusModels();

        $surat = $pengajuanModel
            ->where('nomor_tiket', $tiket)
            ->first();

        if (!$surat) {
            return redirect()->to('operator/detail')->with('error', 'Berkas Tidak Ditemukan');
        }

        $aksi       = $this->request->getPost('aksi');
        $nomorCamat = $this->request->getPost('nomor_surat_kecamatan');
        $catatan    = $this->request->getPost('catatan_revisi');

        if ($aksi === 'revisi') {
            $statusBaru = 'revisi_kecamatan';
            $keterangan = 'Berkas Dikembalikan oleh Kecamatan Sematu Jaya ' . $catatan;
        } else {
            $statusBaru = 'selesai_kecamatan';
            $keterangan = 'Surat Resmi disahkan oleh Kecamatan Sematu Jaya (No. Registrasi ' . $nomorCamat . ' silahkan diambil.';
        }

        $pengajuanModel->update($surat['id'], [
            'nomor_surat_kecamatan' => $nomorCamat ?: $surat['nomor_surat_kecamatan'],
            'status'                => $statusBaru,
            'catatan_revisi'        => ($aksi === 'revisi') ? $catatan : null,
        ]);

        $logModel->insert([
            'pengajuan_id'  => $surat['id'],
            'user_id'       => session()->get('user_id'),
            'status_baru'   => $statusBaru,
            'keterangan'    => $keterangan,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('kecamatan/dashboard')->with('sukses', 'Berkas ' . $tiket  . ' telah berhasil diproses Kecamatan');
    }
}
