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
class ManagerRequestController extends Controller
{
    public function getAllRaisedRequestsData($companyId, $employeeId = null, $type = null)
    {
        $companyId = base64_decode($companyId, true);
        $employeeId = base64_decode($employeeId, true);
        $role = Auth::user()->role->name;
        $type = $type ? strtolower($type) : null;
        if ($role == 'employee') {
            $allRaisedRequests = RaiseRequest::select('id', 'company_id', 'employee_id', 'new_data', 'status', 'user_type', 'created_at')
                ->where('company_id', $companyId)->where('employee_id', $employeeId)
                ->when($type, function($query) use ($type){
                    $query->where('status', $type);
                });
        } elseif (in_array($role, ['hr', 'organization', 'broker'])) {
            $allRaisedRequests = RaiseRequest::select('id', 'company_id', 'employee_id', 'new_data', 'status', 'user_type', 'created_at')
                ->where('company_id', $companyId)->when($type, function($query) use ($type){
                    $query->where('status', $type);
                });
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
            ->addColumn('actions', function ($request) {
                $requestId = base64_encode($request->id);
                $html = '<a href="javascript:void(0)" class="action-link view" value="'.$requestId.'">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                        View
                    </a>
                    <a href="javascript:void(0)" onclick="approvedRaisedRequestsData(\''.$requestId.'\')" class="action-link approve" value="'.$requestId.'">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                        Approve
                    </a>';
                    return $html;
            })
            ->rawColumns(['actions'])
            ->filterColumn('user_type', function($query, $keyword) {
                $query->where('user_type', 'like', "%{$keyword}%");
            })
            ->filterColumn('status', function($query, $keyword) {
                $query->where('status', 'like', "%{$keyword}%");
            })
            ->filterColumn('user_name', function($query, $keyword) {
                $query->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(new_data, '$.user_name'))) LIKE ?",['%' . strtolower($keyword) . '%']);
            })
            ->filterColumn('user_gender', function($query, $keyword) {
                $query->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(new_data, '$.user_gender'))) LIKE ?",['%' . strtolower($keyword) . '%']);
            })
            ->filterColumn('user_dob', function($query, $keyword) {
                $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(new_data, '$.user_dob')) LIKE ?",['%' . $keyword . '%']);
            })
            ->make(true);
            return $dataTable;
    }

    public function approvedRaisedRequestsData(Request $request)
    {
       if(!$request->id){
            return response()->json(['status' => false, 'message' => 'Request ID is required'], 400);
       }
        $requestId = base64_decode($request->id, true);
        $request = RaiseRequest::find($requestId);
        if(!$request){
            return response()->json(['status' => false, 'message' => 'Request not found'], 404);
        }
        $request->status = 'approved';
        $request->save();
        return response()->json(['status' => true, 'message' => 'Request approved successfully'], 200);
    }

    public function leaveEmployeeModal(Request $request)
    {
        $companyId = base64_decode($request->companyId, true);
        $employeeId = base64_decode($request->employeeId, true);
        $memberId = base64_decode($request->memberId, true);
        $isMember = $request->boolean('isMember');
        if(!$companyId || !$employeeId){
            return response()->json(['status' => false, 'message' => 'Company ID or employee ID is required'], 400);
        }
        $companyName = CompanyDetail::where('id', $companyId)->value('company_name');
        return view('modal.leave-employee-member-modal', compact('companyId', 'employeeId', 'companyName', 'isMember', 'memberId'));
    }


    public function checkPendingRequestStatus($employeeId, $isMember, $memberId = null)
    {
        if($isMember){
            $employeeDetail = RaiseRequest::where('employee_id', $employeeId)->where('member_id', $memberId)->where('status', 'pending')->where('user_type', 'member')->first('status');
        }else{
            $employeeDetail = RaiseRequest::where('employee_id', $employeeId)->where('status', 'pending')->where('user_type', 'self')->first('status');
        }
        return $employeeDetail ? true : false;
    }

    public function leaveEmployee(Request $request)
    {
        $request->validate([
            'leaveEmployeeDate' => 'required|date|after_or_equal:'.date('Y-m-d'),
        ]);
        $companyId = base64_decode($request->companyId, true);
        $employeeId = base64_decode($request->employeeId, true);
        $isMember = $request->boolean('isMember');
        $memberId = $request->memberId ? base64_decode($request->memberId, true) : null;
        if(!$companyId || !$employeeId){
            return response()->json(['status' => false, 'message' => 'Company ID or employee ID is required'], 400);
        }

        // $employeeDetail = RaiseRequest::where('employee_id', $employeeId)->where('status', 'pending')->where('user_type', 'self')->first('status');
        $employeeDetail = $this->checkPendingRequestStatus($employeeId, $isMember, $memberId);
        if($employeeDetail){
            return response()->json(['status' => false, 'message' => 'You have already raised a pending request'], 400);
        }
        $userType = ($isMember) ? 'member' : 'self';
        $empUser = EmployeeDetail::with(['user:id,name,email,contact_no,gender,dob'])
            ->where('employee_id', $employeeId)
            ->first(['id', 'user_id', 'employee_id']);
        $leaveEmployeeDate = $request->leaveEmployeeDate;
        $jsonData = [
            'leave_employee_date' => $leaveEmployeeDate,
            'user_name' => $empUser->user->name,
            'user_email' => $empUser->user->email,
            'user_contact_no' => $empUser->user->contact_no,
            'user_gender' => $empUser->user->gender,
            'user_dob' => $empUser->user->dob,
            'type' => $userType,
        ];
        $request = RaiseRequest::create([
            'company_id' => $companyId,
            'employee_id' => $employeeId,
            'user_id' => $empUser->user->id,
            'new_data' => json_encode($jsonData),
            'request_type' => 'leave',
            'status' => 'pending',
            'user_type' => $userType,
            'member_id' => $memberId,
            'created_by' => Auth::user()->id,
        ]);
        return response()->json(['success' => true, 'message' => 'Request submitted successfully'], 200);
    }
}
