<?php

namespace App\Controllers;

use App\Models\KeluarMasukBarangModel;
use CodeIgniter\RESTful\ResourceController;

class KeluarMasukBarangController extends ResourceController
{
    protected $keluarmasukbarangModel;

    public function __construct()
    {
        $this->keluarmasukbarangModel = new KeluarMasukBarangModel();
    }

    // GET Semua Keluar Masuk Barang
    public function index()
    {
        $data = $this->keluarmasukbarangModel->getAllWithRelations();
        
        // Cek jika id_karyawan 0, ubah nama_karyawan menjadi 'Admin'
        foreach ($data as &$item) {
            if ($item['id_karyawan'] == 0) {
                $item['nama_karyawan'] = 'Admin';
            }
        }

        return $this->respond($data);
    }

    // GET Keluar Masuk Barang by ID
    public function show($id = null)
    {
        $data = $this->keluarmasukbarangModel->find($id);
        return $data ? $this->respond($data) : $this->failNotFound("Data tidak ditemukan");
    }

    // CREATE Keluar Masuk Barang
    public function create()
    {
        $json = $this->request->getJSON(true);
        log_message('info', 'Data keluar masuk barang yang diterima: ' . json_encode($json));

        if (! is_array($json)) {
            return $this->respond(['error'=>'Payload harus array'], 400);
        }

        // Validasi input data
        foreach ($json as $item) {
            if (empty($item['tanggal']) || empty($item['id_barang'])) {
                return $this->respond(['error' => 'Tanggal dan ID Barang harus ada'], 400);
            }

            // Menambahkan stok akhir berdasarkan stok awal, stok masuk, dan stok keluar
            $stokAkhir = $item['stok_awal'] + $item['masuk'] - $item['keluar'];

            $data = [
                'tanggal'        => $item['tanggal'],
                'jam'            => date('H:i:s'),
                'id_transaksi'   => $item['id_transaksi'] ?? null,
                'id_barang'      => $item['id_barang'],
                'stok_awal'      => $item['stok_awal'],
                'masuk'          => $item['masuk'],
                'keluar'         => $item['keluar'],
                'stok_akhir'     => $stokAkhir,
                'id_karyawan'    => $item['id_karyawan'] ?? null,
            ];

            log_message('info', 'Data keluar masuk barang yang akan di-insert: ' . json_encode($data));

            if (!$this->keluarmasukbarangModel->insert($data)) {
                return $this->failServerError('Gagal menyimpan data keluar masuk barang');
            }
        }

        return $this->respondCreated(['message' => 'Data keluar masuk barang berhasil disimpan']);
    }

    // UPDATE Keluar Masuk Barang
    public function update($id = null)
    {
        $data = $this->request->getRawInput();
        if (!$this->keluarmasukbarangModel->update($id, $data)) {
            return $this->failNotFound('Data tidak ditemukan untuk diupdate');
        }
        return $this->respond($data);
    }

    // DELETE Keluar Masuk Barang (Soft Delete)
    public function softDelete($id = null)
    {
        $data = $this->keluarmasukbarangModel->find($id);

        if (!$data) {
            return $this->failNotFound("Data keluar masuk barang tidak ditemukan");
        }

        $success = $this->keluarmasukbarangModel->delete($id);

        if (!$success) {
            return $this->failServerError("Gagal menghapus data keluar masuk barang");
        }

        return $this->respond([
            'message' => 'Data keluar masuk barang berhasil dihapus (soft delete)',
            'id_keluarmasukbarang' => $id
        ], 200);
    }
}
