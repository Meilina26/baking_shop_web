<?php

namespace App\Controllers;

use App\Models\AdminModel;

class AdminAuth extends BaseController
{
    public function login()
    {
        return view('admin/login');
    }

    public function doLogin()
    {
        $nama = trim($this->request->getPost('nama_admin'));
        $password = trim($this->request->getPost('password_admin'));

        $adminModel = new AdminModel();
        $admin = $adminModel->where('nama_admin', $nama)->first();

        if (!$admin) {
            return redirect()->back()->with('error', 'Nama admin tidak ditemukan');
        }

        // ➤ Karena password PLAIN TEXT
        if ($password !== $admin['password_admin']) {
            return redirect()->back()->with('error', 'Password salah');
        }

        session()->set([
            'admin_login' => true,
            'admin_id'    => $admin['id_admin'],
            'admin_nama'  => $admin['nama_admin']
        ]);

        return redirect()->to('/admin');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}
