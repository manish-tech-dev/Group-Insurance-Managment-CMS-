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
    public function __construct($rawData)
    {
        $this->rawData = $rawData;
        $this->errors = $rawData->errors;
        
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
        return [
            'EmployeeId','Name','Email','Phone','Gender','Dob','Relationship','Policy Start Date','Policy End Date','UHID','Sum Insured','Status'

        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Make header bold
        $sheet->getStyle('A1:L1')->getFont()->setBold(true);

        // Auto wrap text in "Error Message" column
        $sheet->getStyle('L')->getAlignment()->setWrapText(true);
        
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

        // Set Error column font color red
        $highestRow = $sheet->getHighestRow();
        foreach($this->errors as $key => $error){
            $rowNumber = $key + 2;
            $sheet->getStyle("L{$rowNumber}")->getFont()->getColor()->setRGB('FF0000');
        }
        // $sheet->getStyle("D2:D{$highestRow}")->getFont()->getColor()->setRGB('FF0000');

        return [];
    }
}
