<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class EmployeeMemberDetail extends Model
{
    use HasFactory , SoftDeletes;
    protected $table = 'employee_member_details';
    protected $fillable = ['name', 'email', 'phone', 'gender', 'dob', 'employee_id', 'relationship', 'policy_start_date', 'policy_end_date', 'uhid', 'sum_insured'];    

    public function employeeDetail()
    {
        return $this->belongsTo(EmployeeDetail::class, 'employee_id', 'employee_id');
    }
}
