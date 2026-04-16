<?php

namespace App\Controllers;

use App\Libraries\MiniApps;

class Penilaian extends BaseController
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
        return view('penilaian/index', [
            'title'     => 'Penilaian Magang',
            'penilaian' => $this->db->table('penilaian p')
                            ->select('p.*, pe.nama, pe.universitas, pe.divisi')
                            ->join('peserta pe', 'pe.id = p.peserta_id')
                            ->orderBy('p.nilai_akhir', 'DESC')
                            ->get()->getResultArray(),
        ]);
    }

    public function create($pesertaId)
    {
        // Hanya Admin yang boleh nilai
        if (session()->get('role') !== 'Admin') {
            return redirect()->to('/penilaian')->with('error', 'Anda tidak memiliki izin!');
        }

        $peserta = $this->db->table('peserta')->where('id', $pesertaId)->get()->getRowArray();
        if (!$peserta) return redirect()->to('/penilaian')->with('error', 'Peserta tidak ditemukan!');

        return view('penilaian/create', ['title' => 'Tambah Penilaian', 'peserta' => $peserta]);
    }

    public function store()
    {
        $pesertaId       = $this->request->getPost('peserta_id');
        $kedisiplinan    = (int)$this->request->getPost('kedisiplinan');
        $kemampuanTeknis = (int)$this->request->getPost('kemampuan_teknis');
        $komunikasi      = (int)$this->request->getPost('komunikasi');
        $inisiatif       = (int)$this->request->getPost('inisiatif');
        $kerjasama       = (int)$this->request->getPost('kerjasama');

        $nilaiAkhir = round(($kedisiplinan + $kemampuanTeknis + $komunikasi + $inisiatif + $kerjasama) / 5, 2);

        $predikat = match(true) {
            $nilaiAkhir >= 90 => 'A+',
            $nilaiAkhir >= 85 => 'A',
            $nilaiAkhir >= 80 => 'B+',
            $nilaiAkhir >= 75 => 'B',
            $nilaiAkhir >= 70 => 'C',
            default           => 'D',
        };

        $data = [
            'peserta_id'       => $pesertaId,
            'kedisiplinan'     => $kedisiplinan,
            'kemampuan_teknis' => $kemampuanTeknis,
            'komunikasi'       => $komunikasi,
            'inisiatif'        => $inisiatif,
            'kerjasama'        => $kerjasama,
            'nilai_akhir'      => $nilaiAkhir,
            'predikat'         => $predikat,
            'catatan'          => $this->request->getPost('catatan'),
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ];

        $this->db->table('peserta')->where('id', $pesertaId)->update(['status' => 'selesai']);
        $this->db->table('penilaian')->insert($data);
        $newId = $this->db->insertID();

        // Kirim log ke Mini Apps
        $this->miniApps->logAudit('CREATE', 'penilaian', (int)$newId, null, $data);

        return redirect()->to('/penilaian')->with('success', 'Penilaian berhasil disimpan!');
    }

    public function edit($id)
    {
        $penilaian = $this->db->table('penilaian p')
            ->select('p.*, pe.nama')
            ->join('peserta pe', 'pe.id = p.peserta_id')
            ->where('p.id', $id)
            ->get()->getRowArray();

        if (!$penilaian) return redirect()->to('/penilaian')->with('error', 'Data tidak ditemukan!');

        return view('penilaian/edit', ['title' => 'Edit Penilaian', 'penilaian' => $penilaian]);
    }

    public function update($id)
    {
        $oldData         = $this->db->table('penilaian')->where('id', $id)->get()->getRowArray();
        $kedisiplinan    = (int)$this->request->getPost('kedisiplinan');
        $kemampuanTeknis = (int)$this->request->getPost('kemampuan_teknis');
        $komunikasi      = (int)$this->request->getPost('komunikasi');
        $inisiatif       = (int)$this->request->getPost('inisiatif');
        $kerjasama       = (int)$this->request->getPost('kerjasama');

        $nilaiAkhir = round(($kedisiplinan + $kemampuanTeknis + $komunikasi + $inisiatif + $kerjasama) / 5, 2);

        $predikat = match(true) {
            $nilaiAkhir >= 90 => 'A+',
            $nilaiAkhir >= 85 => 'A',
            $nilaiAkhir >= 80 => 'B+',
            $nilaiAkhir >= 75 => 'B',
            $nilaiAkhir >= 70 => 'C',
            default           => 'D',
        };

        $data = [
            'kedisiplinan'     => $kedisiplinan,
            'kemampuan_teknis' => $kemampuanTeknis,
            'komunikasi'       => $komunikasi,
            'inisiatif'        => $inisiatif,
            'kerjasama'        => $kerjasama,
            'nilai_akhir'      => $nilaiAkhir,
            'predikat'         => $predikat,
            'catatan'          => $this->request->getPost('catatan'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ];

        $this->db->table('penilaian')->where('id', $id)->update($data);

        // Kirim log ke Mini Apps
        $this->miniApps->logAudit('UPDATE', 'penilaian', (int)$id, $oldData, $data);

        return redirect()->to('/penilaian')->with('success', 'Penilaian berhasil diupdate!');
    }
}