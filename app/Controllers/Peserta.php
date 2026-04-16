<?php

namespace App\Controllers;

use App\Libraries\MiniApps;

class Peserta extends BaseController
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
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');

        $builder = $this->db->table('peserta');
        if ($search) {
            $builder->groupStart()
                ->like('nama', $search)
                ->orLike('universitas', $search)
                ->orLike('divisi', $search)
                ->groupEnd();
        }
        if ($status) $builder->where('status', $status);

        return view('peserta/index', [
            'title'   => 'Data Peserta Magang',
            'peserta' => $builder->orderBy('created_at', 'DESC')->get()->getResultArray(),
            'search'  => $search,
            'status'  => $status,
        ]);
    }

    public function create()
    {
        return view('peserta/create', ['title' => 'Tambah Peserta']);
    }

    public function store()
    {
        $data = [
            'nama'           => $this->request->getPost('nama'),
            'nim'            => $this->request->getPost('nim'),
            'universitas'    => $this->request->getPost('universitas'),
            'jurusan'        => $this->request->getPost('jurusan'),
            'divisi'         => $this->request->getPost('divisi'),
            'pembimbing'     => $this->request->getPost('pembimbing'),
            'tanggal_masuk'  => $this->request->getPost('tanggal_masuk'),
            'tanggal_keluar' => $this->request->getPost('tanggal_keluar'),
            'status'         => 'aktif',
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        $this->db->table('peserta')->insert($data);
        $newId = $this->db->insertID();

        // Kirim log ke Mini Apps
        $this->miniApps->logAudit('CREATE', 'peserta', $newId, null, $data);

        return redirect()->to('/peserta')->with('success', 'Peserta berhasil ditambahkan!');
    }

    public function show($id)
    {
        $peserta = $this->db->table('peserta')->where('id', $id)->get()->getRowArray();
        if (!$peserta) return redirect()->to('/peserta')->with('error', 'Peserta tidak ditemukan!');

        $absensi   = $this->db->table('absensi')->where('peserta_id', $id)->orderBy('tanggal', 'DESC')->get()->getResultArray();
        $penilaian = $this->db->table('penilaian')->where('peserta_id', $id)->get()->getRowArray();

        $statsAbsensi = [
            'hadir' => count(array_filter($absensi, fn($a) => $a['status'] === 'hadir')),
            'izin'  => count(array_filter($absensi, fn($a) => $a['status'] === 'izin')),
            'sakit' => count(array_filter($absensi, fn($a) => $a['status'] === 'sakit')),
            'alpha' => count(array_filter($absensi, fn($a) => $a['status'] === 'alpha')),
        ];

        return view('peserta/show', [
            'title'        => 'Detail Peserta',
            'peserta'      => $peserta,
            'absensi'      => $absensi,
            'penilaian'    => $penilaian,
            'statsAbsensi' => $statsAbsensi,
        ]);
    }

    public function edit($id)
    {
        $peserta = $this->db->table('peserta')->where('id', $id)->get()->getRowArray();
        if (!$peserta) return redirect()->to('/peserta')->with('error', 'Peserta tidak ditemukan!');

        return view('peserta/edit', ['title' => 'Edit Peserta', 'peserta' => $peserta]);
    }

    public function update($id)
    {
        $oldData = $this->db->table('peserta')->where('id', $id)->get()->getRowArray();

        $data = [
            'nama'           => $this->request->getPost('nama'),
            'nim'            => $this->request->getPost('nim'),
            'universitas'    => $this->request->getPost('universitas'),
            'jurusan'        => $this->request->getPost('jurusan'),
            'divisi'         => $this->request->getPost('divisi'),
            'pembimbing'     => $this->request->getPost('pembimbing'),
            'tanggal_masuk'  => $this->request->getPost('tanggal_masuk'),
            'tanggal_keluar' => $this->request->getPost('tanggal_keluar'),
            'status'         => $this->request->getPost('status'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        $this->db->table('peserta')->where('id', $id)->update($data);

        // Kirim log ke Mini Apps
        $this->miniApps->logAudit('UPDATE', 'peserta', (int)$id, $oldData, $data);

        return redirect()->to('/peserta/' . $id)->with('success', 'Data peserta berhasil diupdate!');
    }

    public function delete($id)
    {
        // Hanya Admin yang boleh hapus
        if (session()->get('role') !== 'Admin') {
            return redirect()->to('/peserta')->with('error', 'Anda tidak memiliki izin untuk menghapus peserta!');
        }

        $oldData = $this->db->table('peserta')->where('id', $id)->get()->getRowArray();

        $this->db->table('absensi')->where('peserta_id', $id)->delete();
        $this->db->table('penilaian')->where('peserta_id', $id)->delete();
        $this->db->table('peserta')->where('id', $id)->delete();

        // Kirim log ke Mini Apps
        $this->miniApps->logAudit('DELETE', 'peserta', (int)$id, $oldData);

        return redirect()->to('/peserta')->with('success', 'Peserta berhasil dihapus!');
    }
}