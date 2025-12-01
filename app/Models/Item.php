<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    //
     protected $primaryKey = 'id_item';

     //not auto incrementing 
     //public $incrementing = false;

     public function category()
     {
        return $this->belongsTo(Category::class, 'id_category', 'id_category');
     }

}  
