<?php

namespace App\Models;
use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'ID';
    protected $allowedFields = ['nama_barang', 'harga', 'img', 'kategori', 'deskripsi', 'stok'];
}
