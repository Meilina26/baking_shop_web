<?php

namespace App\Controllers;
use App\Models\ProdukModel;

class Produk extends BaseController
{
    public function index()
    {
        $produkModel = new ProdukModel();
        $data['produk'] = $produkModel->findAll();

        return view('layout/header')
             . view('produk/index', $data)
             . view('layout/footer');
    }

    public function detail($id)
    {
        $produkModel = new ProdukModel();
        $produk = $produkModel->find($id);

        if (!$produk) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Produk tidak ditemukan");
        }

        $data['produk'] = $produk;

        return view('layout/header')
             . view('produk/detail', $data)
             . view('layout/footer');
    }
    public function search()
    {
        $keyword = $this->request->getGet('keyword');

        $produkModel = new ProdukModel();

        $data['produk'] = $produkModel
            ->like('nama', $keyword)
            ->findAll();

        return view('layout/header')
            . view('produk/index', $data)
            . view('layout/footer');
    }


}
