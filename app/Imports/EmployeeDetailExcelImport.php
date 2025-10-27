<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use App\Models\CompanyDetail;
use App\Models\CompanyInsurancePlanDetail;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Carbon\Carbon;
use App\Models\EmployeeDetail;
use App\Models\EmployeeMemberDetail;
use App\Models\RaiseRequest;
use Illuminate\Validation\Rule;
class EmployeeDetailExcelImport implements ToCollection, WithHeadingRow, WithChunkReading, WithMultipleSheets
{
    /**
    * @param Collection $collection
    */
    public $errors = [];
    public $allRows = [];
    public $companyId;
    public $columnError = false;
    public $columnErrorMsg = '';
    public $validRows = [];
    public function __construct($companyId)
    {
        $this->companyId = $companyId;
    }

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function collection(Collection $collection)
    {    
        $collection = $collection->filter(function ($row) {
            return $row->filter()->isNotEmpty();
        });
        $companyDetail = CompanyDetail::select('insurance_plan_id')
        ->where('id', $this->companyId)
        ->first();

        if (!$companyDetail) {
            $this->errors[] = 'Company not found';
            return;
        }

        $companyInsurancePlanDetail = CompanyInsurancePlanDetail::select('policy_type')
        ->where('id', $companyDetail->insurance_plan_id)
        ->first();

        if (!$companyInsurancePlanDetail) {
            $this->errors[] = 'Insurance plan not found';
            return;
        }

        $allowMaxMember = config('constant.allow_max_employee_members')[$companyInsurancePlanDetail->policy_type] ?? 0;
        $allowRelationshipWithEmployee = config('constant.allow_relationship_with_employee')[$companyInsurancePlanDetail->policy_type] ?? [];
        $index = $columnCount = 0;
        $isRequestExists = false;
        $employeeCount = $employeeEmail = $employeePhone = $employeeId = $selfEmployeeId = $selfEmployeeMembers =  $uhidArray = [];
        $requestResult = null;
        foreach ($collection as $row) {
            $rowData = $row->toArray();
            if ($columnCount === 0) {
                if(in_array('requestid', array_keys($rowData))){
                    $isRequestExists = true;
                }
            }
            if($rowData['relationship'] == 'self'){
                $selfEmployeeId[] = $rowData['employeeid'];
            }
            $columnCount++;
        }

        foreach ($collection as $row) {
            $rowData = $row->toArray();
            // for column validation
            if ($index === 0) {
                if($isRequestExists){
                    $requiredColumns = ['requestid', 'employeeid', 'name', 'email', 'phone', 'gender', 'dob', 'relationship', 'policy_start_date', 'policy_end_date', 'uhid', 'sum_insured'];
                }else{
                    $requiredColumns = ['employeeid', 'name', 'email', 'phone', 'gender', 'dob', 'relationship', 'policy_start_date', 'policy_end_date', 'uhid', 'sum_insured'];
                }
                $missingColumns = [];
                $ColumnError = false;
                foreach ($requiredColumns as $column) {
                    if (!array_key_exists($column, $rowData)) {
                        $ColumnError = true;
                        $missingColumns[] = $column;
                    }
                }
                if(count($requiredColumns) != count($rowData)){
                    $this->columnError = true;
                    $this->columnErrorMsg = 'Column not matched with Template columns: ' . implode(', ', $missingColumns);
                    return;
                }
                
                if ($ColumnError) {
                    $this->columnError = true;
                    $this->columnErrorMsg = 'Column not matched with Template columns: ' . implode(', ', $missingColumns);
                    return;
                }

            }
            
            $employeeCount[$rowData['employeeid']] = isset($employeeCount[$rowData['employeeid']]) ? $employeeCount[$rowData['employeeid']] + 1 : 1;
            // only for insert
            if($employeeCount[$rowData['employeeid']] > $allowMaxMember && $isRequestExists == false){
                $this->errors[$index] = 'Employee ID: ' . $rowData['employeeid'] . ' has more than ' . $allowMaxMember . ' members';
            }
            // for both insert and update
            if(!in_array(strtolower($rowData['relationship']), $allowRelationshipWithEmployee)){
                $this->errors[$index] = 'Employee ID: ' . $rowData['employeeid'] . ' has invalid relationship: ' . $rowData['relationship'];
            }
            // for both insert and update
            foreach (['dob', 'policy_start_date', 'policy_end_date'] as $dateField) {
                if (!empty($rowData[$dateField])) {
                    // Handle Excel serial numbers (numeric)
                    if (is_numeric($rowData[$dateField])) {
                        $rowData[$dateField] = Carbon::instance(
                            \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($rowData[$dateField])
                            )->format('Y-m-d');
                        } else {
                            // Handle string dates (like 31/01/2025 or 31-01-2025)
                            try {
                                if (preg_match('/\d{4}-\d{2}-\d{2}/', $rowData[$dateField])) {
                                    $formattedDate = \Carbon\Carbon::createFromFormat('Y-m-d', $rowData[$dateField])->format('Y-m-d');
                                } elseif (preg_match('/\d{2}\/\d{2}\/\d{4}/', $rowData[$dateField])) {
                                    $formattedDate = \Carbon\Carbon::createFromFormat('d/m/Y', $rowData[$dateField])->format('Y-m-d');
                                } elseif (preg_match('/\d{2}-\d{2}-\d{4}/', $rowData[$dateField])) {
                                    $formattedDate = \Carbon\Carbon::createFromFormat('m-d-Y', $rowData[$dateField])->format('Y-m-d');
                                } else {
                                    $formattedDate = null; // Unknown format
                                }
                            } catch (\Exception $e) {
                                $formattedDate = null; // Invalid or blank
                            }
                            $rowData[$dateField] = $formattedDate;
                    }
                }
                
            }

            if($isRequestExists){
                if($rowData['requestid']){
                    $existsingRequestCompanyId = RaiseRequest::where('id', $rowData['requestid'])->value('company_id');
                    if($existsingRequestCompanyId != $this->companyId){
                        $this->errors[] = 'Invalid Company Details To Update the Employee Details';
                        return;
                    }
                    $requestResult = RaiseRequest::where('employee_id', $rowData['employeeid'])
                    ->where('id', $rowData['requestid'])
                    ->where('company_id', $this->companyId)
                    ->where('status', 'approved')
                    ->first();
                    if(empty($requestResult)){
                        $this->errors[$index] = 'Request ID: ' . $rowData['requestid'] . ' is not found';
                    }
                }else{
                    $this->errors[$index] = 'Request ID is required';
                }
            }
            if($requestResult){
                if($rowData['relationship'] == 'self'){
                    $request_type = $requestResult->request_type;
                    $selfRequestType = $request_type;
                    if(in_array($rowData['email'], $employeeEmail) && $request_type == 'add'){
                        $this->errors[$index] = 'Employee email: ' . $rowData['email'] . ' already exists';
                    }
                    if(in_array($rowData['phone'], $employeePhone) && $request_type == 'add'){
                        $this->errors[$index] = 'Employee phone: ' . $rowData['phone'] . ' already exists';
                    }
                }
            }else{
                if(in_array($rowData['email'], $employeeEmail) && $rowData['relationship'] == 'self'){
                    $this->errors[$index] = 'Employee email: ' . $rowData['email'] . ' already exists';
                }
                if(in_array($rowData['phone'], $employeePhone) && $rowData['relationship'] == 'self'){
                    $this->errors[$index] = 'Employee phone: ' . $rowData['phone'] . ' already exists';
                }
                if(in_array($rowData['employeeid'], $employeeId) && $rowData['relationship'] == 'self'){        
                    $this->errors[$index] = 'Employee ID: ' . $rowData['employeeid'] . ' already exists';
                }
            }

            $CustomRules = [
                'employeeid' => $isRequestExists ? 'required' : 'required|integer',
                'name' => 'required|string',
                'gender' => 'required|in:M,F,O',
                'dob' => 'required|date',
                'relationship' => 'required|string',
                'policy_start_date' => 'required|date',
                'policy_end_date' => 'nullable|date',
                'sum_insured' => 'nullable|numeric',
            ];
            if($requestResult){
                if($requestResult->request_type=='add'){
                    $mainEmployeeId = 'emp_'.$this->companyId.'_'.$rowData['employeeid'];
                }else{
                    $mainEmployeeId = $rowData['employeeid'];
                }
            }else{
                $mainEmployeeId = 'emp_'.$this->companyId.'_'.$rowData['employeeid'];
            }
            $employeeDetail = EmployeeDetail::where('employee_id', $mainEmployeeId)->where('company_id', $this->companyId)->first();
            if(!$employeeDetail){
                $CustomRules['email'] = $rowData['relationship'] == 'self' ? 'required|email|unique:users,email' : 'nullable|email';
                $CustomRules['phone'] = $rowData['relationship'] == 'self' ? 'required|regex:/^[0-9\-\(\)\s]+$/|unique:users,contact_no' : 'nullable|regex:/^[0-9\-\(\)\s]+$/';
                if($rowData['relationship'] == 'self'){
                    $employeeEmail[] = $rowData['email'];
                    $employeePhone[] = $rowData['phone'];
                }
                if($rowData['relationship'] != 'self' && !in_array($rowData['employeeid'], $selfEmployeeId) && $isRequestExists==false){
                    $this->errors[$index] = 'Employee Relationship: ' . $rowData['relationship'] . ' is not valid for Employee ID: ' . $rowData['employeeid'];
                }
            }else{
                if(!$isRequestExists || ($requestResult && $requestResult->request_type == 'add')){
                    $this->errors[$index] = 'Employee ID: ' . $rowData['employeeid'] . ' already exists';
                }
                $CustomRules['email'] = 'nullable|email';
                $CustomRules['phone'] = 'nullable|regex:/^[0-9\-\(\)\s]+$/';
            }

            if($rowData['relationship'] == 'self'){
                $employeeId[] = $rowData['employeeid'];
            }

            if($rowData['relationship'] != 'self' && strtolower($rowData['relationship']) != 'child' ){
                if(isset($selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']])){
                    $selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']]++;
                }else{
                    $employeeMemberDetail = EmployeeMemberDetail::where('employee_id', $mainEmployeeId)->where('relationship', strtolower($rowData['relationship']))->first();
                    if($requestResult){
                        if($employeeMemberDetail && $requestResult->request_type=='add'){
                            $selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']] = 2;
                            $selfEmployeeMembers[$rowData['employeeid']]['dbexists'] = true;
                        }
                    }else{
                        if($employeeMemberDetail){
                            $selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']] = 2;
                            $selfEmployeeMembers[$rowData['employeeid']]['dbexists'] = true;
                        }else{
                            $selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']] = 1;
                        }
                    }
                }
            }else if(strtolower($rowData['relationship']) == 'child'){
                $employeeMemberDetail = EmployeeMemberDetail::where('employee_id', $mainEmployeeId)->where('relationship', strtolower($rowData['relationship']))->first();
                if($employeeMemberDetail){
                    if(isset($selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']])){
                        $selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']]++;
                    }else{
                        $selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']] = 1;
                    }
                    $selfEmployeeMembers[$rowData['employeeid']]['dbexists'] = true;
                }else{
                    if(isset($selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']])){
                        $selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']]++;
                    }else{
                        $selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']] = 1;
                    }
                }
                $maxAgeDate = Carbon::now()->subYears(config('constant.children_age_limit'))->format('Y-m-d');
                if($rowData['dob'] < $maxAgeDate){
                    $this->errors[$index] = 'Child dob is greater than ' . config('constant.children_age_limit') . ' years old';
                }
            }
            $checkRelationshipCount = ($rowData['relationship'] == 'child') ? 2 : 1;
            if(isset($selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']]) && $selfEmployeeMembers[$rowData['employeeid']][$rowData['relationship']] > $checkRelationshipCount){
                if(isset($selfEmployeeMembers[$rowData['employeeid']]['dbexists'])){
                    $this->errors[$index] = 'Employee ID: ' . $rowData['employeeid'] . ' has more than ' . $checkRelationshipCount . ' ' . $rowData['relationship'] . ' members including in System';
                }else{
                    $this->errors[$index] = 'Employee ID: ' . $rowData['employeeid'] . ' has more than ' . $checkRelationshipCount . ' ' . $rowData['relationship'] . ' members';
                }
            }

            // UHID Validation to check duplicate UHID is exists or not in excel file
            if($rowData['uhid']){
                if(in_array(strtolower($rowData['uhid']), $uhidArray)){
                    $this->errors[$index] = 'UHID: ' . $rowData['uhid'] . ' already exists';
                }else{
                    $uhidArray[] = strtolower($rowData['uhid']);
                }
            }

            if(!$isRequestExists || ($requestResult && $requestResult->request_type == 'add')){
                $CustomRules['uhid'] = ['nullable','regex:/^[A-Za-z0-9]+$/',
                    Rule::unique('employee_details', 'uhid'),
                    Rule::unique('employee_member_details', 'uhid'),
                ];
            }else{
                $memberId = null;
                if ($requestResult && $requestResult->user_type == 'member') {
                    $memberId = $requestResult->member_id;
                }
                $CustomRules['uhid'] = ['nullable','regex:/^[A-Za-z0-9]+$/',
                    Rule::unique('employee_details', 'uhid')->ignore($mainEmployeeId, 'employee_id'),
                    Rule::unique('employee_member_details', 'uhid')->ignore($memberId, 'id'),
                ];
            }
            $customValidate = Validator::make($rowData, $CustomRules);

            if($customValidate->fails()){
                $this->errors[$index] = [ 
                    'employeeid' => $row['employeeid'] ?? null,
                    'errors' => $customValidate->errors()->all(),
                ];
                $this->allRows[] = $rowData;
            }else{
                $this->validRows[] = $rowData;
                $this->allRows[] = $rowData;
            }
            $index++;
        };
        if (count($this->errors) === 0 && count($this->allRows) === 0) {
            $this->errors[] = 'No valid rows found';
        }
    }

    public function chunkSize(): int
    {
        return 100;
    }

}
