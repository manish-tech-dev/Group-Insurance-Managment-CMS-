<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class CompanyInsurancePlanDetail extends Model
{
    use HasFactory , SoftDeletes;
    protected $table = 'company_insurance_plan_details';
    protected $fillable = ['company_id', 'insurer_id', 'premium_amount', 'policy_number', 'float_balance', 'start_date', 'end_date', 'tpa_id', 'policy_type'];

    function insurer()
    {
       return $this->belongsTo(Insurer::class,'insurer_id','id');
    }

    function tpa()
    {
       return $this->belongsTo(TpaDetails::class,'tpa_id','id');
    }
}
