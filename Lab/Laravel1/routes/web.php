<?php

use App\Http\Controllers\BlogContrller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use PhpParser\Node\Expr\Cast\String_; 
use PhpParser\Node\Stmt\Return_;

Route::get('/', function () {
    return view('welcome');
});


route::prefix('/blog')->name('blog.')->controller(BlogContrller::class) ->group(function () {
    Route::get('/','index')->name('index');


    Route::get('/{slug}-{id}','show')->where([
        'id' => '[0-9]',
        'slug' => '[a-z0-9\-]+'
    ])->name('show');


});    
