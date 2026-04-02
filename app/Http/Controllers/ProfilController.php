<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    function index(){
        $page = "Profil";
        return view('profil', ['page' => $page]);
    }
}
