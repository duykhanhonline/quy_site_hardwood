<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    //

    protected $table = "my_service";


  

    public function images()
    {
        return $this->hasMany(MyImage::class,'service_id', 'id');
    }

}
