<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KontakController extends Controller
{
    function index(){
        $page = "Kontak";
        return view('kontak', ['page' => $page]);
    }
}
