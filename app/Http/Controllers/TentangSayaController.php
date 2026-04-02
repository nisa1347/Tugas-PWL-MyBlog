<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TentangSayaController extends Controller
{
    function index(){
        $page = "TentangSaya";
        return view('tentangsaya', ['page' => $page]);
    }
}
