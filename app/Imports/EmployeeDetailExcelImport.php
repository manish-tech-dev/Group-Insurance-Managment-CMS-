<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use App\Models\CompanyDetail;
use App\Models\CompanyInsurancePlanDetail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;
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
        $index = 0;
        $employeeCount = [];
        $employeeEmail = [];
        foreach ($collection as $row) {
            $rowData = $row->toArray();
            if ($index === 0) {
                $requiredColumns = ['employeeid', 'name', 'email', 'phone', 'gender', 'dob', 'relationship', 'policy_start_date', 'policy_end_date', 'uhid', 'sum_insured'];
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
            if($employeeCount[$rowData['employeeid']] > $allowMaxMember){
                $this->errors[$index] = 'Employee ID: ' . $rowData['employeeid'] . ' has more than ' . $allowMaxMember . ' members';
            }
            if(!in_array(strtolower($rowData['relationship']), $allowRelationshipWithEmployee)){
                $this->errors[$index] = 'Employee ID: ' . $rowData['employeeid'] . ' has invalid relationship: ' . $rowData['relationship'];
            }

            foreach (['dob', 'policy_start_date', 'policy_end_date'] as $dateField) {
                if (!empty($rowData[$dateField])) {
                    if (is_numeric($rowData[$dateField])) {
                        $rowData[$dateField] = Carbon::instance(Date::excelToDateTimeObject($rowData[$dateField]))->format('Y-m-d');
                    } 
                }
            }


            if(in_array($rowData['email'], $employeeEmail)){
                $this->errors[$index] = 'Employee email: ' . $rowData['email'] . ' already exists';
            }
            $employeeEmail[] = $rowData['email'];
            $validate = Validator::make($rowData,[
                'employeeid' => 'required|integer',
                'name' => 'required|string',
                'email' => 'required|email|unique:users,email',
                'phone' => ['required', 'regex:/^[0-9\-\(\)\s]+$/'],
                'gender' => ['required', Rule::in(['M', 'F', 'O'])],
                'dob' => 'required|date',
                'relationship' => 'required|string',
                'policy_start_date' => 'required|date',
                'policy_end_date' => 'nullable|date',
                'uhid' => 'nullable|string',
                'sum_insured' => 'nullable|numeric',
            ]);
            
            if($validate->fails()){
                $this->errors[$index] = [ 
                    'employeeid' => $row['employeeid'] ?? null,
                    'errors' => $validate->errors()->all(),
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
