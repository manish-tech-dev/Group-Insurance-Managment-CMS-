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
                            // if($requestResult->request_type == 'add'){
                            //     $employeeId = 'emp_'.$companyId.'_'.$row['employeeid'];
                            // }else{
                                $employeeId = $row['employeeid'];
                            // }
                        }else{
                            $employeeId = 'emp_'.$companyId.'_'.$row['employeeid'];
                        }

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

                                $tempPassword = 'emp123';
                                $user = new User();
                                $user->name = $name;
                                $user->email = $email;
                                $user->contact_no = $phone ;
                                $user->gender =  config('constant.gender_type')[$gender];
                                $user->dob = $dob;
                                $user->role_id = 5;
                                $user->password = Hash::make($tempPassword);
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
        $employeeDetails = EmployeeDetail::with('user')
            ->select('employee_details.*')
            ->where('company_id', $companyId)
            ->whereHas('user');
        return DataTables::eloquent($employeeDetails)
            ->addColumn('user_name', fn($employeeDetail) => $employeeDetail->user->name ?? '-')
            ->addColumn('user_email', fn($employeeDetail) => $employeeDetail->user->email ?? '-')
            ->addColumn('user_contact_no', fn($employeeDetail) => $employeeDetail->user->contact_no ?? '-')
            ->addColumn('user_gender', fn($employeeDetail) => $employeeDetail->user->gender ?? '-')
            ->addColumn('user_dob', fn($employeeDetail) => $employeeDetail->user->dob ?? '-')
            ->addColumn('policy_start_date', fn($employeeDetail) => $employeeDetail->policy_start_date ?? '-')
            ->addColumn('policy_end_date', fn($employeeDetail) => $employeeDetail->policy_end_date ?? '-')
            ->addColumn('uhid', fn($employeeDetail) => $employeeDetail->uhid ?? '-')
            ->addColumn('sum_insured', fn($employeeDetail) => $employeeDetail->sum_insured ?? '-')
            ->addColumn('actions', function($employeeDetail) {
                $employeeId = base64_encode($employeeDetail->user_id);
                return '
                     <a href="'.route('employees.preview', $employeeId).'" class="action-link preview" value="'.$employeeDetail->user_id.'">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        Preview
                    </a>
                       <a href="#" class="action-link edit" value="'.$employeeId.'">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                            Edit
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

    public function showEmployeeMemberEditDetailsModal(Request $request)
    {
        $employeeId = $request->employee_id;
        $isMember = $request->boolean('isMember');
        $type = $request->type;
        $employeeId = base64_decode($employeeId, true);
        if(!$employeeId){
            abort(404, 'Invalid employee ID');
        }
        $employeeDetail = $companyId = $companyName = null;
        if($isMember && $type == 'edit'){
            $result = EmployeeMemberDetail::with(['employeeDetail' => function($query){
                $query->select('id', 'company_id', 'employee_id');
            }])->where('id', $employeeId)->first();
            if($result){
                $companyId = $result->employeeDetail->company_id;
            }
            $employeeDetail = $result;
        }else{
            $result = EmployeeDetail::with('user')->where('id', $employeeId)->first();
            if($result){
                $companyId = $result->company_id;
            }
            $employeeDetail = $result->user;
            $employeeDetail->employee_id = $result->employee_id;
        }
        if($companyId){
            $companyName = CompanyDetail::where('id', $companyId)->value('company_name');
        }
        $employeeDetail->companyName = $companyName;
        return view('modal.edit-employee-member-modal', compact('employeeDetail', 'companyId', 'isMember'));
    }

    public function showEmployeeMemberAddDetailsModal(Request $request)
    {
        $employeeId = $request->employee_id;
        $employeeId = base64_decode($employeeId, true);
        if(!$employeeId){
            abort(404, 'Invalid employee ID');
        }
        $empResult = EmployeeDetail::where('id', $employeeId)->select('company_id','employee_id')->first();
        $companyId = $empResult->company_id;
        $employeeId = $empResult->employee_id;
        $companyName = CompanyDetail::where('id', $companyId)->value('company_name');
        return view('modal.add-employee-member-modal', compact('companyId','employeeId','companyName'));
    }

    public function requestToUpdateDetails(Request $request)
    {
        $formDate =  $request->formDate;
        parse_str($formDate, $formDataArray);
        $existingSystemData = $request->existingSystemData;
        $isMember = $formDataArray['isMember'];
        $member_id = $isMember ? $formDataArray['member_id'] ?? null : null;
        $rule = [
            'user_name' => 'required|string|max:255',
            'user_gender' => 'required|string|max:255',
            'user_dob' => 'required|date',
        ];
        if($isMember){
            $rule['user_relationship'] = 'required|string|max:255';
            $realtionship = $formDataArray['user_relationship'];
            $member_id = $member_id;
            $company_id = $formDataArray['company_id'];
            $employee_id = $formDataArray['employee_id'];

            $empResult = EmployeeDetail::with('user:id,gender')->where('employee_id', $employee_id)->first(['user_id']);
            $empUserGender = $empResult->user->gender;
            $isGenderValid = false;
            if(strtolower($empUserGender) == 'male' && strtolower($realtionship) == 'husband'){
                $isGenderValid = true;
            }
            if(strtolower($empUserGender) == 'female' && strtolower($realtionship) == 'wife'){
                $isGenderValid = true;
            }

            $policyType = CompanyInsurancePlanDetail::where('company_id', $company_id)->value('policy_type');
            $allowRelationshipWithEmployee = config('constant.allow_relationship_with_employee')[$policyType] ?? [];
            if(!in_array($realtionship, $allowRelationshipWithEmployee) || $isGenderValid){
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid relationship',
                    'error' => [
                        'user_relationship' => 'Invalid relationship',
                    ]
                ]);
            }
    
            $employeeMemberDetail = EmployeeMemberDetail::where('employee_id', $employee_id)->where('id', '!=', $member_id)->where('relationship', $realtionship)->count();
            if(($employeeMemberDetail > 0 && $realtionship != 'child') || ($employeeMemberDetail > 1 && $realtionship == 'child')){
                return response()->json([
                    'success' => false,
                    'message' => 'Employee already has this relationship',
                    'error' => [
                        'user_relationship' => 'Employee already has this relationship',
                    ]
                ]);
            }

            $raiseRequestCount = RaiseRequest::where('employee_id', $employee_id)
            ->where('user_type', 'member')
            ->where('status', '!=', 'closed')
            ->whereJsonContains('new_data', ['user_relationship' => $realtionship])
            ->count();
            $totalMember = $employeeMemberDetail + $raiseRequestCount;
            if(($totalMember > 0 && $realtionship != 'child') || ($totalMember > 1 && $realtionship == 'child')){
                return response()->json([
                    'success' => false,
                    'message' => 'Employee already has the maximum number of relationships',
                    'error' => [
                        'user_relationship' => 'Employee already has the maximum number of relationships',
                    ]
                ]);
            }
        }else{
            $managerRequestController = new ManagerRequestController();
            $employeeDetail = $managerRequestController->checkPendingRequestStatus($formDataArray['employee_id'], false);
            if($employeeDetail){
                return response()->json([
                    'success' => false,
                    'message' => 'You have already raised a pending request',
                ]);
            }
        }
        $validateArr = Validator::make($formDataArray, $rule)->validated();
      

        $managerRequestController = new ManagerRequestController();
        if($isMember){
            $employeeDetail = $managerRequestController->checkPendingRequestStatus($formDataArray['employee_id'], true, $member_id);
             if($employeeDetail){
                return response()->json([
                    'success' => false,
                    'message' => 'You have already raised a pending request',
                ]);
             }
             $existingRelationship = EmployeeMemberDetail::where('employee_id', $employee_id)->where('id', $member_id)->first(['relationship','email','phone']);
             if($existingRelationship){
                $validateArr['user_email'] = $existingRelationship->email;
                $validateArr['user_phone'] = $existingRelationship->phone;
             }
             if($existingRelationship && $existingRelationship->relationship == $realtionship){
                unset($validateArr['user_relationship']);
             } 
        }else{
            $employeeDetail = $managerRequestController->checkPendingRequestStatus($formDataArray['employee_id'], false, null);
            if($employeeDetail){
                return response()->json([
                    'success' => false,
                    'message' => 'You have already raised a pending request',
                ]);
            }

            $existingEmployeeDetail = EmployeeDetail::with('user:id,email,contact_no')->where('employee_id', $formDataArray['employee_id'])->first();
            if($existingEmployeeDetail){
                $validateArr['user_email'] = $existingEmployeeDetail->user->email;
                $validateArr['user_phone'] = $existingEmployeeDetail->user->contact_no;
            }
        }
        $raiseRequest = new RaiseRequest();
        $raiseRequest->company_id = $formDataArray['company_id'];  //company_id
        $raiseRequest->employee_id = $formDataArray['employee_id'];  //employee_id
        $raiseRequest->user_id = $formDataArray['user_id'];  //user_id
        $raiseRequest->existing_data = json_encode($existingSystemData);
        $raiseRequest->new_data = json_encode($validateArr);
        $raiseRequest->request_type = 'update';
        $raiseRequest->user_type = ($isMember) ? 'member' : 'self';
        $raiseRequest->member_id = $member_id;
        $raiseRequest->status = 'pending';
        $raiseRequest->created_by = Auth::user()->id;
        $raiseRequest->save();
        return response()->json([
            'success' => true,
            'message' => 'Request to update details raised successfully',
        ]);
    }

    public function requestToAddMemberDetails(Request $request){
        $company_id = $request->company_id;
        $employee_id = $request->employee_id;
        $empResult = EmployeeDetail::with('user:id,gender')->where('employee_id', $employee_id)->first(['user_id']);
        $empUserID = $empResult->user_id;
        $empUserGender = $empResult->user->gender;
        $rule = [
            'member_name' => 'required|string|max:255',
            'member_email' => 'nullable|email|max:255|unique:users,email,'.$empUserID,
            'member_phone' => 'nullable|regex:/^[0-9\-\(\)\s]+$/',
            'member_gender' => 'required|string|max:255',
            'member_dob' => 'required|date',
            'member_relationship' => 'required|string|max:255',
        ];

        $validateArr = Validator::make($request->all(), $rule)->validated();
        $finalData = [
            'user_name' => $validateArr['member_name'],
            'user_email' => $validateArr['member_email'],
            'user_phone' => $validateArr['member_phone'],
            'user_gender' => $validateArr['member_gender'],
            'user_dob' => $validateArr['member_dob'],
            'user_relationship' => $validateArr['member_relationship'],
        ];

        $policyType = CompanyInsurancePlanDetail::where('company_id', $company_id)->value('policy_type');
        $allowRelationshipWithEmployee = config('constant.allow_relationship_with_employee')[$policyType] ?? [];

        $isGenderValid = false;
        if(strtolower($empUserGender) == 'male' && strtolower($validateArr['member_relationship']) == 'husband'){
            $isGenderValid = true;
        }
        if(strtolower($empUserGender) == 'female' && strtolower($validateArr['member_relationship']) == 'wife'){
            $isGenderValid = true;
        }
        if(!in_array(strtolower($validateArr['member_relationship']), $allowRelationshipWithEmployee) || $isGenderValid){
            return response()->json([
                'success' => false,
                'message' => 'Invalid relationship',
                'error' => [
                    'member_relationship' => 'Invalid relationship',
                ]
            ]);
        }

   
        $existingMember = EmployeeMemberDetail::where('employee_id', $employee_id)->where('relationship', $validateArr['member_relationship'])->count();
        if(($existingMember > 0 && $validateArr['member_relationship'] != 'child') || ($existingMember > 1 && $validateArr['member_relationship'] == 'child')){
            return response()->json([
                'success' => false,
                'message' => 'Employee already has this relationship',
                'error' => [
                    'member_relationship' => 'Employee already has this relationship',
                ]
            ]);
        }else{
            $raiseRequestCount = RaiseRequest::where('employee_id', $employee_id)
            ->where('user_type', 'member')
            ->where('status', '!=', 'closed')
            ->whereJsonContains('new_data', ['user_relationship' => $validateArr['member_relationship']])
            ->count();
            $totalMember = $existingMember + $raiseRequestCount;
            if(($totalMember > 0 && $validateArr['member_relationship'] != 'child') || ($totalMember > 1 && $validateArr['member_relationship'] == 'child')){
                return response()->json([
                    'success' => false,
                    'message' => 'Employee already has the maximum number of relationships',
                    'error' => [
                        'member_relationship' => 'Employee already has the maximum number of relationships',
                    ]
                ]);
            }
        }
        $raiseRequest = new RaiseRequest();
        $raiseRequest->company_id = $company_id;
        $raiseRequest->employee_id = $employee_id;
        $raiseRequest->new_data = json_encode($finalData);
        $raiseRequest->request_type = 'add';
        $raiseRequest->user_type = 'member';
        $raiseRequest->status = 'pending';
        $raiseRequest->created_by = Auth::user()->id;
        $raiseRequest->save();
        return response()->json([
            'success' => true,
            'message' => 'Request to add member details raised successfully',
        ]);
    }

}