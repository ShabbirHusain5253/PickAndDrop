<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public function deletePackages()
    {
        return $this->hasMany(Package::class,'product_id');
    }


}
