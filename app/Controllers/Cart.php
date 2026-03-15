<?php

namespace App\Controllers;
use CodeIgniter\Controller;

class Cart extends Controller
{
    public function add()
    {
        $session = session();

        $id = $this->request->getPost('ID');
        $nama = $this->request->getPost('nama_barang');
        $harga = $this->request->getPost('harga');
        $img = $this->request->getPost('img');
        $qty = (int) $this->request->getPost('qty');

        $cart = $session->get('cart') ?? [];

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = [
                'ID' => $id,
                'nama_barang' => $nama,
                'harga' => $harga,
                'img' => $img,
                'qty' => $qty,
            ];
        }

        $session->set('cart', $cart);
        return redirect()->to(base_url('cart'));
    }

    public function index()
    {
        $session = session();
        $cart = $session->get('cart') ?? [];

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['harga'] * $item['qty'];
        }

        $diskon = $this->hitungDiskon($subtotal);

        $total = $subtotal - $diskon;

        $data = [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total' => $total,
            'ongkir' => 0  
        ];

        return view('layout/header')
        . view('cart/index', $data);
    }

    public function remove($id)
    {
        $session = session();
        $cart = $session->get('cart') ?? [];

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        $session->set('cart', $cart);
        return redirect()->to(base_url('cart'));
    }

    private function hitungDiskon($subtotal)
    {
        if ($subtotal >= 300000) {
            return 8000;
        } elseif ($subtotal >= 200000) {
            return 4000;
        } elseif ($subtotal >= 50000) {
            return 2000;
        }

        return 0;
    }

    public function updateQty()
    {
        $id = $this->request->getPost('ID');
        $action = $this->request->getPost('qty_action');

        $cart = session()->get('cart') ?? [];

        if (isset($cart[$id])) {
            if ($action == 'plus') {
                $cart[$id]['qty'] += 1;
            } elseif ($action == 'minus' && $cart[$id]['qty'] > 1) {
                $cart[$id]['qty'] -= 1;
            }
        }

        session()->set('cart', $cart);

        return redirect()->to(base_url('cart'));
    }

    
}
