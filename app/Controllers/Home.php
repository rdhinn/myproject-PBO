<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $def = [
            'teks' => 'List Produk dan Kategori'
        ];
        $data = [
            'title' => 'Beranda',
            'content' => view('default'),
        ];
        return view('v_home', $data);
    }
    
    function product()
    {
        return view('v_home');
    }
}