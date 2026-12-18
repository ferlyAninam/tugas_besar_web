<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Tentang extends BaseController
{
    public function index()
    {
     $data=[
        'title' =>'Tentang',
        'nama' =>'Ferly Aninam',
        'npm' =>'202511097',
        'prodi' =>'Teknik Informatika',
        'semester' => '3',
        'matakuliah' => 'Pemograman Web II'
     ];
        return view('tentang/index',$data);   //
    }
}
