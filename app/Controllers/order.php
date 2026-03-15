<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;

class Order extends BaseController
{
    protected $orderModel;
    protected $orderItemModel;

    public function __construct()
    {
        $this->orderModel     = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
    }

    public function index()
    {
        $orders = $this->orderModel
            ->where('status', 'pending')
            ->orderBy('id', 'DESC')
            ->findAll();

        foreach ($orders as &$o) {
            $o['items'] = $this->orderItemModel
                ->select('barang.nama_barang, barang.img AS gambar, barang.harga, order_item.qty')
                ->join('barang', 'barang.ID = order_item.product_id')
                ->where('order_item.order_id', $o['id'])
                ->orderBy('order_item.id', 'ASC')
                ->findAll();
            
            if (!empty($o['items'])) {
                $o['items'][0]['gambar'] = explode(',', $o['items'][0]['gambar'])[0];
                $o['items'][0]['gambar'] = trim($o['items'][0]['gambar']); 
            }
        }

        return view('layout/header')
            . view('order/index', ['orders' => $orders])
            . view('layout/footer');
    }

    public function saveOrder()
    {
        $itemsJson = $this->request->getPost('items');
        $items = json_decode($itemsJson, true);

        if (empty($items)) {
            return redirect()->back()->with('error', 'Item kosong');
        }

        $dataOrder = [
            'user_id'           => 0, 
            'total'             => $this->request->getPost('total'),
            'status'            => 'pending',
            'metode_pembayaran' => $this->request->getPost('metode_pembayaran'),
            'provinsi'          => $this->request->getPost('province'),

            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'alamat'     => $this->request->getPost('alamat'),

            'diskon' => $this->request->getPost('diskon'),
            'ongkir' => $this->request->getPost('ongkir'),
        ];

        $bukti = $this->request->getFile('bukti');
        if ($bukti && $bukti->isValid()) {
            $namaFile = $bukti->getRandomName();
            $bukti->move('uploads/bukti', $namaFile);
            $dataOrder['bukti_pembayaran'] = $namaFile;
        }

        $orderId = $this->orderModel->insert($dataOrder);

        foreach ($items as $it) {
            $this->orderItemModel->insert([
                'order_id'   => $orderId,
                'product_id' => $it['id'],
                'qty'        => $it['qty'],
            ]);
        }

        return redirect()->to('/order/detail/' . $orderId);
    }


   public function detail($orderId)
    {
        $order = $this->orderModel
            ->select('orders.*')
            ->where('orders.id', $orderId)
            ->first();

        if (!$order) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Order tidak ditemukan.");
        }

        $items = $this->orderItemModel
            ->select('barang.nama_barang, barang.harga, barang.img AS gambar, SUM(order_item.qty) as qty')
            ->join('barang', 'barang.ID = order_item.product_id')
            ->where('order_item.order_id', $orderId)
            ->groupBy('order_item.product_id')
            ->orderBy('order_item.id', 'ASC')
            ->findAll();

        foreach ($items as &$i) {
            $i['gambar'] = explode(',', $i['gambar'])[0];
            $i['gambar'] = trim($i['gambar']);
        }

        $subtotal = 0;
        foreach ($items as $i) {
            $subtotal += $i['harga'] * $i['qty'];
        }

        $ongkir = $order['ongkir'] ?? 0;
        $diskon = $order['diskon'] ?? 0;
        $total  = $subtotal + $ongkir - $diskon;

        return view('order/detail', [
            'order'    => $order,
            'items'    => $items,
            'subtotal' => $subtotal,
            'ongkir'   => $ongkir,
            'diskon'   => $diskon,
            'total'    => $total
        ]);
    }

}
