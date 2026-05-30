<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get("/about", function(){
    return view('about.index', ["home"=>"Go Back Home", "href"=>"../"]);
});
Route::get("/items", function(){
    $titles=[
        ["name"=>"Prakash", "age"=>23, "id"=>1],
        ["name"=>"Ram", "age"=>30, "id"=>2],
        ["name"=>"Shyam", "age"=>50, "id"=>3]
    ];
    return view("users.names", ["titles"=>$titles]);
});
Route::get("/items/{id}", function($id){
    $titles=[
        ["name"=>"Prakash", "age"=>23, "id"=>1],
        ["name"=>"Ram", "age"=>30, "id"=>2],
        ["name"=>"Shyam", "age"=>45, "id"=>3]
    ];
    $i=0;
    while($i<3){
        if($titles[$i]['id']==$id) break;
        $i++;
    }
    return view("users.user", ["name"=>$titles[$i]]);
});