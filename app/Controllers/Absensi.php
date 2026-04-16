<?php

namespace App\Controllers;

use App\Libraries\MiniApps;

class Absensi extends BaseController
{
    protected $db;
    protected $miniApps;

    public function __construct()
    {
        $this->db       = \Config\Database::connect();
        $this->miniApps = new MiniApps();
    }

    public function index()
    {
        $tanggal   = $this->request->getGet('tanggal') ?? date('Y-m-d');
        $pesertaId = $this->request->getGet('peserta_id');

        $builder = $this->db->table('absensi a')
            ->select('a.*, p.nama, p.divisi, p.universitas')
            ->join('peserta p', 'p.id = a.peserta_id')
            ->where('a.tanggal', $tanggal);

        if ($pesertaId) $builder->where('a.peserta_id', $pesertaId);

        return view('absensi/index', [
            'title'     => 'Absensi',
            'absensi'   => $builder->get()->getResultArray(),
            'peserta'   => $this->db->table('peserta')->where('status', 'aktif')->get()->getResultArray(),
            'tanggal'   => $tanggal,
            'pesertaId' => $pesertaId,
        ]);
    }

    public function store()
    {
        $pesertaId = $this->request->getPost('peserta_id');
        $tanggal   = $this->request->getPost('tanggal');

        $existing = $this->db->table('absensi')
            ->where('peserta_id', $pesertaId)
            ->where('tanggal', $tanggal)
            ->get()->getRowArray();

        $data = [
            'jam_masuk'  => $this->request->getPost('jam_masuk'),
            'jam_keluar' => $this->request->getPost('jam_keluar'),
            'status'     => $this->request->getPost('status'),
            'keterangan' => $this->request->getPost('keterangan'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $this->db->table('absensi')->where('id', $existing['id'])->update($data);
            $this->miniApps->logAudit('UPDATE', 'absensi', (int)$existing['id'], $existing, $data);
        } else {
            $insertData = array_merge($data, [
                'peserta_id' => $pesertaId,
                'tanggal'    => $tanggal,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $this->db->table('absensi')->insert($insertData);
            $newId = $this->db->insertID();
            $this->miniApps->logAudit('CREATE', 'absensi', (int)$newId, null, $insertData);
        }

        return redirect()->to('/absensi?tanggal=' . $tanggal)->with('success', 'Absensi berhasil disimpan!');
    }

    public function rekap()
    {
        $bulan     = $this->request->getGet('bulan') ?? date('m');
        $tahun     = $this->request->getGet('tahun') ?? date('Y');
        $pesertaId = $this->request->getGet('peserta_id');

        $builder = $this->db->table('absensi a')
            ->select('p.id, p.nama, p.divisi,
                      SUM(CASE WHEN a.status = "hadir" THEN 1 ELSE 0 END) as hadir,
                      SUM(CASE WHEN a.status = "izin"  THEN 1 ELSE 0 END) as izin,
                      SUM(CASE WHEN a.status = "sakit" THEN 1 ELSE 0 END) as sakit,
                      SUM(CASE WHEN a.status = "alpha" THEN 1 ELSE 0 END) as alpha,
                      COUNT(a.id) as total')
            ->join('peserta p', 'p.id = a.peserta_id')
            ->where('MONTH(a.tanggal)', $bulan)
            ->where('YEAR(a.tanggal)', $tahun)
            ->groupBy('p.id');

        if ($pesertaId) $builder->where('a.peserta_id', $pesertaId);

        return view('absensi/rekap', [
            'title'     => 'Rekap Absensi',
            'rekap'     => $builder->get()->getResultArray(),
            'peserta'   => $this->db->table('peserta')->get()->getResultArray(),
            'bulan'     => $bulan,
            'tahun'     => $tahun,
            'pesertaId' => $pesertaId,
        ]);
    }
}