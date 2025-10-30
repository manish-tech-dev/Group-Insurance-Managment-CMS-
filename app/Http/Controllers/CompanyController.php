<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterPincode;
use App\Http\Requests\CompanyDetailsFormRequest;
use App\Models\CompanyDetail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Models\IndustryType;
use Illuminate\Support\Facades\Validator;
use App\Models\EmployeeDetail;
use Yajra\DataTables\Facades\DataTables;
use App\Mail\EmailToOrganizationUser;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailToAssignHrRole;
use App\Models\RaiseRequest;
class CompanyController extends Controller
{
    /**
     * Display the company form.
     */
    public function create()
    {
        $industryTypes = IndustryType::select('id', 'industry_name')->get();
        return view('create-company-account', compact('industryTypes'));
    }

    public function index()
    {
        $companyDetails = CompanyDetail::with('user')->with('industryType')->get()->orderBy('created_at', 'desc');
        return view('broker-dashboard', compact('companyDetails'));
    }

    public function getCompanyContent()
    {
        $companyDetails = CompanyDetail::with('user')
        ->with('industryType')
        ->withCount('employeeDetail')
        ->orderBy('created_at', 'desc');
        return DataTables::eloquent($companyDetails)
            ->addColumn('company_name', fn($companyDetail) => strtoupper($companyDetail->company_name) ?? '-')
            ->addColumn('industry_type', fn($companyDetail) => strtoupper($companyDetail->industryType?->industry_name) ?? '-')
            ->addColumn('employee_type', fn($companyDetail) => strtoupper($companyDetail->employee_type) ?? '-')
            ->addColumn('company_phone', fn($companyDetail) => $companyDetail->company_phone ?? '-')
            ->addColumn('company_email', fn($companyDetail) => $companyDetail->company_email ?? '-')
            ->addColumn('pin_code', fn($companyDetail) => $companyDetail->pin_code ?? '-')
            ->addColumn('action', function($companyDetail) {
                $companyId = base64_encode($companyDetail->id);
                $employeeCount = $companyDetail?->employee_detail_count ?? 0;
                $insurancePlanId = $companyDetail->insurance_plan_id 
                    ? base64_encode($companyDetail->insurance_plan_id) 
                    : null;
        
                $html = '<a href="'.route('company.preview', $companyId).'" class="action-link preview" value="'.$companyDetail->id.'"><i class="bi bi-eye"></i> Preview</a>';
                    if(!$companyDetail->insurance_plan_id){
                        $html .= '<a href="'.route('company.edit', $companyId).'" class="action-link edit" value="'.$companyDetail->id.'"><i class="bi bi-pencil"></i> Edit</a>';
                    }
        
                if ($companyDetail->insurance_plan_id) {
                    if($employeeCount <= 0){
                        $html .= '<a href="'.route('policyPlan.edit', $insurancePlanId).'" class="action-link edit" value="'.$companyDetail->id.'"><i class="bi bi-pencil"></i> Edit Plan</a>';
                    }
                    $html .= '<a href="'.route('policyPlan.preview', $insurancePlanId).'" class="action-link preview" value="'.$companyDetail->id.'"><i class="bi bi-eye"></i> View Plan</a>
                        <a href="'.route('employee.add', $companyId).'" class="action-link add" value="'.$companyDetail->id.'"><i class="bi bi-plus"></i> Add Employee</a>';
                } else {
                    $html .= '<a href="'.route('policyPlan.create', $companyId).'" class="action-link add" value="'.$companyDetail->id.'"><i class="bi bi-plus"></i> Add Plan</a>';
                }
        
                return $html;
            })
            ->rawColumns(['action'])
            ->filterColumn('company_name', function($query, $keyword) {
                $query->where('company_name', 'like', "%{$keyword}%");
            })
            ->filterColumn('industry_type', function($query, $keyword) {
                $query->whereHas('industryType', function($q) use ($keyword) {
                    $q->where('industry_name', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('employee_type', function($query, $keyword) {
                $query->where('employee_type', 'like', "%{$keyword}%");
            })
            ->filterColumn('company_email', function($query, $keyword) {
                $query->whereHas('user', function($q) use ($keyword) {
                    $q->where('email', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('company_phone', function($query, $keyword) {
                $query->whereHas('user', function($q) use ($keyword) {
                    $q->where('contact_no', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('company_phone', function($query, $keyword) {
                $query->whereHas('user', function($q) use ($keyword) {
                    $q->where('contact_no', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('pin_code', function($query, $keyword) {
                $query->where('pin_code', 'like', "%{$keyword}%");
            })
            ->make(true);
    }

    /**
     * Store a newly created company.
     */
    public function store(CompanyDetailsFormRequest $request)
    {
        $validated = $request->validated();
        $userId = $request->user_id ?? null;
        $requestId = $request->request_id ?? null;
        try{
            return DB::transaction(function () use ($validated, $userId, $requestId) {
                $user = User::find($userId) ?? new User();
                $isEmailChanged = false;
                if ($user->exists && $user->email !== $validated['company_email']) {
                    $isEmailChanged = true;
                }
                $user->name = 'organization user';
                $user->email = $validated['company_email'];
                $user->contact_no = $validated['company_phone'];
                if (!$userId) {
                    $tempPassword =  substr(str_shuffle('AaBbCc123!@#$%^&*()'), 0, 12);
                    $user->password = Hash::make($tempPassword);
                    $user->user_password = $tempPassword;
                    $user->is_temp_password = true;
                }else{
                    $tempPassword = $user->user_password;
                }
                $user->role_id = 3;
                $user->save();

                $companyDetails = CompanyDetail::find($requestId) ?? new CompanyDetail();
                $companyDetails->company_name = $validated['company_name'];
                $companyDetails->industry_id = $validated['industry_type'];
                $companyDetails->employee_type = $validated['employee_type'];
                $companyDetails->company_address = $validated['company_address'];
                $companyDetails->pin_code = $validated['pin_code'];
                $companyDetails->city = strtolower($validated['city']);
                $companyDetails->state = strtolower($validated['state']);
                $companyDetails->company_phone = $validated['company_phone'];
                $companyDetails->user_id = $companyDetails->user_id ?? $user->id;
                $emailValue = [
                    'userName' => $user->name,
                    'email' => $user->email,
                    'password' => $tempPassword,
                    'CompanyName' => $validated['company_name']
                ];
                if(!$userId){
                }

                if(!$userId || $isEmailChanged){
                    Mail::to($validated['company_email'])->send(new EmailToOrganizationUser($emailValue));
                }
                $companyDetails->save();

                $message = ($requestId) ? 'Company details updated successfully' : 'Company details saved successfully';
                return response()->json([
                    'success' => true,
                    'message' => $message,
                ]);
            });
        }catch(Exception $e){
            return response()->json([
                'success' => false,
                'message' => 'Company details not saved',
            ]);
        }
    }


    public function getCityState(Request $request)
    {
        $enteredPincode =  $request->pincode;
        $result = MasterPincode::with('city.state')
            ->where('pincode', $enteredPincode)
            ->where('status', 1)
            ->where('is_deleted', 0)
            ->first();
        if ($result) {
            $city  = $result->city->name ?? null;
            $state = $result->city->state->name ?? null;
            $response = [
                'success' => true,
                'city' => $city,
                'state' => $state,
            ];
        } else {
            $response = [
                'success' => false,
                'city' => null,
                'state' => null,
            ];
        }
        return response()->json($response);
    }

    public function edit($id)
    {
        $id = base64_decode($id, true);
        if($id===false){
            abort(404, 'Invalid company ID');
        }
        $companyDetail = CompanyDetail::with('user')->find($id);
        $companyDetail->company_email = $companyDetail->user->email;
        $industryTypes = IndustryType::select('id', 'industry_name')->get();
        return view('create-company-account', compact('companyDetail', 'industryTypes'));
    }

    public function preview($id)
    {
        $id = base64_decode($id, true);
        if($id===false){
            abort(404, 'Invalid company ID');
        }
        $companyDetail = CompanyDetail::with('user')->with('industryType')->find($id);        
        $companyDetail->company_email = $companyDetail->user?->email;
        $companyDetail->industry_type = $companyDetail->industryType?->industry_name;
        $companyDetail->company_name = $companyDetail->company_name;
        return view('preview-company-details', compact('companyDetail'));
    }


    // hr account
    public function createHrAccount(Request $request)
    {
        $companyId = base64_decode($request->companyId, true);
        if($companyId===false){
            abort(404, 'Invalid company ID');
        }
        $companyDetail = CompanyDetail::select('id', 'company_name')->find($companyId);
        return view('modal.organization-assign-hr-modal', compact('companyDetail'));
    }

    public function storeHrAccount(Request $request)
    {
        $companyId = base64_decode($request->companyId, true);
        if ($companyId === false) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid company ID',
            ]);
        }
        $rule = [
            'hrEmail' => 'required|email',
        ];

        $validate = Validator::make($request->all(), $rule);
        if($validate->fails()){
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validate->errors(),
            ]);
        }
        $validated = $validate->validated();
        $hrEmail = $validated['hrEmail'];
        $hr_result = User::where('email', $hrEmail)->whereIn('role_id', [4, 5])->first();
        $hr_id = $hr_result?->id;

        $employeeDetail = EmployeeDetail::where('user_id', $hr_id)->where('company_id', $companyId)->first();
        if($employeeDetail){ 
            $employeeId = $employeeDetail->employee_id;
            $employeeLeaveRequest = RaiseRequest::where('employee_id', $employeeId)->where('request_type', 'leave')->where('user_type', 'self')->where('status', 'approved')->first();
            if($employeeLeaveRequest){
                return response()->json([
                    'success' => false,
                    'message' => 'Employee has a pending leave request So you can not assign HR account',
                ]);
            }

            $tempPassword =  $hr_result->user_password;
            // To make this user as hr
            $hr_result->role_id = 4;
            // $hr_result->password = Hash::make($tempPassword);
            $hr_result->save();

            // To make this user as hr
            $employeeDetail->is_hr = true;
            $employeeDetail->save();

            $companyName = CompanyDetail::find($companyId)->company_name;
            $emailValue = [
                'userName' => $hr_result->name,
                'email' => $hr_result->email,
                'password' => $tempPassword,
                'CompanyName' => $companyName
            ];
            Mail::to($hr_result->email)->send(new EmailToAssignHrRole($emailValue));
            return response()->json([
                'success' => true,
                'message' => 'HR account assigned successfully',
            ]);
        }else{
            return response()->json([
                'success' => false,
                'message' => 'This user is not a employee in this company',
            ]);
        }
    }

    public function getHrContent($companyId){
        if($companyId===false){
            abort(404, 'Invalid company ID');
        }
        $hrDetails = EmployeeDetail::with('user')->where('company_id', $companyId)->where('is_hr', true);
        return DataTables::eloquent($hrDetails)
            ->addColumn('user_name', fn($hrDetail) => $hrDetail->user->name ?? '-')
            ->addColumn('user_email', fn($hrDetail) => $hrDetail->user->email ?? '-')
            ->addColumn('user_contact_no', fn($hrDetail) => $hrDetail->user->contact_no ?? '-')
            ->addColumn('user_gender', fn($hrDetail) => $hrDetail->user->gender ?? '-')
            ->addColumn('user_dob', fn($hrDetail) => $hrDetail->user->dob ?? '-')

            ->filterColumn('user_name', function($query, $keyword) {
                $query->whereHas('user', function($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('user_email', function($query, $keyword) {
                $query->whereHas('user', function($q) use ($keyword) {
                    $q->where('email', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('user_gender', function($query, $keyword) {
                $query->whereHas('user', function($q) use ($keyword) {
                    $q->where('gender', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('user_dob', function($query, $keyword) {
                $query->whereHas('user', function($q) use ($keyword) {
                    $q->where('dob', 'like', "%{$keyword}%");
                });
            })
            ->make(true);
    }
}
