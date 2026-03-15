<?php

namespace App\Controllers;
use App\Models\ProdukModel;

class Produk extends BaseController
{
    public function index()
{
    $produkModel = new ProdukModel();
    $allProduk = $produkModel->findAll();

    // Bagi produk menjadi 4 baris, masing-masing 4 item
   $rows = array_chunk($allProduk, 8); // 8 produk per baris
$data['rows'] = $rows;


    return view('layout/header')
         . view('produk/index', $data)
         . view('layout/footer');
}



    public function detail($ID)
    {
        $produkModel = new ProdukModel();
        $barang = $produkModel->find($ID);

        if (!$barang) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Produk tidak ditemukan");
        }

        if (!empty($barang['img'])) {
            $gambar = explode(',', $barang['img']);
        } else {
            $gambar = []; // jika tidak ada gambar
        }

        $data['barang'] = $barang;
        $data['gambar'] = $gambar;

        return view('produk/detail', $data);
             
    }

    public function search()
    {
    $keyword = $this->request->getGet('keyword');

    $produkModel = new ProdukModel();

    // Ambil produk hasil pencarian
    $hasil = $produkModel
        ->like('nama_barang', $keyword)
        ->findAll();

    // BUAT DALAM BENTUK $rows (SAMA DENGAN INDEX)
    $rows = array_chunk($hasil, 8);

    $data['rows'] = $rows;
    $data['keyword'] = $keyword;

    return view('layout/header')
        . view('produk/index', $data)
        . view('layout/footer');
    }
    public function searchAjax()
    {
        $keyword = $this->request->getGet('keyword');

        $produkModel = new ProdukModel();

        $hasil = $produkModel
            ->like('nama_barang', $keyword)
            ->findAll();

        $rows = array_chunk($hasil, 8);

        $data['rows'] = $rows;

        return view('produk/list', $data);
    }



}
