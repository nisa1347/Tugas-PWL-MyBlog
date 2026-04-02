<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SkillController extends Controller
{
    function index(){
        $page = "Skill";
        return view('skill', ['page' => $page]);
    }
}
