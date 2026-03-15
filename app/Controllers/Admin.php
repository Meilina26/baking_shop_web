<?php


namespace App\Controllers;
use App\Models\UserModel;
use App\Models\ProdukModel;
use App\Models\OrderModel;

class Admin extends BaseController
{
    public function dashboard()
{
    $db = \Config\Database::connect();

    $data = [
        'totalUsers'   => $db->table('users')->countAll(),
        'totalProduk'  => $db->table('barang')->countAll(),
        'totalOrder'   => $db->table('orders')->countAll(),
        'totalPayment' => $db->table('orders')->countAll(),
    ];
    return view('admin/layout', [
    'activeMenu' => 'dashboard',
    'content' => view('admin/dashboard', $data)
]);
}

public function index()
{
    $db = \Config\Database::connect();

    // Hitung Users
    $users = $db->table('user')->countAllResults();

    // Hitung Product
    $product = $db->table('barang')->countAllResults();

    // Hitung Orders
    $orders = $db->table('order')->countAllResults();

    // Hitung Payment
    $payment = $db->table('payment')->countAllResults();

    $data = [
        'total_users'  => $users,
        'total_product' => $product,
        'total_orders' => $orders,
        'total_payment' => $payment
    ];

    return view('admin/dashboard', $data);
}


public function daftarUser()
{
    $data['activeMenu'] = 'daftarUser';
    $userModel = new \App\Models\UserModel();
    $data['users'] = $userModel->findAll();
    
    $data['content'] = view('admin/daftarUser', $data);
    return view('admin/layout', [
    'activeMenu' => 'daftarUser',
    'content' => view('admin/daftarUser')
]);

}

public function editUser($id)
{
    $userModel = new \App\Models\UserModel();

    $data['user'] = $userModel->find($id);
    $data['activeMenu'] = 'daftarUser';

    return view('admin/editUser', $data);
}

public function updateUser($id)
{
    $userModel = new UserModel();

    $data = [
        'username' => $this->request->getPost('username'),
        'email'    => $this->request->getPost('email'),
        'no_hp'    => $this->request->getPost('no_hp'),
        'user_status' => $this->request->getPost('user_status'),
        'bio'      => $this->request->getPost('bio')
    ];

    $userModel->update($id, $data);

    return redirect()->to(base_url('admin/daftarUser'))
                     ->with('success', 'User berhasil diperbarui!');
}


public function deleteUser($id)
{
    $userModel = new \App\Models\UserModel();
    $userModel->delete($id);

    return redirect()->to(base_url('admin/daftarUser'))->with('success', 'User berhasil dihapus');
}


   public function daftarBarang()
{
    $produkModel = new \App\Models\ProdukModel();
    $data = [
        'activeMenu' => 'daftarBarang',
        'produk'     => $produkModel->findAll()
    ];

    return view('admin/layout', [
        'activeMenu' => 'daftarBarang',
        'content'    => view('admin/daftarBarang', $data)
    ]);
}


// Edit barang
public function editBarang($ID)
{
    $model = new ProdukModel();

    return view('admin/editBarang', [
        'produk' => $model->find($ID)
    ]);
}

public function updateBarang($ID)
{
    $model = new ProdukModel();

    $data = [
        'nama_barang' => $this->request->getPost('nama_barang'),
        'harga'       => $this->request->getPost('harga'),
        'img'         => $this->request->getPost('img'),
        'kategori'    => $this->request->getPost('kategori'),
        'deskripsi'   => $this->request->getPost('deskripsi'),
    ];

    $model->update($ID, $data);

    return redirect()->to('/admin/daftarBarang')
    -> with('success', 'Data berhasil diubah');
}

public function hapusBarang($id)
{
    $produkModel = new ProdukModel();
    $produkModel->delete($id);
    return redirect()->to(base_url('admin/daftarBarang'));
}

public function order()
{
    $db = db_connect(); 

    $orders = $db->table('orders')
        ->select('id, first_name, status, tanggal')
        ->orderBy('id', 'DESC')
        ->get()
        ->getResultArray();

    $data = [
        'orders' => $orders
    ];

    return view('admin/layout', [
        'activeMenu' => 'order',
        'content'    => view('admin/order', $data)
    ]);
}
public function hapusOrder($id)
{
    $db = \Config\Database::connect();

    $db->table('orders')->where('id', $id)->delete();

    return redirect()->to(base_url('admin/order'))
                     ->with('success', 'Order berhasil dihapus');
}



public function tambahBarang()
{
    return view('admin/tambahBarang');
}

public function simpanBarang()
{
    $barangModel = new ProdukModel();

    $barangModel->save([
        'nama_barang' => $this->request->getPost('nama_barang'),
        'harga'       => $this->request->getPost('harga'),
        'img'         => $this->request->getPost('img'),
        'kategori'    => $this->request->getPost('kategori'),
        'deskripsi'   => $this->request->getPost('deskripsi'),
    ]);

    return redirect()->to(base_url('admin/daftarBarang'));
}

public function transaksi()
{
    $db = db_connect(); 

    $data['orders'] = $db->table('orders')
        ->orderBy('id', 'DESC')
        ->get()
        ->getResultArray();

    return view('admin/layout', [
        'activeMenu' => 'transaksi',
        'content'    => view('admin/transaksi', $data)
    ]);
}

public function updateStatus()
{
    $orderModel = new \App\Models\OrderModel();

    $orderId = $this->request->getPost('order_id');
    $status  = $this->request->getPost('status');

    $orderModel->update($orderId, [
        'status' => $status
    ]);

    return redirect()->back();
}


}