<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\City;
use App\Models\State;

class MasterPincode extends Model
{
    use HasFactory;
    protected $table = 'master_pincode';

    function city()
    {
       return $this->belongsTo(City::class,'city_id','id');
    }
}
