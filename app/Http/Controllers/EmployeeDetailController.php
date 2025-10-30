<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Imports\EmployeeDetailExcelImport;
use App\Exports\ErrorEmployeeDetailExcelExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\EmployeeDetail;
use App\Models\EmployeeMemberDetail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use App\Models\CompanyDetail;
use Illuminate\Support\Facades\Validator;
use App\Models\RaiseRequest;
use App\Models\CompanyInsurancePlanDetail;
use App\Http\Controllers\ManagerRequestController;
use App\Jobs\SendEmployeeWelcomeEmailJob;
class EmployeeDetailController extends Controller
{
    public function importEmployeeDetails(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,xlsx,xls',
        ]);

        $companyId = $request->company_id;
        $import = new EmployeeDetailExcelImport($companyId);
        Excel::import($import, $request->file('csv_file'));
        $uploadedFileName = 'employee_details_'.$companyId.'_'.Auth::user()->id.'_'. time() . '.xlsx';
        // to store the uploaded file in the public/uploaded_excels folder
        $request->file('csv_file')->storeAs('uploaded_excels', $uploadedFileName, 'public_uploads');

        if($import->columnError){
            return response()->json([
                'success' => false,
                'status' => 'column_error',
                'message' => $import->columnErrorMsg,
                'downloadUrl' => null,
            ]);
        }
        if($import->errors){
            $errorFileName = 'error_employees_'.$companyId.'_'.Auth::user()->id.'_'. time() . '.xlsx';
            $export = new ErrorEmployeeDetailExcelExport($import);
            // to store the error file in the public/error_excels folder
            Excel::store($export, 'error_excels/' . $errorFileName, 'public_uploads');
            // Generate public URL for download
            $downloadUrl = url('error_excels/' . $errorFileName);
            return response()->json([
                'success' => false,
                'status' => 'data_error',
                'message' => 'Error in importing employee details Excel file',
                'downloadUrl' => $downloadUrl,
            ]);
        }else{
            foreach($import->validRows as $row){
                try{
                    DB::transaction(function() use ($row,$companyId,$uploadedFileName){
                        $requestId =  $row['requestid'] ?? null; 
                        $name = $row['name'];
                        $email = $row['email'];
                        $phone = $row['phone'];
                        $gender = $row['gender'];
                        $dob = $row['dob'];
                        $relationship = $row['relationship'];
                        $policyStartDate = $row['policy_start_date'];
                        $policyEndDate = $row['policy_end_date'];
                        $uhid = $row['uhid'];
                        $sumInsured = $row['sum_insured'];
                        
                        $requestResult = null;
                        if($requestId){
                            $requestResult = RaiseRequest::where('id', $requestId)->where('status', 'approved')->first();
                        }
                        $employeeId = 'emp_'.$companyId.'_'.$row['employeeid'];

                        if($relationship && strtolower($relationship) == 'self'){
                            $employeeDetail = EmployeeDetail::with('user')->where('employee_id', $employeeId)->first();
                            $user_id = null;
                            if($employeeDetail && $employeeDetail->user){
                                $user = User::find($employeeDetail->user_id);
                                $user->name = $name;
                                $user->gender =  config('constant.gender_type')[$gender];
                                $user->dob = $dob;
                                $user->save();
                                $user_id = $user->id;
                            }else{

                                $tempPassword = substr(str_shuffle('AaBbCc123!@#$%^&*()'), 0, 12);
                                $user = new User();
                                $user->name = $name;
                                $user->email = $email;
                                $user->contact_no = $phone ;
                                $user->gender =  config('constant.gender_type')[$gender];
                                $user->dob = $dob;
                                $user->role_id = 5;
                                $user->password = Hash::make($tempPassword);
                                $user->user_password = $tempPassword;
                                $user->is_temp_password = true;
                                $user->save();
                                $user_id = $user->id;

                                $companyName = CompanyDetail::find($companyId)->company_name;
                                $emailValue = [
                                    'userName' => $name,
                                    'email' => $user->email,
                                    'password' => $tempPassword,
                                    'CompanyName' => $companyName
                                ];
                                SendEmployeeWelcomeEmailJob::dispatch($emailValue);
                            }


                            $employeeDetail = EmployeeDetail::updateOrCreate(
                                ['employee_id' => $employeeId],
                                [
                                    'company_id' => $companyId,
                                    'user_id' => $user_id,
                                    'employee_id' => $employeeId,
                                    'policy_start_date' => $policyStartDate,
                                    'policy_end_date' => $policyEndDate,
                                    'uhid' => $uhid,
                                    'sum_insured' => $sumInsured,
                                    'uploaded_file_name' => $uploadedFileName,
                                ]
                            );
                        }
                        if($relationship && strtolower($relationship) != 'self'){

                            if(($requestResult && $requestResult->request_type == 'add') || !$requestResult){
                                $employeeMemberDetail = EmployeeMemberDetail::Create(
                                    [
                                        'employee_id' => $employeeId,
                                        'name' => $name,
                                        'email' => $email,
                                        'phone' => $phone,
                                        'gender' => config('constant.gender_type')[$gender],    
                                        'dob' => $dob,
                                        'relationship' => strtolower($relationship),
                                        'policy_start_date' => $policyStartDate,
                                        'policy_end_date' => $policyEndDate,
                                        'uhid' => $uhid,
                                        'sum_insured' => $sumInsured
                                    ]
                                );
                            }else{
                                $employeeMemberDetail = EmployeeMemberDetail::where('id', $requestResult->member_id)->first();
                                $employeeMemberDetail->name = $name;
                                $employeeMemberDetail->email = $email;
                                $employeeMemberDetail->phone = $phone;
                                $employeeMemberDetail->gender = config('constant.gender_type')[$gender];
                                $employeeMemberDetail->dob = $dob;
                                $employeeMemberDetail->relationship = strtolower($relationship);
                                $employeeMemberDetail->policy_start_date = $policyStartDate;
                                $employeeMemberDetail->policy_end_date = $policyEndDate;
                                $employeeMemberDetail->uhid = $uhid;
                                $employeeMemberDetail->sum_insured = $sumInsured;
                                $employeeMemberDetail->save();
                            }
                        }

                        if($requestId){
                            $requestResult->status = 'closed';
                            $requestResult->save();
                        }
                    });
                }catch(\Exception $e){
                    return response()->json([
                        'success' => false,
                        'message' => 'failed to save import employee details',
                        'error' => $e->getMessage(),
                    ]);
                }
            }
            return response()->json([
                'success' => true,
                'message' => 'Employee details imported successfully',
            ]);
        }

    }

    
    public function getEmployees($companyId)
    {
        $companyId = base64_decode($companyId, true);
        $employeeDetails = EmployeeDetail::with(['user' => function ($query) {
                $query->withTrashed(); 
            }])->select('employee_details.*')
            ->where('company_id', $companyId);
        return DataTables::eloquent($employeeDetails)
            ->addColumn('emp_id', function($employeeDetail) {
                if($employeeDetail->employee_id){
                        $empArr = explode('_', $employeeDetail->employee_id);
                    $employeeId = $empArr[2];
                }else{
                    $employeeId = null;
                }
                return $employeeId ?? '-';
            })
            ->addColumn('user_name', fn($employeeDetail) => $employeeDetail->user->name ?? '-')
            ->addColumn('user_email', fn($employeeDetail) => $employeeDetail->user->email ?? '-')
            ->addColumn('user_contact_no', fn($employeeDetail) => $employeeDetail->user->contact_no ?? '-')
            ->addColumn('user_gender', fn($employeeDetail) => $employeeDetail->user->gender ?? '-')
            ->addColumn('user_dob', fn($employeeDetail) => $employeeDetail->user->dob ?? '-')
            ->addColumn('policy_start_date', fn($employeeDetail) => $employeeDetail->policy_start_date ?? '-')
            ->addColumn('policy_end_date', fn($employeeDetail) => $employeeDetail->policy_end_date ?? '-')
            ->addColumn('uhid', fn($employeeDetail) => $employeeDetail->uhid ?? '-')
            ->addColumn('sum_insured', fn($employeeDetail) => $employeeDetail->sum_insured ?? '-')
            ->addColumn('status', function($employeeDetail) {
                if($employeeDetail->user->deleted_at){
                    return 'EXIT';
                }else{
                    return 'ACTIVE';
                }
            })
            ->addColumn('actions', function($employeeDetail) {
                $employeeId = base64_encode($employeeDetail->user_id);
                return '
                     <a href="'.route('employees.preview', $employeeId).'" class="action-link preview" value="'.$employeeDetail->user_id.'">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        Preview
                    </a>';
            })
            ->rawColumns(['actions']) 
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


    public function getPreviewEmployeeDetails($userId)
    {
        $employeeDetail = EmployeeDetail::
        select('id','user_id', 'company_id', 'employee_id', 'policy_start_date', 'policy_end_date', 'uhid', 'sum_insured')
        ->with([
            'company' => function($query){
                $query->select('id','insurance_plan_id','company_name','company_address','pin_code','city','state','company_phone','industry_id')
                ->with('industryType:id,industry_name')
                ->with('insurancePlan',function($query){
                    $query->select('id','premium_amount','policy_number','policy_type','insurer_id','tpa_id')
                    ->with('insurer:id,insurer_name')
                    ->with('tpa:id,tpa_name');
                });
            }
        ])
        ->with('user:id,name,email,contact_no,gender,dob')
        ->with('employeeMemberDetails')
        ->where('user_id', $userId)->first();
        $addUserRequestCount = RaiseRequest::where('employee_id', $employeeDetail->employee_id)->where('status', '!=', 'closed')->where('request_type', 'add')->count();
        $employeeDetail->addUserRequestCount = $addUserRequestCount;
        return $employeeDetail;
    }

    public function previewEmployee($employeeId)
    {
        $employeeId = base64_decode($employeeId, true);
        if(!$employeeId){
            abort(404, 'Invalid employee ID');
        }
        $employeeDetail = $this->getPreviewEmployeeDetails($employeeId);
        if(!$employeeDetail){
            abort(404, 'Employee not found');
        }
        return view('preview-employee-information', compact('employeeDetail'));
    }

    public function showUploadHealthCardModal( Request $request )
    {
        $companyId = $request->companyId;
        $companyId = base64_decode($companyId, true);
        if(!$companyId){
            return response()->json([
                'success' => false,
                'message' => 'Invalid company ID',
            ]);
        }
        $companyDetail = CompanyDetail::select('id', 'company_name')->find($companyId);
        if(!$companyDetail){
            return response()->json([
                'success' => false,
                'message' => 'Company not found',
            ]);
        }
        return view('modal.upload-health-card-modal', compact('companyDetail'));
    }

    public function uploadHealthCards(Request $request)
    {
        $companyId = $request->company_id;
        $healthCardFiles = $request->health_card_file;
        
        $rules = [
            'health_card_file' => 'required|array',
            'health_card_file.*' => 'required|file|mimes:pdf|max:5120',
        ];

        // Add custom messages dynamically using file names
        if ($request->hasFile('health_card_file')) {
            foreach ($request->file('health_card_file') as $index => $file) {
                $messages["health_card_file.$index.max"] = 'The file "' . $file->getClientOriginalName() . '" must not be greater than 5MB.';
                $messages["health_card_file.$index.mimes"] = 'The file "' . $file->getClientOriginalName() . '" must be a PDF.';
                $messages["health_card_file.$index.required"] = 'The file "' . $file->getClientOriginalName() . '" is required.';
            }
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->all(),
            ]);
        }

        $healthCardFiles = $validator->getData()['health_card_file'] ?? [];
        foreach($healthCardFiles as $file){
            $fileOriginalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $fileExtension = $file->getClientOriginalExtension();
            $customFileName =  strtolower($fileOriginalName) . '.' . $fileExtension;
            $folderPath = public_path('health_cards');
            if(!file_exists($folderPath)){
                mkdir($folderPath, 0777, true);
            }
             $file->move($folderPath, $customFileName);
        }
        return response()->json([
            'success' => true,
            'message' => 'Health cards uploaded successfully',
        ]);
    }
}