<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyDetail;
use App\Models\Insurer;
use App\Models\TpaDetails;
use App\Http\Requests\CompanyInsurancePlanDetailsRequest;
use App\Models\CompanyInsurancePlanDetail;
use Illuminate\Support\Facades\DB;
use App\Models\EmployeeDetail;


class InsurancePolicyController extends Controller
{
    public function create($id)
    {
        $companyId = base64_decode($id, true);
        if($companyId===false){
            abort(404,'Invalid Company ID');
        }
        $companyName = CompanyDetail::where('id', $companyId)->value('company_name'); 
        $companyName = ucwords($companyName ?? 'Company');
        $insurers = Insurer::select('id', 'insurer_name')->get();
        $tpaDetails = TpaDetails::select('id', 'tpa_name')->get();
        return view('add-insurance-policy-plan', compact('companyId', 'insurers', 'tpaDetails', 'companyName' ));
    }

    public function store(CompanyInsurancePlanDetailsRequest $request)
    {
        $validated = $request->validated();
        $companyId = $request->company_id ?? null;
        $insuranceId = $request->insurance_id ?? null;
        $companyInsurancePlanDetails = $insuranceId 
        ? CompanyInsurancePlanDetail::find($insuranceId) 
        : new CompanyInsurancePlanDetail();
        if($insuranceId &&$companyInsurancePlanDetails){
            $companyId = $companyInsurancePlanDetails->company_id;
        }
        $policyDocument = [];
        if(isset($request->policy_file_upload_status) && $request->policy_file_upload_status == 'false') {
            if($request->hasFile('policy_file')){
                $policyFile = $request->file('policy_file');
                $policyDocExtension = $policyFile->getClientOriginalExtension();
                $policyDocOriginalName = $policyFile->getClientOriginalName();
                $customFileName = time().'_'.$policyDocExtension;
                $policyFile->move(public_path('uploads/insurance_plan_document'), $customFileName);
                $policyDocument = [
                    'original_name' => $policyDocOriginalName,
                    'uploaded_name' => $customFileName,
                    'uploaded_path' => 'uploads/insurance_plan_document/'.$customFileName,
                ];
                $companyInsurancePlanDetails->policy_document = json_encode($policyDocument);
            }
        }
        $companyInsurancePlanDetails->company_id = $companyId;
        $companyInsurancePlanDetails->insurer_id = $validated['insurer_item'];
        $companyInsurancePlanDetails->premium_amount = $validated['premium_amount'];
        $companyInsurancePlanDetails->policy_number = $validated['policy_number'];
        $companyInsurancePlanDetails->float_balance = $validated['float_balance'];
        $companyInsurancePlanDetails->start_date = $validated['start_date'];
        $companyInsurancePlanDetails->end_date = $validated['end_date'];
        $companyInsurancePlanDetails->tpa_id = $validated['tpa_item'];
        $companyInsurancePlanDetails->policy_type = $validated['policy_type'];

        $message = $insuranceId 
        ? 'Insurance policy plan updated successfully' 
        : 'Insurance policy plan added successfully';
        try{
            return DB::transaction(function() use ($companyId, $companyInsurancePlanDetails, $message){
                $companyInsurancePlanDetails->save();
                CompanyDetail::where('id', $companyId)->update(['insurance_plan_id' => $companyInsurancePlanDetails->id]);
                return response()->json([
                    'success' => true,
                    'message' => $message,
                ]);
            });
        }catch(\Exception $e){
            return response()->json([
                'success' => false,
                'message' => $message,
            ]);
        }
    }

    public function edit($id)
    {
        $insuranceId = base64_decode($id, true); 
        if ($insuranceId === false) {
            abort(404, 'Invalid insurance ID');
        }
        $insuranceDetails = CompanyInsurancePlanDetail::find($insuranceId);
        if (!$insuranceDetails) {
            abort(404, 'Insurance plan not found');
        }
        $companyName = CompanyDetail::where('id', $insuranceDetails->company_id)->value('company_name'); 
        $companyName = ucwords($companyName ?? 'Company');
        $insurers = Insurer::select('id', 'insurer_name')->get();
        $tpaDetails = TpaDetails::select('id', 'tpa_name')->get();

        return view('add-insurance-policy-plan', compact('insurers', 'tpaDetails', 'companyName', 'insuranceDetails'));
    }

    public function preview($id)
    {
        $insuranceId = base64_decode($id, true);
        if($insuranceId===false){
            abort(404, 'Invalid insurance ID');
        }
        $insuranceDetails = CompanyInsurancePlanDetail::find($insuranceId);
        if(!$insuranceDetails){
            abort(404, 'Insurance plan not found');
        }
        $insurers = Insurer::select('insurer_name')->where('id', $insuranceDetails->insurer_id)->first();
        $tpaDetails = TpaDetails::select('tpa_name')->where('id', $insuranceDetails->tpa_id)->first();
        $insuranceDetails->insurer_name = $insurers->insurer_name;
        $insuranceDetails->tpa_name = $tpaDetails->tpa_name;
        $companyName = CompanyDetail::select('company_name')->where('id', $insuranceDetails->company_id)->first();
        $insuranceDetails->company_name = $companyName->company_name;
        return view('preview-policy-plan', compact('insuranceDetails'));
    }

    public function createEmployee($id)
    {
        $companyId = base64_decode($id, true);
        if($companyId===false){
            abort(404, 'Invalid company ID');
        }
        $companyDetails = CompanyDetail::with('user') ->with('insurancePlan')->with('industryType')->where('id', $companyId)->first(); 
        return view('upload-company-employee-details', compact('companyId', 'companyDetails'));
    }
}
