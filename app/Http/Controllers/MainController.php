<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CompanyDetail;
use App\Http\Controllers\EmployeeDetailController;
use App\Http\Controllers\CompanyController;
use App\Models\EmployeeDetail;
use App\Models\RaiseRequest;
use App\Models\User;
use Illuminate\Support\Facades\Session;
class MainController extends Controller
{

    public function dashboard()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        // to redirect to change password page if is_temp_password is true
        $is_temp_password = Session::get('is_temp_password');
        if($is_temp_password){
            return redirect()->route('change.password');
        }
        
        $role = Auth::user()->role->name; 
        if($role == 'broker'){
            return view('broker.dashboard');
        }
        if($role == 'organization'){
            $companyDetails = CompanyDetail::with('user')
            ->with('insurancePlan')
            ->with('industryType')
            ->withCount('employeeDetail')
            ->where('user_id', Auth::user()->id)->first(); 
            $companyId = $companyDetails->id;
            $approvedRequestsCount = RaiseRequest::where('company_id', $companyId)->where('status', 'approved')->count();
            return view('organization.dashboard', compact('companyDetails', 'companyId', 'approvedRequestsCount'));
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
            $companyDetails = CompanyDetail::with('user')
            ->with('insurancePlan')
            ->with('industryType')
            ->withCount('employeeDetail')
            ->where('id', $companyId)
            ->first(); 
            $approvedRequestsCount = RaiseRequest::where('company_id', $companyId)->where('status', 'approved')->count();
            return view('organization.dashboard', compact('companyDetails', 'companyId', 'approvedRequestsCount'));
        }
        return abort(403, 'Unauthorized');
    }

    public function generateOtp(Request $request)
    {
        $request->validate([
            'inputLogin'    => 'required|string',
        ]);
        $mobileNumber = $request->inputLogin;
        $user = User::Where('contact_no', $request->inputLogin)->first();
        if(!$user){
            return response()->json(['message' => 'User not found'], 404);
        }
        $username   = config('constant.sms_api_credentials.username');
        $password   = config('constant.sms_api_credentials.password');
        $url        = config('constant.sms_api_credentials.api_url');
        $message    = config('constant.sms_api_credentials.message');

        $length = 4;    
        $otp = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,2).substr(str_shuffle('0123456789'),1,$length);
        $numbers = "91" . ltrim($mobileNumber, '0'); // remove leading zero if any
        $message = str_replace('{{otp}}', $otp, $message);
        $appType = getenv('APP_ENV');
		if($appType == 'production') {
            $data = "method=SendMessage&send_to=".$numbers."&msg=".$message."&msg_type=TEXT&loginid=".$username."&auth_scheme=plain&password=".$password."&v=1.1&format=text";
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $result = curl_exec($ch); // This is the result from the API
            curl_close($ch);
            if($result === false){
                $status = 0;
                $altMessage = 'SMS sending failed: ' . curl_error($ch);
            }else{
                $status = 1;
                $altMessage = 'Message Sent';
            }
        }else{
            $status = 1;
            $altMessage = 'Message Sent';
        }
        Session::put('user-mobile', $user->contact_no);
		Session::put('user-otp', $otp);
        Session::put('user-otp-expiry', now()->addMinutes(5));

        return response()->json([
            'status' => $status ?? 0,
            'message' => $altMessage,
            'otp' => $otp,
            'appType' => $appType
        ], 200);

    }
}
