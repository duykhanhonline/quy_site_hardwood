<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('home');
});*/


Route::get('/text', function () {

	$text = \App\Models\FullTextModel::find(1);
    //return view('pages/');
    return View::make('home',[
    	'text1'=>$text
    ]);
});


Route::get('/', [HomeController::class, 'home']);

Route::get('/contact', [HomeController::class, 'contact']);

Route::get('/service', [HomeController::class, 'service']);


Route::get('/service-edit', [AdminController::class, 'index']);

Route::post('/service-update', [AdminController::class, 'service_update']);

Route::get("/image-delete-me",[AdminController::class,'image_delete']);
