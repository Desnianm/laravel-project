<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{


    public function profil()
    {
        $data = [
            'nama' => 'Desnian Danis Maulana',
            'kelas' => '11 PPLG 2',
            'absen' => '11',
            'jurusan' => 'PPLG',
            'sekolah' => 'SMK Bisa Hebat'
        ];
        return view('profil', ['title' => "Profile"],  $data);
    }
}
