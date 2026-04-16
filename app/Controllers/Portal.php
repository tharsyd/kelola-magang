<?php

namespace App\Controllers;

class Portal extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // Dashboard peserta
    public function index()
    {
        $username = session()->get('username');

        // Cari peserta berdasarkan nama/username yang login
        $peserta = $this->db->table('peserta')
            ->where('LOWER(nama) LIKE', '%' . strtolower($username) . '%')
            ->get()->getRowArray();

        // Kalau tidak ketemu by username, ambil semua peserta aktif
        // dan minta peserta pilih profil mereka
        if (!$peserta) {
            return view('portal/pilih_profil', [
                'title'   => 'Pilih Profil Magang',
                'peserta' => $this->db->table('peserta')
                                ->where('status', 'aktif')
                                ->get()->getResultArray(),
            ]);
        }

        return $this->dashboard($peserta['id']);
    }

    public function dashboard($id)
    {
        $peserta   = $this->db->table('peserta')->where('id', $id)->get()->getRowArray();
        if (!$peserta) return redirect()->to('/portal');

        $absensi   = $this->db->table('absensi')
                        ->where('peserta_id', $id)
                        ->orderBy('tanggal', 'DESC')
                        ->limit(10)
                        ->get()->getResultArray();

        $penilaian = $this->db->table('penilaian')
                        ->where('peserta_id', $id)
                        ->get()->getRowArray();

        $jadwal    = $this->db->table('jadwal')
                        ->where('tanggal >=', date('Y-m-d'))
                        ->groupStart()
                            ->where('peserta_id', $id)
                            ->orWhere('peserta_id', null)
                        ->groupEnd()
                        ->orderBy('tanggal', 'ASC')
                        ->limit(5)
                        ->get()->getResultArray();

        // Statistik absensi bulan ini
        $statsAbsensi = $this->db->query("
            SELECT
                SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN status = 'izin'  THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN status = 'alpha' THEN 1 ELSE 0 END) as alpha,
                COUNT(*) as total
            FROM absensi
            WHERE peserta_id = ? AND MONTH(tanggal) = ? AND YEAR(tanggal) = ?
        ", [$id, date('m'), date('Y')])->getRowArray();

        // Hitung sisa hari magang
        $sisaHari = max(0, (strtotime($peserta['tanggal_keluar']) - strtotime('today')) / 86400);

        // Progress magang
        $totalHari   = (strtotime($peserta['tanggal_keluar']) - strtotime($peserta['tanggal_masuk'])) / 86400;
        $sudahBerjalan = (strtotime('today') - strtotime($peserta['tanggal_masuk'])) / 86400;
        $progress    = $totalHari > 0 ? min(100, round(($sudahBerjalan / $totalHari) * 100)) : 0;

        // Simpan peserta_id ke session untuk navigasi
        session()->set('peserta_id', $id);

        return view('portal/dashboard', [
            'title'       => 'Portal Peserta Magang',
            'peserta'     => $peserta,
            'absensi'     => $absensi,
            'penilaian'   => $penilaian,
            'jadwal'      => $jadwal,
            'statsAbsensi'=> $statsAbsensi,
            'sisaHari'    => (int)$sisaHari,
            'progress'    => $progress,
        ]);
    }

    // Absensi pribadi
    public function absensi()
    {
        $id        = session()->get('peserta_id');
        $bulan     = $this->request->getGet('bulan') ?? date('m');
        $tahun     = $this->request->getGet('tahun') ?? date('Y');

        $absensi   = $this->db->table('absensi')
                        ->where('peserta_id', $id)
                        ->where('MONTH(tanggal)', $bulan)
                        ->where('YEAR(tanggal)', $tahun)
                        ->orderBy('tanggal', 'DESC')
                        ->get()->getResultArray();

        $stats = $this->db->query("
            SELECT
                SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN status = 'izin'  THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN status = 'alpha' THEN 1 ELSE 0 END) as alpha
            FROM absensi WHERE peserta_id = ? AND MONTH(tanggal) = ? AND YEAR(tanggal) = ?
        ", [$id, $bulan, $tahun])->getRowArray();

        return view('portal/absensi', [
            'title'   => 'Absensi Saya',
            'absensi' => $absensi,
            'stats'   => $stats,
            'bulan'   => $bulan,
            'tahun'   => $tahun,
        ]);
    }

    // Jadwal pribadi
    public function jadwal()
    {
        $id = session()->get('peserta_id');

        $jadwal = $this->db->table('jadwal')
            ->groupStart()
                ->where('peserta_id', $id)
                ->orWhere('peserta_id', null)
            ->groupEnd()
            ->orderBy('tanggal', 'ASC')
            ->get()->getResultArray();

        return view('portal/jadwal', [
            'title'  => 'Jadwal Kegiatan',
            'jadwal' => $jadwal,
        ]);
    }

    // Nilai pribadi
    public function nilai()
    {
        $id        = session()->get('peserta_id');
        $penilaian = $this->db->table('penilaian')->where('peserta_id', $id)->get()->getRowArray();

        return view('portal/nilai', [
            'title'     => 'Nilai Magang Saya',
            'penilaian' => $penilaian,
        ]);
    }
}