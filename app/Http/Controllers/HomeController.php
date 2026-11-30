<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //

    public function home(Request $request){
        // New Kenny Stairs & Railings homepage (resources/views/kenny/home.blade.php)
        return view('kenny.home');

        // Previous behaviour, kept for rollback:
        // return redirect('https://www.facebook.com/KENNYSTAIRSRAILINGS');
        // Older data-driven homepage (view 'home'):
        // $text = \App\Models\FullTextModel::find(1);
        // $service = \App\Models\Services::where('status',1)->get();
        // $images = \App\Models\MyImage::where('status',1)->orderByRaw(' RAND()')->take(10)->get();
        // return view('home', ['text1'=>$text->full_text, 'services'=>$service, 'my_work'=>$images]);
    }

    public function service(Request $request){
    	$id = $request->input('id');
    	$service = \App\Models\Services::find($id);
    	return view("home.service",[
    		'service'=>$service
    	]);
    }
    public function contact(Request $request){
    	$text2 = \App\Models\FullTextModel::find(2);
        $text3 = \App\Models\FullTextModel::find(3);
    	return view("home.contact",[
    		'text2'=>$text2,
    		'text3'=>$text3
    	]);
    }
}
