<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\EmployeeDetail;
class RaiseRequest extends Model
{
    use HasFactory;

    protected $table = 'raised_request_details';

    protected $fillable = ['company_id', 'employee_id', 'user_id', 'existing_data', 'new_data', 'request_type', 'user_type', 'status', 'member_id', 'created_by'];

    public function employeeDetail(){
        return $this->belongsTo(EmployeeDetail::class, 'user_id' , 'user_id');
    }

    public function employeeMemberDetail(){
        return $this->belongsTo(EmployeeMemberDetail::class, 'member_id' , 'id');
    }
}
