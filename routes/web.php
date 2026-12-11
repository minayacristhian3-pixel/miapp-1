<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/masterurl', function () {
    return view('master');
});

Route::get('/hoja2', function () {
    return view('test/test');
});

Route::get('/dashboardurl', function () {
    return view('dashboard');
})->name('dashboardinterno');

Route::get('/nosotrosurl', function () {
    return view('nosotros');
})->name('nosotrosinterno');

Route::get('/carrerasurl', function () {
    return view('carreras');
})->name('carrerasinterno');

// Route::get ('/crud', function () {
//     $age = 20;
//     $data = [
//         'name' => 'John Doe',
//         'age' => $age,
//     ];
//     return view('crud/index', $data);
// });

Route::get ('/crudito', function () {
    $age = 20;
    $data = [
        'name' => 'John Doe',
        'age' => $age,
    ];
    return view('crud/index', $data);
})->name('nombreinternodelaruta');

