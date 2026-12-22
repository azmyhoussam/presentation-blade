<?php

use Illuminate\Support\Facades\Route\Request;


Route::get('/hello',function () {
    return view('layout2' , [
        'students' => [
            ['name' => 'houssam' , 'note' => 18],
            ['name' => 'Youssef' , 'note' => 8],
            ['name' => 'hajar' , 'note' => 12],
        ]
    ]);
});