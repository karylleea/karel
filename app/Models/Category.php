<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    protected $fillable =['name','description'];

    protected $primaryKey = 'id_category';

    public function items()
    {
        return $this->hasMany(Product::class, 'id_category', 'id_category');
    }

}


