<?php

// use App\Http\Controllers\ProfiltController;
// use App\Http\Controllers\BerandaController;
use App\Http\Controllers\HaloController;
// use App\Http\Controllers\TentangSayaController;
// use App\Http\Controllers\PortofolioController;
// use App\Http\Controllers\SkillController;
// use App\Http\Controllers\KontakController;
use Illuminate\Support\Facades\Route;


// Route::get('/halo', [HaloController::class, 'index'])->name('halo');
// Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
// Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
// Route::get('/tentangsaya', [TentangSayaController::class, 'index'])->name('tentangsaya');
// Route::get('/portofolio', [PortofolioController::class, 'index'])->name('portofolio');
// Route::get('/skill', [SkillController::class, 'index'])->name('skill');
// Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

Route::get('/', function () {
    // return view('layouts.template');
    return redirect('/beranda');
});

Route::get('/beranda', function () {
    return view('pages.beranda');
});

Route::get('/profil', function () {
    return view('pages.profil');
});

Route::get('/tentangkami', function () {
    return view('pages.tentangkami');
});

Route::get('/produkkami', function () {
    return view('pages.produkkami');
});



// Route::get('/sintaks', function () {
//     $nama = 'Anisa Luthfiah';
//     $alamat = 'cianjur';

//     //array
//     // return view('sintaks', ['nama'=>$nama, 'alamat'=>$alamat]);

//     //compact $ with()
//     $idUser = '1001';
//     $nilai = 75;
//     $buah = array('Apel', 'Jeruk', 'Anggur');
//     $data = compact('nama', 'alamat', 'buah', 'nilai');
//     return view('sintaks', $data)
//                 ->with('id_user', $idUser);

//     //with()
//     //return view('sintaks', )
// });

