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

    public function order()
    {
        return view('baking_shop/order');
    }

    public function cart()
    {
        return view('baking_shop/cart');
    }
}
