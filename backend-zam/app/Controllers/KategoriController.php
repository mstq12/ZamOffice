<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use CodeIgniter\RESTful\ResourceController;

class KategoriController extends ResourceController
{
    protected $modelName = 'App\\Models\\KategoriModel';
    protected $format    = 'json';


    // ✅ Ambil semua kategori (yang belum soft delete)
    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('kategori');
        $builder->select('id_kategori, nama_kategori, created_at, updated_at');
        $builder->where('deleted_at', null);

        $query = $builder->get();
        $data = $query->getResult();

        return $this->response->setJSON($data);
    }
    
    

    public function show($id = null)
    {
        $data = $this->model->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('Data absensi tidak ditemukan.');
    }

    // public function absen()
    // {
    //     date_default_timezone_set('Asia/Jakarta'); // Set zona waktu WIB

    //     $json = $this->request->getJSON();
    //     $idKaryawan = $json->id_karyawan ?? null;
    //     $tanggal = date('Y-m-d');
    //     $jamSekarang = date('H:i:s');

    //     if (!$idKaryawan) {
    //         return $this->respond(['message' => 'ID Karyawan wajib diisi'], 400);
    //     }

    //     // Cek data absensi hari ini
    //     $existing = $this->model
    //         ->where('id_karyawan', $idKaryawan)
    //         ->where('tanggal', $tanggal)
    //         ->first();

    //     if (!$existing) {
    //         return $this->respond(['message' => 'Data absensi hari ini belum dibuat'], 404);
    //     }

    //     if ($existing['jam_masuk'] === "00:00:00") {
    //         // Jika jam_masuk masih kosong -> update jam_masuk
    //         $this->model->update($existing['id_absensi'], ['jam_masuk' => $jamSekarang]);
    //         return $this->respond(['message' => 'Absen Masuk Berhasil'], 200);
    //     }

    //     if ($existing['jam_masuk'] !== "00:00:00" && $existing['jam_pulang'] === "00:00:00") {
    //         // Jika jam_masuk sudah ada, tapi jam_pulang kosong -> update jam_pulang
    //         $this->model->update($existing['id_absensi'], ['jam_pulang' => $jamSekarang]);
    //         return $this->respond(['message' => 'Absen Pulang Berhasil'], 200);
    //     }

    //     // Kalau sudah absen masuk dan absen pulang
    //     return $this->respond(['message' => 'Absen Hari Ini Sudah Lengkap'], 409);
    // }


    // AbsensiController.php
    // public function getTodayAbsensi()
    // {
    //     $id_karyawan = $this->request->getGet('id_karyawan');
    //     $tanggal = $this->request->getGet('tanggal');

    //     if (!$id_karyawan || !$tanggal) {
    //         return $this->respond([
    //             'status' => 'error',
    //             'message' => 'ID Karyawan dan tanggal wajib diisi.'
    //         ], 400);
    //     }

    //     $absensiToday = $this->model
    //         ->where('id_karyawan', $id_karyawan)
    //         ->where('tanggal', $tanggal)
    //         ->where('deleted_at', null) // Tambahkan ini untuk abaikan yang sudah dihapus
    //         ->first();

    //     if (!$absensiToday) {
    //         return $this->respond(null); // kalau tidak ada absensi, kirim null
    //     }

    //     return $this->respond($absensiToday);

    // }


    public function create()
    {
        $json = $this->request->getJSON();
        
        if (!$json || !isset($json->nama_kategori)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Nama kategori wajib diisi.'
            ], 400);
        }

        $namaKategori = trim($json->nama_kategori);

        if (empty($namaKategori)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Nama kategori tidak boleh kosong.'
            ], 400);
        }

        // Cek duplikasi
        $existingKategori = $this->model->where('nama_kategori', $namaKategori)->first();
        if ($existingKategori) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Nama kategori sudah terdaftar.'
            ], 400);
        }

        // Insert
        if (!$this->model->insert(['nama_kategori' => $namaKategori])) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Gagal menambahkan kategori.'
            ], 500);
        }

        // Ambil data kategori yang baru ditambahkan
        $newKategori = $this->model->where('id_kategori', $this->model->insertID())->first();

        return $this->respond([
            'status' => 'success',
            'message' => 'Kategori berhasil ditambahkan.',
            'data' => $newKategori
        ], 201);
    }

    
    public function update($id = null)
    {
        $json = $this->request->getJSON();

        if (!$json || !isset($json->nama_kategori)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Nama kategori wajib diisi.'
            ], 400);
        }

        $namaKategori = trim($json->nama_kategori);

        if (empty($namaKategori)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Nama kategori tidak boleh kosong.'
            ], 400);
        }

        // Cek apakah data kategori dengan ID itu ada
        $kategori = $this->model->find($id);
        if (!$kategori) {
            return $this->respond([
                'status' => 'error',
                'message' => "Kategori dengan ID $id tidak ditemukan."
            ], 404);
        }

        // Update
        if (!$this->model->update($id, ['nama_kategori' => $namaKategori])) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Gagal memperbarui kategori.'
            ], 500);
        }

        return $this->respond([
            'status' => 'success',
            'message' => 'Kategori berhasil diperbarui.'
        ], 200);
    }
    
    public function delete($id = null)
    {
        // Cek dulu apakah data ada
        $data = $this->model->find($id);
        if (!$data) {
            return $this->failNotFound("Data kategori dengan ID $id tidak ditemukan.");
        }
    
        // Hapus data (soft delete)
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['message' => 'Data kategori berhasil dihapus.']);
        }
    
        return $this->failServerError('Gagal menghapus data kategori.');
    }
}
