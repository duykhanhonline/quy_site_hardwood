<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    //

    public function index (Request $request){

    	$id = $request->input("id");
    	$edit = $id == null ? false:true;
    	$service =[];
    	$current = null;
        $images = [];
    	if($id == null){
    		$service = \App\Models\Services::where('status',1)->get();
    	}else{

    		$current  = \App\Models\Services::find($id);
            $images = \App\Models\MyImage::where("service_id",$id)->get();
    	}
    		return view("admin.index",[
    			'service'=>$service,
    			'current'=>$current,
    			'edit'=>$edit,
                'images'=>$images
    	
    	
    	]);
    }

    public function service_update(Request $request){

    	$type = $request->input("type");
        $id = $request->input("id");
    	if($type == "service"){


			
			$short_text = $request->input("short_text");
			$title = $request->input("title");
			$s_status = $request->input("status") == null ? 0:1;

			$current  = \App\Models\Services::find($id);

			$current->title = $title;
			$current->short_text = $short_text;
			$current->status = $s_status;
			$current->save();

			return redirect('/service-edit?id=' . $id);
    	}

    	if($type == "image_upload"){
    		$count = 1;
    		foreach($request->file('m_images') as $image)
            {
                $image_type =$image->getClientOriginalExtension();
                $name = $image_type;
                $filename = time() . $count . "." . $name;
                $image_small = null;
                if(strtolower($image_type) == "jpg"){

                	$image_small = imagecreatefromjpeg($image);
                	$imgResized = imagescale($image_small , 600,-1);
                	imagejpeg($imgResized, public_path().'/image_upload/small/' . $filename ); //f
                }else if(strtolower($image_type) == "png"){
                	$image_small = imagecreatefrompng($image);
                	$imgResized = imagescale($image_small , 600,-1);
                	imagepng($imgResized, public_path().'/image_upload/small/' . $filename); //for png
                	
                }
                $count++;

                $image->move(public_path().'/image_upload/full/', $filename);  
                $data[] = $name;  
                \DB::table('my_images')->insert([
                            'path' => $filename,
                            'status'=>1,
                            'service_id'=>$id,
                            "text1"=>"",
                            "text2"=>""
                ]);
            }
            return redirect('/service-edit?id=' . $id);

    	}
    	
    }

    public function image_delete(Request $request){

        $id = $request->input("id");
        $status = $request->input("status");
        if($status == "true"){

            \DB::table('my_images')->where('id',$id)->delete();
            $path = $request->input("path");
            unlink(public_path() . "/image_upload/full/" . $path);
            unlink(public_path() . "/image_upload/small/" . $path);
        }   

    }
}
