<?php

namespace App\Controllers;

use App\Libraries\MiniApps;

class Jadwal extends BaseController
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
        return view('jadwal/index', [
            'title'  => 'Jadwal Kegiatan',
            'jadwal' => $this->db->table('jadwal j')
                        ->select('j.*, p.nama as nama_peserta')
                        ->join('peserta p', 'p.id = j.peserta_id', 'left')
                        ->orderBy('j.tanggal', 'ASC')
                        ->get()->getResultArray(),
            'peserta'=> $this->db->table('peserta')->where('status', 'aktif')->get()->getResultArray(),
        ]);
    }

    public function store()
    {
        // Hanya Admin yang boleh tambah jadwal
        if (session()->get('role') !== 'Admin') {
            return redirect()->to('/jadwal')->with('error', 'Anda tidak memiliki izin!');
        }

        $data = [
            'judul'       => $this->request->getPost('judul'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'tanggal'     => $this->request->getPost('tanggal'),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'lokasi'      => $this->request->getPost('lokasi'),
            'peserta_id'  => $this->request->getPost('peserta_id') ?: null,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        $this->db->table('jadwal')->insert($data);
        $newId = $this->db->insertID();

        // Kirim log ke Mini Apps
        $this->miniApps->logAudit('CREATE', 'jadwal', (int)$newId, null, $data);

        return redirect()->to('/jadwal')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function delete($id)
    {
        // Hanya Admin yang boleh hapus jadwal
        if (session()->get('role') !== 'Admin') {
            return redirect()->to('/jadwal')->with('error', 'Anda tidak memiliki izin untuk menghapus jadwal!');
        }

        $oldData = $this->db->table('jadwal')->where('id', $id)->get()->getRowArray();
        $this->db->table('jadwal')->where('id', $id)->delete();

        // Kirim log ke Mini Apps
        $this->miniApps->logAudit('DELETE', 'jadwal', (int)$id, $oldData);

        return redirect()->to('/jadwal')->with('success', 'Jadwal berhasil dihapus!');
    }
}