<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class MenuController extends Controller
{
    private $user;

    public function __construct()
    {
       $this->user = new User();
    }

    public function home () {
        return view('home');
    }

    public function about() {
        return view('about');
    }

    public function userList () {
        $data = $this->user->all();

        return view('list_user', compact('data'));

    }

    public function userDetail($id) {
        $data = $this->user->find($id);
        $nama = $data->nama;
        $umur = $data->umur;
        $kota = $data->kota;

        return view('user_detail', compact('nama', 'umur', 'kota'));
    }
}
