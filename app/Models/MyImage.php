<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MyImage extends Model
{
    //
    protected $table = "my_images";


    public function service()
    {
        return $this->hasOne(Services::class,'id', 'service_id');
    }
    public function thumb_path(){


    	return '/image_upload/small/' . $this->path;
    }

    public function full_path(){

    	return '/image_upload/full/' . $this->path;
    }

}
