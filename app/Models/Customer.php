<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Address;
class Customer extends Model
{
    use HasFactory,Notifiable,HasApiTokens;

    public function addresses(){
        return $this->hasMany(Address::class,'customer_id','id');
    }
}
