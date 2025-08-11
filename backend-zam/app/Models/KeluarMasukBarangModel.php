<?php

namespace App\Models;

use CodeIgniter\Model;

class KeluarMasukBarangModel extends Model
{
    protected $table            = 'keluarmasukbarang'; // Tabel yang digunakan
    protected $primaryKey       = 'id_keluarmasukbarang';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true; // Menandakan bahwa soft delete digunakan
    protected $protectFields    = true;

    // Daftar kolom yang boleh diisi
    protected $allowedFields    = [
        'tanggal', 'jam', 'id_transaksi', 'id_barang', 
        'stok_awal', 'stok_masuk', 'stok_keluar', 'stok_akhir', 'id_karyawan', 'deleted_at'
    ];

    // Fungsi untuk mendapatkan semua data keluar masuk barang dengan relasi
    public function getAllWithRelations()
    {
        return $this->select('keluarmasukbarang.*, barang.nama_barang, karyawan.nama_karyawan')
            ->join('barang', 'barang.id_barang = keluarmasukbarang.id_barang', 'left')
            ->join('karyawan', 'karyawan.id_karyawan = keluarmasukbarang.id_karyawan', 'left')
            ->where('keluarmasukbarang.deleted_at IS NULL') // Filter soft delete
            ->findAll();
    }

    // Fungsi untuk mengambil data keluar masuk barang berdasarkan id_karyawan (kasir)
    public function getByKasir($id_karyawan)
    {
        return $this->select('keluarmasukbarang.*, barang.nama_barang, karyawan.nama_karyawan')
            ->join('barang', 'barang.id_barang = keluarmasukbarang.id_barang', 'left')
            ->join('karyawan', 'karyawan.id_karyawan = keluarmasukbarang.id_karyawan', 'left')
            ->where('keluarmasukbarang.deleted_at IS NULL') // Filter soft delete
            ->where('keluarmasukbarang.id_karyawan', $id_karyawan)
            ->findAll();
    }

    // Fungsi untuk menghitung kode transaksi untuk keluar masuk barang
    public function generateKodeTransaksi($tanggal)
    {
        $formattedDate = date('dmY', strtotime($tanggal));
    
        $builder = $this->builder();
        $builder->select('MAX(CAST(SUBSTRING(id_transaksi, 9, 3) AS UNSIGNED)) AS max_number')
                ->where('tanggal', $tanggal)
                ->where('LEFT(id_transaksi, 8)', $formattedDate); // Tambahkan filter berdasarkan tanggal
    
        $result = $builder->get()->getRow();
    
        $maxNumber = $result->max_number ?? 0;
        $newNumber = $maxNumber + 1;
    
        $countFormatted = str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    
        return $formattedDate . $countFormatted;
    }

    // Fungsi untuk menambahkan data keluar masuk barang
    public function addData($data)
    {
        // Menambahkan stok akhir berdasarkan stok awal, masuk, dan keluar
        $stokAkhir = $data['stok_awal'] + $data['masuk'] - $data['keluar'];

        $data['stok_akhir'] = $stokAkhir;
        
        return $this->insert($data);
    }

    // Fungsi untuk mengambil transaksi berdasarkan id_barang
    public function getByBarang($id_barang)
    {
        return $this->select('keluarmasukbarang.*, barang.nama_barang')
            ->join('barang', 'barang.id_barang = keluarmasukbarang.id_barang', 'left')
            ->where('keluarmasukbarang.id_barang', $id_barang)
            ->where('keluarmasukbarang.deleted_at IS NULL')
            ->findAll();
    }

    // Override untuk menggunakan waktu dalam timestamp
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validasi dan peraturan lainnya jika diperlukan
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
