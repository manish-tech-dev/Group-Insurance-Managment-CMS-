<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CompanyDetail;
use App\Http\Controllers\EmployeeDetailController;
class MainController extends Controller
{

    public function dashboard()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $role = Auth::user()->role->name; 

        $roleViews = [
            'admin'        => 'admin.dashboard',
            'organization' => 'organization.dashboard',
            'hr'           => 'hr.dashboard',
            'employee'     => 'employee.dashboard',
        ];
        
        if($role == 'broker'){
            $companyDetails = CompanyDetail::with('user', 'industryType')->get();
            return view('broker.dashboard', compact('companyDetails'));
        }
        if($role == 'organization'){
            $companyDetails = CompanyDetail::with('user') ->with('insurancePlan')->with('industryType')->where('user_id', Auth::user()->id)->first(); 
            $companyId = $companyDetails->id;   
            return view('organization.dashboard', compact('companyDetails', 'companyId'));
        }
        if($role == 'employee'){
            $employeeDetails = new EmployeeDetailController();
            $employeeDetails = $employeeDetails->previewEmployee(Auth::user()->id);
            $employeeId = $employeeDetails->id;   
            return view('preview-employee-information', compact('employeeDetail'));
        }
        
        if(isset($roleViews[$role])){
            return view($roleViews[$role]);
        }
        
        return abort(403, 'Unauthorized');
    }
}
