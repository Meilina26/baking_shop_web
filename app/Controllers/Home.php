<?php

namespace App\Controllers;
use App\Models\ProdukModel;
use App\Models\UserModel;

helper('auth');

class Home extends BaseController
{
    protected $UserModel;
    public function __construct(){
            $this->UserModel = new UserModel();
        }
    public function index()
    {
        $produkModel = new ProdukModel();
        // Ambil beberapa produk untuk rekomendasi di Home (misal 4 produk pertama)
        $allProduk = $produkModel->findAll(); // ambil semua produk

        // Bagi menjadi 2 row masing-masing maksimal 10 produk
        $data['produk_row1'] = array_slice($allProduk, 0, 10);   // 10 produk pertama
        $data['produk_row2'] = array_slice($allProduk, 10, 10);  // 10 produk berikutnya

        return view('layout/header')
             . view('home/index', $data)
             . view('layout/footer');
    }
    public function profile(){
        $produkModel = new ProdukModel();

        $userId = user()->id;
        $user = $this->UserModel->find($userId);

    // Ambil semua data produk
    $allProduk = $produkModel->findAll();

    // Kelompokkan jadi 4 row
    $produk_row1 = array_slice($allProduk, 0, 4);
    $produk_row2 = array_slice($allProduk, 4, 4);
    $produk_row3 = array_slice($allProduk, 8, 4);
    $produk_row4 = array_slice($allProduk, 12, 4);

    $data = [
        'produk_row1' => $produk_row1,
        'produk_row2' => $produk_row2,
        'produk_row3' => $produk_row3,
        'produk_row4' => $produk_row4,
        'users' => $user
    ];

    return view('layout/header2', $data)
         . view('home/profile', $data)
         . view('layout/footer');
    }

    public function view_settings(){
        $userId = user()->id;
        $user = $this->UserModel->find($userId);

        $data = [
            'users' => $user
        ];

        return view('home/settings', $data);
    }

    public function updateProfile($ID)
{
    $user = $this->UserModel->find($ID);

    // VALIDASI TANPA uploaded[]
    if (!$this->validate([
        'Images' => [
            'rules' => 'if_exist|max_size[Images,10000]|is_image[Images]|mime_in[Images,image/jpg,image/jpeg,image/png]',
            'errors' => [
                'max_size' => 'Ukuran gambar terlalu besar.',
                'is_image' => 'File wajib berupa gambar.',
                'mime_in' => 'Tipe file gambar tidak sesuai.'
            ]
        ]
    ])) {
        return redirect()->back()->withInput();
    }

    $file = $this->request->getFile('Images');

    // CEK APAKAH USER UPLOAD GAMBAR BARU
    if ($file && $file->getError() != 4) {
        $images = $file->getRandomName();
        $file->move('uploads/profile', $images);

        // hapus gambar lama jika bukan default
        if ($this->request->getVar('ImagesLama') != 'default.jpg') {
            @unlink('uploads/profile/' . $this->request->getVar('ImagesLama'));
        }
    } else {
        $images = $this->request->getVar('ImagesLama');
    }

    $this->UserModel->save([
        'id'     => $ID,
        'images' => $images,
        'noHP'   => $this->request->getVar('noHP'),
        'bio'    => $this->request->getVar('bio')
    ]);

    session()->setFlashdata('pesan', 'Profile berhasil diperbarui.');
    return redirect()->to('/profile');
}}

