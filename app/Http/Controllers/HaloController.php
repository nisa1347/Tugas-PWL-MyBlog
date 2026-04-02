<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HaloController extends Controller
{
    function index(){
        $nama = "Halo";
        return view('halo');
    }
}
