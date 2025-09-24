<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\MasterPincode;
use App\Http\Requests\CompanyDetailsFormRequest;
use App\Models\CompanyDetail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Models\IndustryType;
class CompanyController extends Controller
{
    /**
     * Display the company form.
     */
    public function create()
    {
        $industryTypes = IndustryType::select('id', 'industry_name')->get();
        return view('company-details', compact('industryTypes'));
    }

    public function index()
    {
        $companyDetails = CompanyDetail::with('user')->with('industryType')->get();
        return view('broker-dashboard', compact('companyDetails'));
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
                $user->name = 'organization user';
                $user->email = $validated['company_email'];
                $user->contact_no = $validated['company_phone'];
                if (!$userId) {
                    $user->password = Hash::make('admin123');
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
        return view('company-details', compact('companyDetail', 'industryTypes'));
    }

    public function preview($id)
    {
        $id = base64_decode($id, true);
        if($id===false){
            abort(404, 'Invalid company ID');
        }
        $companyDetail = CompanyDetail::with('user')->with('industryType')->find($id);        
        $companyDetail->company_email = $companyDetail->user->email;
        $companyDetail->industry_type = $companyDetail->industryType->industry_name;
        $companyDetail->company_name = $companyDetail->company_name;
        return view('preview-company-details', compact('companyDetail'));
    }

}
