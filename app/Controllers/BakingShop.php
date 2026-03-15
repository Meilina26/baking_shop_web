<?php

namespace App\Controllers;

class BakingShop extends BaseController
{
    public function index()
    {
        return view('baking_shop/home');
    }

    public function produk()
    {
        return view('baking_shop/produk');
    }

    public function cart()
    {
        $session = session();
        return view('cart/index', [
            'cart' => $session->get('cart') ?? []
        ]);
    }

    public function addCart()
    {
        $session = session();

        $ID   = $this->request->getPost('ID');
        $qty  = (int) $this->request->getPost('qty');

        $cart = $session->get('cart') ?? [];

        if (isset($cart[$ID])) {
            $cart[$ID]['qty'] += $qty;
        } else {
            $cart[$ID] = [
                'ID'          => $ID,
                'nama_barang' => $this->request->getPost('nama_barang'),
                'harga'       => $this->request->getPost('harga'),
                'img'         => $this->request->getPost('img'),
                'qty'         => $qty
            ];
        }

        $session->set('cart', $cart);
        return redirect()->to('/cart');
    }

    public function removeCart($id)
    {
        $session = session();
        $cart = $session->get('cart') ?? [];
        unset($cart[$id]);
        $session->set('cart', $cart);

        return redirect()->to('/cart');
    }
}
