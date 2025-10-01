<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\CompanyDetail;
class EmployeeDetail extends Model
{
    use HasFactory;
    protected $table = 'employee_details';
    protected $fillable = ['company_id', 'user_id', 'employee_id', 'policy_start_date', 'policy_end_date', 'uhid', 'sum_insured', 'uploaded_file_name'];

    public function user(){
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function company(){
        return $this->belongsTo(CompanyDetail::class, 'company_id', 'id');
    }

    public function employeeMemberDetails(){
        return $this->hasMany(EmployeeMemberDetail::class, 'employee_id', 'employee_id');
    }
}
