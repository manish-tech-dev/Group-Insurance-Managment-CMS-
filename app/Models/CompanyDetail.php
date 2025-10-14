<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyDetail extends Model
{
    protected $table = 'company_details';
    protected $fillable = ['company_name', 'industry_type', 'employee_type', 'company_address', 'pin_code', 'company_phone', 'company_email', 'city', 'state'];
    use HasFactory , SoftDeletes;     

    function user()
    {
       return $this->belongsTo(User::class,'user_id','id');
    }

    function industryType()
    {
       return $this->belongsTo(IndustryType::class,'industry_id','id');
    }

    function insurancePlan()
    {
       return $this->belongsTo(CompanyInsurancePlanDetail::class,'insurance_plan_id','id');
    }

    function employeeDetail()
    {
       return $this->hasMany(EmployeeDetail::class, 'company_id', 'id');
    }
}
