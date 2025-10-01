<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CompanyDetail;
use App\Http\Controllers\EmployeeDetailController;
use App\Http\Controllers\CompanyController;
use App\Models\EmployeeDetail;
class MainController extends Controller
{

    public function dashboard()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $role = Auth::user()->role->name; 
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
            $employeeDetail = new EmployeeDetailController();
            $employeeDetail = $employeeDetail->getPreviewEmployeeDetails(Auth::user()->id);
            $isShowLayout = false;
            return view('employee.dashboard', compact('employeeDetail', 'isShowLayout'));
        }
        if($role == 'hr'){
            $companyId = EmployeeDetail::where('user_id', Auth::user()->id)->where('is_hr', true)->value('company_id');
            if(!$companyId){
                abort(404, 'Company not found');
            }
            $companyDetails = CompanyDetail::with('user') ->with('insurancePlan')->with('industryType')->where('id', $companyId)->first(); 
            return view('organization.dashboard', compact('companyDetails', 'companyId'));
        }
        return abort(403, 'Unauthorized');
    }
}
