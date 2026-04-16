<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $data = [
            'title'           => 'Dashboard',
            'totalPeserta'    => $db->table('peserta')->where('status', 'aktif')->countAllResults(),
            'totalSelesai'    => $db->table('peserta')->where('status', 'selesai')->countAllResults(),
            'hadirHariIni'    => $db->table('absensi')
                                    ->where('tanggal', date('Y-m-d'))
                                    ->where('status', 'hadir')
                                    ->countAllResults(),
            'jadwalMendatang' => $db->table('jadwal')
                                    ->where('tanggal >=', date('Y-m-d'))
                                    ->orderBy('tanggal', 'ASC')
                                    ->limit(5)
                                    ->get()->getResultArray(),
            'pesertaAktif'    => $db->table('peserta')
                                    ->where('status', 'aktif')
                                    ->orderBy('tanggal_masuk', 'DESC')
                                    ->get()->getResultArray(),
            'absensiHariIni'  => $db->table('absensi a')
                                    ->select('a.*, p.nama, p.divisi')
                                    ->join('peserta p', 'p.id = a.peserta_id')
                                    ->where('a.tanggal', date('Y-m-d'))
                                    ->get()->getResultArray(),
        ];

        return view('dashboard/index', $data);
    }
}