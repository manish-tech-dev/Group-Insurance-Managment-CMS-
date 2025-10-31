<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RaiseRequest;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\CompanyDetail;
use App\Models\EmployeeDetail;
use App\Models\EmployeeMemberDetail;
use Illuminate\Support\Facades\Validator;
use App\Exports\ApprovedRequestExcelExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use App\Models\CompanyInsurancePlanDetail;
class ManagerRequestController extends Controller
{
    public function getAllRaisedRequestsData($companyId, $employeeId = null, $type = null)
    {
        $companyId = base64_decode($companyId, true);
        $employeeId = base64_decode($employeeId, true);
        $role = Auth::user()->role->name;
        $type = $type ? strtolower($type) : null;
        if ($role == 'employee') {
            $allRaisedRequests = RaiseRequest::select('id', 'company_id', 'employee_id', 'new_data', 'status', 'user_type', 'created_at', 'request_type')
                ->where('company_id', $companyId)->where('employee_id', $employeeId)
                ->when($type, function ($query) use ($type) {
                    $query->where('status', $type);
                })
                ->orderBy('created_at', 'desc');
        } elseif (in_array($role, ['hr', 'organization', 'broker'])) {
            $allRaisedRequests = RaiseRequest::select('id', 'company_id', 'employee_id', 'new_data', 'status', 'user_type', 'created_at', 'request_type')
                ->where('company_id', $companyId)->when($type, function ($query) use ($type) {
                    $query->where('status', $type);
                })
                ->orderBy('created_at', 'desc');
        } else {
            abort(403, 'Unauthorized');
        }
        // Use DataTables to return all raised requests with parsed new_data fields
        $dataTable = DataTables::of($allRaisedRequests)
            ->addColumn('user_name', function ($request) {
                $data = json_decode($request->new_data, true);
                return $data['user_name'] ?? (ucfirst($data['member_name']) ?? '-');
            })
            ->addColumn('user_gender', function ($request) {
                $data = json_decode($request->new_data, true);
                return isset($data['user_gender']) ? strtoupper($data['user_gender']) : (isset($data['member_gender']) ? strtoupper($data['member_gender']) : '-');
            })
            ->addColumn('user_dob', function ($request) {
                $data = json_decode($request->new_data, true);
                return $data['user_dob'] ?? (date('d-m-Y', strtotime($data['member_dob'])) ?? '-');
            })
            ->addColumn('user_type', function ($request) {
                return isset($request->user_type) ? ucfirst($request->user_type) : '-';
            })
            ->addColumn('status', function ($request) {
                return isset($request->status) ? strtoupper($request->status) : '-';
            })
            ->addColumn('created_at', function ($request) {
                return $request->created_at ? date('Y-m-d H:i:s', strtotime($request->created_at)) : '-';
            })
            ->addColumn('request_type', function ($request) {
                return isset($request->request_type) ? strtoupper($request->request_type) : '-';
            })
            ->addColumn('actions', function ($request) {
                $requestId = base64_encode($request->id);
                $status = $request->status;
                $html = '';
                $isDisable = '';
                if ($status == 'approved' || $status == 'closed') {
                    $isDisable = 'disabled-item';
                }
                $html .= '<a href="javascript:void(0)" class="action-link view" onclick="viewRaisedRequestsData(\'' . $requestId . '\')" value="' . $requestId . '">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline-block;vertical-align:middle;">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            Preview
                        </a>
                        <a href="javascript:void(0)" data-request-type="' . $request->request_type . '" class="action-link view ' . $isDisable . '" onclick="editRaisedRequestsData(this)" value="' . $requestId . '">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline-block;vertical-align:middle;">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                            Edit
                        </a>';

                if ($status == 'pending' && (Gate::allows('hr') || Gate::allows('isOrganization'))) {
                    $html .= '<a href="javascript:void(0)" onclick="approvedRaisedRequestsData(\'' . $requestId . '\')" class="action-link approve" value="' . $requestId . '">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                        Approve
                    </a>';
                }
                return $html;
            })
            ->rawColumns(['actions'])
            ->filterColumn('user_type', function ($query, $keyword) {
                $query->where('user_type', 'like', "%{$keyword}%");
            })
            ->filterColumn('status', function ($query, $keyword) {
                $query->where('status', 'like', "%{$keyword}%");
            })
            ->filterColumn('user_name', function ($query, $keyword) {
                $query->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(new_data, '$.user_name'))) LIKE ?", ['%' . strtolower($keyword) . '%']);
            })
            ->filterColumn('user_gender', function ($query, $keyword) {
                $query->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(new_data, '$.user_gender'))) LIKE ?", ['%' . strtolower($keyword) . '%']);
            })
            ->filterColumn('user_dob', function ($query, $keyword) {
                $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(new_data, '$.user_dob')) LIKE ?", ['%' . $keyword . '%']);
            })
            ->filterColumn('request_type', function ($query, $keyword) {
                $query->where('request_type', 'like', "%{$keyword}%");
            })
            ->make(true);
        return $dataTable;
    }

    public function approvedRaisedRequestsData(Request $request)
    {
        if (!$request->id) {
            return response()->json(['status' => false, 'message' => 'Request ID is required'], 400);
        }
        $requestId = base64_decode($request->id, true);
        $request = RaiseRequest::find($requestId);
        if (!$request) {
            return response()->json(['status' => false, 'message' => 'Request not found'], 404);
        }
        
        $employeeId = $request->employee_id;
        $requestType = $request->request_type;
        $userType = $request->user_type;
        if(strtolower($requestType)=='add' && strtolower($userType)=='member') {
            $memberRequest = RaiseRequest::where('request_type','add')->where('user_type','self')->where('status','pending')->where('employee_id',$employeeId)->first();
            if($memberRequest){
                return response()->json(['status' => false, 'message' => 'Please Approve Employee Account First'], 404);
            }
        }
        $request->status = 'approved';
        $request->approved_by = Auth::user()->id;
        $request->save();
        return response()->json(['status' => true, 'message' => 'Request approved successfully'], 200);
    }

    public function leaveEmployeeModal(Request $request)
    {
        $isUpdateRaiseRequest = $request->boolean('isUpdateRaiseRequest') ?? false;
        $leaveEmployeeDate = $requestId = null;
        if ($isUpdateRaiseRequest) {
            $requestId = base64_decode($request->id, true);
            $result =  RaiseRequest::with('companyDetail:id,company_name')->where('id', $requestId)->where('status', 'pending')->first();
            $companyName = $result->companyDetail->company_name;
            $companyId = $result->companyDetail->id;
            $employeeId = $result->employee_id;
            $memberId = $result->member_id;
            $isMember = $result->user_type == 'member' ? true : false;
            $leaveEmployeeDate = $result->new_data ? json_decode($result->new_data, true)['leave_employee_date'] : null;
        } else {
            $companyId = base64_decode($request->companyId, true);
            $employeeId = base64_decode($request->employeeId, true);
            $memberId = base64_decode($request->memberId, true);
            $isMember = $request->boolean('isMember');
            if (!$companyId || !$employeeId) {
                return response()->json(['status' => false, 'message' => 'Company ID or employee ID is required'], 400);
            }
        }
        $companyName = CompanyDetail::where('id', $companyId)->value('company_name');
        return view('modal.leave-employee-member-modal', compact('companyId', 'employeeId', 'companyName', 'isMember', 'memberId', 'leaveEmployeeDate', 'requestId'));
    }

    public function checkPendingRequestStatus($employeeId, $isMember, $memberId = null)
    {
        if ($isMember) {
            $employeeDetail = RaiseRequest::where('employee_id', $employeeId)->where('member_id', $memberId)->where('status', 'pending')->where('user_type', 'member')->first('status');
        } else {
            $employeeDetail = RaiseRequest::where('employee_id', $employeeId)->where('status', 'pending')->where('user_type', 'self')->first('status');
        }
        return $employeeDetail ? true : false;
    }

    public function leaveEmployee(Request $request)
    {
        $request->validate([
            'leaveEmployeeDate' => 'required|date|after_or_equal:' . date('Y-m-d'),
        ]);
        $requestId = $request->requestId ? base64_decode($request->requestId, true) : null;
        $companyId = base64_decode($request->companyId, true);
        $employeeId = base64_decode($request->employeeId, true);
        $isMember = $request->boolean('isMember');
        $memberId = $request->memberId ? base64_decode($request->memberId, true) : null;
        if (!$companyId || !$employeeId) {
            return response()->json(['status' => false, 'message' => 'Company ID or employee ID is required'], 400);
        }

        // $employeeDetail = RaiseRequest::where('employee_id', $employeeId)->where('status', 'pending')->where('user_type', 'self')->first('status');
        $employeeDetail = $this->checkPendingRequestStatus($employeeId, $isMember, $memberId);
        if ($employeeDetail && !$requestId) {
            return response()->json(['status' => false, 'message' => 'You have already raised a pending request'], 400);
        }
        $userType = ($isMember) ? 'member' : 'self';
        $empUser = EmployeeDetail::with(['user:id,name,email,contact_no,gender,dob'])
            ->where('employee_id', $employeeId)
            ->first(['id', 'user_id', 'employee_id']);
        $leaveEmployeeDate = $request->leaveEmployeeDate;
        $memberRelationship = null;
        if ($memberId) {
                $employeeMemberDetail = EmployeeMemberDetail::where('employee_id', $employeeId)
                ->where('id', $memberId)
                ->first(['relationship', 'email', 'phone', 'gender', 'dob', 'name']);
                $userName = $employeeMemberDetail->name;
                $userRelationship = $employeeMemberDetail->relationship;
                $userEmail = $employeeMemberDetail->email;
                $userPhone = $employeeMemberDetail->phone;
                $userGender = $employeeMemberDetail->gender;
                $userDob = $employeeMemberDetail->dob;
        } else if ($userType == 'self') {
            $userName = $empUser->user->name;
            $userEmail = $empUser->user->email;
            $userPhone = $empUser->user->contact_no;
            $userGender = $empUser->user->gender;
            $userDob = $empUser->user->dob;
            $userRelationship = 'self';
        }
        $jsonData = [
            'user_name' => $userName,
            'user_email' => $userEmail,
            'user_phone' => $userPhone,
            'user_gender' => $userGender,
            'user_dob' => $userDob,
            'user_relationship' => $userRelationship,
            'type' => $userType,
        ];
        $existingData = $new_data = $jsonData;
        $existingData['leave_employee_date'] = null;
        $new_data['leave_employee_date'] = $leaveEmployeeDate;
        $request = RaiseRequest::updateOrCreate([
            'id' => $requestId ? $requestId : null,
        ], [
            'company_id' => $companyId,
            'employee_id' => $employeeId,
            'user_id' => $userType == 'self' ? $empUser->user->id : null,
            'existing_data' => json_encode($existingData),
            'new_data' => json_encode($new_data),
            'request_type' => 'leave',
            'status' => 'pending',
            'user_type' => $userType,
            'member_id' => $memberId,
            'created_by' => Auth::user()->id,
        ]);
        return response()->json(['success' => true, 'message' => 'Request submitted successfully'], 200);
    }

    public function createEmployeeAccountRequest($companyId)
    {
        $companyId = base64_decode($companyId, true);
        $companyResult = CompanyDetail::with('insurancePlan:id,policy_type')->where('id', $companyId)->first(['company_name', 'insurance_plan_id']);
        $companyName = $companyResult->company_name;
        $policyType = $companyResult->insurancePlan->policy_type;
        return view('create-employee-account-request', compact('companyId', 'companyName', 'policyType'));
    }

    public function storeEmployeeAccountRequest(Request $request)
    {
        $company_id = $request->company_id;
        $companyResult = CompanyDetail::with('insurancePlan:id,policy_type')->where('id', $company_id)->first(['insurance_plan_id']);
        $policyType = $companyResult->insurancePlan->policy_type;
        $allowRelationshipWithEmployee = config('constant.allow_relationship_with_employee')[$policyType] ?? [];
        $countMaxEmployeeMembers = (config('constant.allow_max_employee_members')[$policyType] - 1) ?? 0;
        $validator = Validator::make($request->all(), [
            'employee_name' => 'required|string|max:255',
            'employee_email' => 'required|email|unique:users,email',
            'employee_phone' => 'required|regex:/^[0-9\-\(\)\s]+$/|unique:users,contact_no',
            'employee_gender' => 'required',
            'employee_id' => 'required|string|max:50',
            'employee_dob' => 'required|date',
            'employee_joining_date' => 'required|date',

            'members' => 'nullable|array|max:' . $countMaxEmployeeMembers,
            'members.*.member_name' => 'required|string|max:255',
            'members.*.member_email' => 'nullable|email',
            'members.*.member_phone' => 'nullable|regex:/^[0-9\-\(\)\s]+$/',
            'members.*.member_relationship' => 'required | in:' . implode(',', $allowRelationshipWithEmployee),
            'members.*.member_gender' => 'required',
            'members.*.member_dob' => 'required|date',
        ]);        

        $validator->setAttributeNames([
            'employee_name' => 'Employee Name',
            'employee_email' => 'Employee Email',
            'employee_phone' => 'Employee Phone',
            'employee_gender' => 'Employee Gender',
            'employee_id' => 'Employee ID',
            'employee_dob' => 'Employee Date of Birth',
            'employee_joining_date' => 'Employee Joining Date',
            'members.*.member_name' => 'Member Name',
            'members.*.member_email' => 'Member Email',
            'members.*.member_phone' => 'Member Phone',
            'members.*.member_relationship' => 'Member Relationship',
            'members.*.member_gender' => 'Member Gender',
            'members.*.member_dob' => 'Member Date of Birth',
        ]);

        $maxChildAgeDate = Carbon::now()->subYears(config('constant.children_age_limit'))->format('Y-m-d');
        $validator->after(function ($validator) use ($request, $maxChildAgeDate) {
            if ($request->has('members')) {
                foreach ($request->members as $index => $member) {
                    if (isset($member['member_relationship']) && strtolower($member['member_relationship']) === 'child') {
                        if (!empty($member['member_dob'])) {
                            $dob = Carbon::parse($member['member_dob'])->format('Y-m-d');
                            if ($dob < $maxChildAgeDate) {
                                $validator->errors()->add(
                                    "members.$index.member_dob", 'The child\'s age must not be greater than ' . config('constant.children_age_limit') . ' years.'
                                );
                            }
                        }
                    }
                }
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $employeeId = 'emp_' . $company_id . '_' . $validated['employee_id'];

        $employeeDetail = EmployeeDetail::where('employee_id', $employeeId)->first();
        if ($employeeDetail) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'employee_id' => ['Employee ID: ' . $validated['employee_id'] . ' already exists'],
                ],
                'message' => 'Employee ID: ' . $validated['employee_id'] . ' already exists',
            ], 422);
        }
        $newEmployeeData = [
            'user_name' => $validated['employee_name'],
            'user_email' => $validated['employee_email'],
            'user_phone' => $validated['employee_phone'],
            'user_gender' => config('constant.gender_type')[strtoupper($validated['employee_gender'])],
            'user_dob' => $validated['employee_dob'],
            'user_policy_start_date' => $validated['employee_joining_date'],
        ];
        $raiseRequest = new RaiseRequest();
        $raiseRequest->company_id = $company_id;
        $raiseRequest->employee_id = $employeeId;
        $raiseRequest->new_data = json_encode($newEmployeeData);
        $raiseRequest->request_type = 'add';
        $raiseRequest->user_type = 'self';
        $raiseRequest->status = 'pending';
        $raiseRequest->created_by = Auth::user()->id;
        $raiseRequest->save();
        $members = $validated['members'] ?? [];
        foreach ($members as $member) {
            $raiseMemberRequest = new RaiseRequest();
            $newMemberData = [
                'user_name' => $member['member_name'],
                'user_email' => $member['member_email'],
                'user_phone' => $member['member_phone'],
                'user_gender' => config('constant.gender_type')[strtoupper($member['member_gender'])],
                'user_dob' => $member['member_dob'],
                'user_relationship' => $member['member_relationship'],
            ];
            $raiseMemberRequest->company_id = $company_id;
            $raiseMemberRequest->employee_id = $employeeId;
            $raiseMemberRequest->new_data = json_encode($newMemberData);
            $raiseMemberRequest->request_type = 'add';
            $raiseMemberRequest->user_type = 'member';
            $raiseMemberRequest->status = 'pending';
            $raiseMemberRequest->created_by = Auth::user()->id;
            $raiseMemberRequest->save();
        }
        return response()->json([
            'success' => true,
            'message' => 'Request to add employee account request raised successfully',
        ]);
    }

    public function exportApprovedRequestsData(Request $request)
    {
        try {
            $companyId = base64_decode($request->companyId, true);
            $approvedRequests = RaiseRequest::with('employeeDetail')
                ->with('employeeMemberDetail')
                ->where('company_id', $companyId)->where('status', 'approved')->get();
            $exportExcel = new ApprovedRequestExcelExport($approvedRequests);
            return Excel::download($exportExcel, 'approved_requests_data.xlsx');
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error exporting approved requests data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function leaveEmployeeOrMemberAccountRequest()
    {
        $today = Carbon::today()->toDateString();
        $currentLeaveRequest = RaiseRequest::where('status', 'approved')
            ->where('request_type', 'leave')
            ->where('new_data->leave_employee_date', '<=', $today)
            ->get();
        if ($currentLeaveRequest->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No leave employee or member account request found',
            ]);
        }
        foreach ($currentLeaveRequest as $leaveRequest) {
            if ($leaveRequest->user_type == 'member') {
                $leaveRequest->employeeMemberDetail->delete();
            } else {
                $leaveRequest->user->delete();
            }
            $leaveRequest->status = 'closed';
            $leaveRequest->save();
            $leaveRequest->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Leave employee or member account request closed successfully',
        ]);
    }

    public function requestToUpdateDetails(Request $request)
    {
        $formDate =  $request->formDate;
        parse_str($formDate, $formDataArray);
        $isFormRequest = isset($formDataArray['isFormRequest']) ? true : false;
        $raiseRequestid = isset($formDataArray['raiseRequestid']) ? $formDataArray['raiseRequestid'] : null;
        $existingSystemData = isset($request->existingSystemData) ? $request->existingSystemData : [];
        $isMember = $formDataArray['isMember'];
        $member_id = $isMember ? $formDataArray['member_id'] ?? null : null;
        $rule = [
            'user_name' => 'required|string|max:255',
            'user_gender' => 'required|string|max:255',
            'user_dob' => 'required|date',
        ];
        if ($isMember) {
            $rule['user_relationship'] = 'required|string|max:255';
            $realtionship = $formDataArray['user_relationship'];
            if(strtolower($realtionship) == 'child'){
                $maxChildAgeDate = Carbon::now()->subYears(config('constant.children_age_limit'))->format('Y-m-d');
                $rule['user_dob'] = 'required|date|after_or_equal:'.$maxChildAgeDate;
            }
            $member_id = $member_id;
            $company_id = $formDataArray['company_id'];
            $employee_id = $formDataArray['employee_id'];
            $empResult = EmployeeDetail::with('user:id,gender')->where('employee_id', $employee_id)->first(['user_id']);
            if ($empResult) {
                $empUserGender = $empResult->user->gender;
            } else if ($isFormRequest) {
                $raisedRequest = RaiseRequest::where('employee_id', $employee_id)->where('user_type', 'self')->where('status', '!=', 'closed')->first(['new_data', 'request_type']);
                if ($raisedRequest && $raisedRequest->request_type == 'add') {
                    $newData = json_decode($raisedRequest->new_data, true);
                    $empUserGender = $newData['user_gender'];
                } else {
                    $empUserGender = null;
                }
            }
            $isGenderValid = false;
            if (strtolower($empUserGender) == 'male' && strtolower($realtionship) == 'husband') {
                $isGenderValid = true;
            }
            if (strtolower($empUserGender) == 'female' && strtolower($realtionship) == 'wife') {
                $isGenderValid = true;
            }
            if (strtolower($formDataArray['user_gender']) == 'male' && strtolower($realtionship) == 'wife') {
                $isGenderValid = true;
            }
            if (strtolower($formDataArray['user_gender']) == 'female' && strtolower($realtionship) == 'husband') {
                $isGenderValid = true;
            }
            $policyType = CompanyInsurancePlanDetail::where('company_id', $company_id)->value('policy_type');
            $allowRelationshipWithEmployee = config('constant.allow_relationship_with_employee')[$policyType] ?? [];
            if (!in_array($realtionship, $allowRelationshipWithEmployee) || $isGenderValid) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid relationship',
                    'error' => [
                        'user_relationship' => 'Invalid relationship',
                    ]
                ]);
            }

            $employeeMemberDetail = EmployeeMemberDetail::where('employee_id', $employee_id)->where('id', '!=', $member_id)->where('relationship', $realtionship)->count();
            if (($employeeMemberDetail > 0 && $realtionship != 'child') || ($employeeMemberDetail > 1 && $realtionship == 'child')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Employee already has this relationship',
                    'error' => [
                        'user_relationship' => 'Employee already has this relationship',
                    ]
                ]);
            }
            if ($raiseRequestid && $isFormRequest) {
                $raiseRequestCount = RaiseRequest::where('employee_id', $employee_id)
                    ->where('user_type', 'member')
                    ->where('id', '!=', $raiseRequestid)
                    ->where('status', '!=', 'closed')
                    ->whereJsonContains('new_data', ['user_relationship' => $realtionship])
                    ->count();
            } else {
                $raiseRequestCount = RaiseRequest::where('employee_id', $employee_id)
                    ->where('user_type', 'member')
                    ->where('status', '!=', 'closed')
                    ->whereJsonContains('new_data', ['user_relationship' => $realtionship])
                    ->count();
            }
            $totalMember = $employeeMemberDetail + $raiseRequestCount;
            if (($totalMember > 0 && $realtionship != 'child') || ($totalMember > 1 && $realtionship == 'child')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Employee already has the maximum number of relationships',
                    'error' => [
                        'user_relationship' => 'Employee already has the maximum number of relationships',
                    ]
                ]);
            }
        } else {
            $managerRequestController = new ManagerRequestController();
            $employeeDetail = $managerRequestController->checkPendingRequestStatus($formDataArray['employee_id'], false);
            if ($employeeDetail && !$isFormRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already raised a pending request',
                ]);
            }
        }
        $validateArr = Validator::make($formDataArray, $rule)->validated();


        $managerRequestController = new ManagerRequestController();
        if ($isMember) {
            $employeeDetail = $managerRequestController->checkPendingRequestStatus($formDataArray['employee_id'], true, $member_id);
            if ($employeeDetail  && !$isFormRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already raised a pending request',
                ]);
            }
            $existingRelationship = EmployeeMemberDetail::where('employee_id', $employee_id)->where('id', $member_id)->first(['relationship', 'email', 'phone']);
            if ($existingRelationship) {
                $validateArr['user_email'] = $existingRelationship->email;
                $validateArr['user_phone'] = $existingRelationship->phone;
            } else {
                if ($isFormRequest) {
                    $raisedRequest = RaiseRequest::where('employee_id', $employee_id)->where('user_type', 'member')->where('status', '!=', 'closed')->first(['new_data', 'request_type']);
                    if ($raisedRequest && $raisedRequest->request_type == 'add') {
                        $newData = json_decode($raisedRequest->new_data, true);
                        $validateArr['user_email'] = $newData['user_email'];
                        $validateArr['user_phone'] = $newData['user_phone'];
                    }
                }
            }
            if ($existingRelationship && $existingRelationship->relationship == $realtionship) {
                unset($validateArr['user_relationship']);
            }
        } else {
            $employeeDetail = $managerRequestController->checkPendingRequestStatus($formDataArray['employee_id'], false, null);
            if ($employeeDetail  && !$isFormRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already raised a pending request',
                ]);
            }

            $existingEmployeeDetail = EmployeeDetail::with('user:id,email,contact_no')->where('employee_id', $formDataArray['employee_id'])->first();
            if ($existingEmployeeDetail) {
                $validateArr['user_email'] = $existingEmployeeDetail->user->email;
                $validateArr['user_phone'] = $existingEmployeeDetail->user->contact_no;
            } else if ($isFormRequest) {
                $raisedRequest = RaiseRequest::where('employee_id', $formDataArray['employee_id'])
                    ->where('user_type', 'self')
                    ->where('status', '!=', 'closed')
                    ->first(['new_data', 'request_type']);
                if ($raisedRequest && $raisedRequest->request_type == 'add') {
                    $newData = json_decode($raisedRequest->new_data, true);
                    $validateArr['user_email'] = $newData['user_email'];
                    $validateArr['user_phone'] = $newData['user_phone'];
                }
            }
        }
        if ($raiseRequestid && $isFormRequest) {
            $raiseRequest = RaiseRequest::find($raiseRequestid);
        } else {
            $raiseRequest = new RaiseRequest();
            $raiseRequest->existing_data = json_encode($existingSystemData);
            $raiseRequest->company_id = $formDataArray['company_id'];  //company_id
            $raiseRequest->employee_id = $formDataArray['employee_id'];  //employee_id
            $raiseRequest->user_id = $formDataArray['user_id'];  //user_id
            $raiseRequest->request_type = 'update';
            $raiseRequest->user_type = ($isMember) ? 'member' : 'self';
            $raiseRequest->member_id = $member_id;
            $raiseRequest->status = 'pending';
            $raiseRequest->created_by = Auth::user()->id;
        }
        $raiseRequest->new_data = json_encode($validateArr);
        $raiseRequest->save();
        return response()->json([
            'success' => true,
            'message' => 'Request to update details raised successfully',
        ]);
    }

    public function editRaisedRequestModal(Request $request)
    {
        $requestId = base64_decode($request->id, true);
        $raisedRequest = RaiseRequest::with('companyDetail:id,company_name')->find($requestId);
        if (!$raisedRequest) {
            return response()->json(['status' => false, 'message' => 'Request not found'], 404);
        }
        return view('modal.edit-raised-request-modal', compact('raisedRequest'));
    }

    public function showEmployeeMemberEditDetailsModal(Request $request)
    {
        $employeeId = $request->employee_id;
        $isMember = $request->boolean('isMember');
        $type = $request->type;
        $employeeId = base64_decode($employeeId, true);
        if (!$employeeId) {
            abort(404, 'Invalid employee ID');
        }
        $employeeDetail = $companyId = $companyName = $employeeName = null;
        if ($isMember && $type == 'edit') {
            $result = EmployeeMemberDetail::with(['employeeDetail' => function ($query) {
                $query->select('id', 'company_id', 'employee_id');
            }])->where('id', $employeeId)->first();
            if ($result) {
                $companyId = $result->employeeDetail->company_id;
                $userResult = EmployeeDetail::with('user:id,name')->where('id', $result->employeeDetail->id)->first();
                $employeeName = $userResult->user->name;
            }
            $employeeDetail = $result;
            $employeeDetail->employeeName = $employeeName;
        } else {
            $result = EmployeeDetail::with('user')->where('id', $employeeId)->first();
            if ($result) {
                $companyId = $result->company_id;
            }
            $employeeDetail = $result->user;
            $employeeDetail->employee_id = $result->employee_id;
        }
        if ($companyId) {
            $companyName = CompanyDetail::where('id', $companyId)->value('company_name');
        }
        $employeeDetail->companyName = $companyName;
        return view('modal.edit-employee-member-modal', compact('employeeDetail', 'companyId', 'isMember'));
    }

    public function showEmployeeMemberAddDetailsModal(Request $request)
    {
        $employeeId = $request->employee_id;
        $employeeId = base64_decode($employeeId, true);
        if (!$employeeId) {
            abort(404, 'Invalid employee ID');
        }
        $empResult = EmployeeDetail::where('id', $employeeId)->select('company_id', 'employee_id')->first();
        $companyId = $empResult->company_id;
        $employeeId = $empResult->employee_id;
        $companyName = CompanyDetail::where('id', $companyId)->value('company_name');
        return view('modal.add-employee-member-modal', compact('companyId', 'employeeId', 'companyName'));
    }

    public function requestToAddMemberDetails(Request $request)
    {
        $company_id = $request->company_id;
        $employee_id = $request->employee_id;
        $empResult = EmployeeDetail::with('user:id,gender')->where('employee_id', $employee_id)->first(['user_id']);
        $empUserID = $empResult->user_id;
        $empUserGender = $empResult->user->gender;
        $rule = [
            'member_name' => 'required|string|max:255',
            'member_email' => 'nullable|email|max:255|unique:users,email,' . $empUserID,
            'member_phone' => 'nullable|regex:/^[0-9\-\(\)\s]+$/',
            'member_gender' => 'required|string|max:255',
            'member_dob' => 'required|date',
            'member_relationship' => 'required|string|max:255',
        ];
        $maxChildAgeDate = Carbon::now()->subYears(config('constant.children_age_limit'))->format('Y-m-d');
        if(strtolower($request->member_relationship) == 'child'){
            $rule['member_dob'] = 'required|date|after_or_equal:'.$maxChildAgeDate;
        }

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
        if (strtolower($empUserGender) == 'male' && strtolower($validateArr['member_relationship']) == 'husband') {
            $isGenderValid = true;
        }
        if (strtolower($empUserGender) == 'female' && strtolower($validateArr['member_relationship']) == 'wife') {
            $isGenderValid = true;
        }
        if (!in_array(strtolower($validateArr['member_relationship']), $allowRelationshipWithEmployee) || $isGenderValid) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid relationship',
                'error' => [
                    'member_relationship' => 'Invalid relationship',
                ]
            ]);
        }


        $existingMember = EmployeeMemberDetail::where('employee_id', $employee_id)->where('relationship', $validateArr['member_relationship'])->count();
        if (($existingMember > 0 && $validateArr['member_relationship'] != 'child') || ($existingMember > 1 && $validateArr['member_relationship'] == 'child')) {
            return response()->json([
                'success' => false,
                'message' => 'Employee already has this relationship',
                'error' => [
                    'member_relationship' => 'Employee already has this relationship',
                ]
            ]);
        } else {
            $raiseRequestCount = RaiseRequest::where('employee_id', $employee_id)
                ->where('user_type', 'member')
                ->where('status', '!=', 'closed')
                ->whereJsonContains('new_data', ['user_relationship' => $validateArr['member_relationship']])
                ->count();
            $totalMember = $existingMember + $raiseRequestCount;
            if (($totalMember > 0 && $validateArr['member_relationship'] != 'child') || ($totalMember > 1 && $validateArr['member_relationship'] == 'child')) {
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

    public function viewRaisedRequestsData(Request $request)
    {
        $requestId = base64_decode($request->id, true);
        $raisedRequest = RaiseRequest::with('companyDetail:id,company_name')->find($requestId);
        if (!$raisedRequest) {
            return response()->json(['status' => false, 'message' => 'Request not found'], 404);
        }
        return view('modal.preview-raised-request-modal', compact('raisedRequest'));
    }
}
