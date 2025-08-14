<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    $result =DB ::table("catogory")->get();
    
    return view('welcome',["catogories"=>$result]);
});



Route::get('/product', function () {
    $result = DB::table("product")->get();
    return view("product", ["product" => $result]);
});



Route::get('/product/{catid}', function ($catid) {
    $result=DB::table("product")->where("Catogory_id",$catid)->get();
    return view("product",["product"=>$result]);
});
