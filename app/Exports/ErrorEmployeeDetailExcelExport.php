<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ErrorEmployeeDetailExcelExport implements FromCollection, WithHeadings, WithStyles
{

    protected $rawData;
    protected $errors;
    protected $isRequestExists = false;
    public function __construct($rawData)
    {
        $this->rawData = $rawData;
        $this->errors = $rawData->errors;
        foreach($this->rawData->allRows as $key => $res){
            if(isset($res['requestid']) && $res['requestid']){
                $this->isRequestExists = true;
                break;
            }
        }
        
    }

    public function collection()
    {  
        $allRowsData = $this->rawData->allRows; 
        $errors = $this->errors;
        $finalData = [];
        foreach($allRowsData as $key => $res){
            if(isset($errors[$key]) && $errors[$key]){
                if (is_array($errors[$key]) && isset($errors[$key]['errors'])) {
                    $errorsVal = implode('|', $errors[$key]['errors']);
                } else {
                    $errorsVal = is_string($errors[$key]) ? $errors[$key] : 'Error';
                }
            }else{
                $errorsVal =  'Correct';
            }
            $res['Status'] = $errorsVal;
            $finalData[] = $res;
            
        }
        return collect([
            $finalData,
        ]);
    }

    public function headings(): array
    {
        if($this->isRequestExists){
            return [
                'RequestId','EmployeeId','Name','Email','Phone','Gender','Dob','Relationship','Policy Start Date','Policy End Date','UHID','Sum Insured','Status'
            ];
        }else{
            return [
                'EmployeeId','Name','Email','Phone','Gender','Dob','Relationship','Policy Start Date','Policy End Date','UHID','Sum Insured','Status'
            ];
        }
    }

    public function styles(Worksheet $sheet)
    {
        // Make header bold
        if($this->isRequestExists){
            $sheet->getStyle('A1:M1')->getFont()->setBold(true);
            $sheet->getStyle('M')->getAlignment()->setWrapText(true);
        }else{
            $sheet->getStyle('A1:L1')->getFont()->setBold(true);
            $sheet->getStyle('L')->getAlignment()->setWrapText(true);
        }
        // Auto wrap text in "Error Message" column


        // Set column widths based on content
        $sheet->getColumnDimension('A')->setAutoSize(true); // EmployeeId
        $sheet->getColumnDimension('B')->setAutoSize(true); // Name
        $sheet->getColumnDimension('C')->setAutoSize(true); // Email
        $sheet->getColumnDimension('D')->setAutoSize(true); // Phone
        $sheet->getColumnDimension('E')->setAutoSize(true); // Gender
        $sheet->getColumnDimension('F')->setAutoSize(true); // Dob
        $sheet->getColumnDimension('G')->setAutoSize(true); // Relationship
        $sheet->getColumnDimension('H')->setAutoSize(true); // Policy Start Date
        $sheet->getColumnDimension('I')->setAutoSize(true); // Policy End Date
        $sheet->getColumnDimension('J')->setAutoSize(true); // UHID
        $sheet->getColumnDimension('K')->setAutoSize(true); // Sum Insured
        $sheet->getColumnDimension('L')->setAutoSize(true); // Status
        $sheet->getColumnDimension('M')->setAutoSize(true); // RequestId


        if($this->isRequestExists){
            $highestRow = $sheet->getHighestRow();
            foreach($this->errors as $key => $error){
                $rowNumber = $key + 2;
                $sheet->getStyle("M{$rowNumber}")->getFont()->getColor()->setRGB('FF0000');
            }
        }else{
            // Set Error column font color red
            $highestRow = $sheet->getHighestRow();
            foreach($this->errors as $key => $error){
                $rowNumber = $key + 2;
                $sheet->getStyle("L{$rowNumber}")->getFont()->getColor()->setRGB('FF0000');
            }
        }
        // $sheet->getStyle("D2:D{$highestRow}")->getFont()->getColor()->setRGB('FF0000');

        return [];
    }
}
