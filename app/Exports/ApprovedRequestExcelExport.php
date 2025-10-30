<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ApprovedRequestExcelExport implements FromCollection, WithHeadings, WithStyles
{

    /**
    * @return \Illuminate\Support\Collection
    */
    protected $approvedRequests;
    public function __construct($approvedRequests)
    {
        $this->approvedRequests = $approvedRequests;
    }

    public function collection()
    {
        $approvedRequests = $this->approvedRequests;
        $finalData = [];
        foreach($approvedRequests as $approvedRequest){
            if($approvedRequest->status == 'approved'){
            $newData = json_decode($approvedRequest->new_data, true) ?? [];
            $genderKey = array_search(ucwords($newData['user_gender']), config('constant.gender_type'));
            if($approvedRequest->employee_id){
                $empArr = explode('_', $approvedRequest->employee_id);
                $employeeId = $empArr[2];
            }else{
                $employeeId = $approvedRequest->employee_id;
            }
                $rowData = [
                    'Request ID' => $approvedRequest->id,
                    'Employee ID' => $employeeId,
                    'Name' => $newData['user_name'],
                    'Email' => $newData['user_email'] ?? '',
                    'Phone' => $newData['user_phone'] ?? '',
                    'Gender' => $genderKey ?? '',
                    'Dob' => date('d/m/Y', strtotime($newData['user_dob'])) ?? '',
                ];

                if($approvedRequest->request_type=='update'){
                    if($approvedRequest->user_type=='member'){
                    // 'Relationship' => ($approvedRequest->user_type == 'employee') ? 'self' : $newData['user_relationship'] ?? '-',
                        if(isset($newData['user_relationship'])){
                            $rowData['Relationship'] = $newData['user_relationship'] ?? '';
                        }else{
                            $existing_data = json_decode($approvedRequest->existing_data, true) ?? [];
                            $rowData['Relationship'] = $existing_data['user_relationship'] ?? '';
                        }
                    }else if($approvedRequest->user_type=='self'){
                        $rowData['Relationship'] = 'self';
                    }
                }else{
                    $rowData['Relationship'] = ($approvedRequest->user_type == 'self') ? 'self' : $newData['user_relationship'] ?? '';
                }
                if($approvedRequest->request_type!='add'){
                    if($approvedRequest->user_type=='self'){
                        $rowData['Policy Start Date'] = date('d/m/Y', strtotime($approvedRequest?->employeeDetail?->policy_start_date)) ?? '';
                        if($approvedRequest->request_type=='leave'){
                            $rowData['Policy End Date'] = date('d/m/Y', strtotime($newData['leave_employee_date'])) ?? '';
                        }else{
                            $rowData['Policy End Date'] = date('d/m/Y', strtotime($approvedRequest?->employeeDetail?->policy_end_date)) ?? '';
                        }
                        $rowData['UHID'] = $approvedRequest?->employeeDetail?->uhid ?? '';
                        $rowData['Sum Insured'] = $approvedRequest?->employeeDetail?->sum_insured ?? '';
                    }else if($approvedRequest->user_type=='member'){
                        $rowData['Policy Start Date'] = date('d/m/Y', strtotime($approvedRequest?->employeeMemberDetail?->policy_start_date)) ?? '';
                        if($approvedRequest->request_type=='leave'){
                            $rowData['Policy End Date'] = date('d/m/Y', strtotime($newData['leave_employee_date'])) ?? '';
                        }else{
                            $rowData['Policy End Date'] = date('d/m/Y', strtotime($approvedRequest?->employeeMemberDetail?->policy_end_date)) ?? '';
                        }
                        $rowData['UHID'] = $approvedRequest?->employeeMemberDetail?->uhid ?? '';
                        $rowData['Sum Insured'] = $approvedRequest?->employeeMemberDetail?->sum_insured ?? '';
                    }
                }else{
                    $rowData['Policy Start Date'] = isset($newData['user_policy_start_date']) ? date('d/m/Y', strtotime($newData['user_policy_start_date'])) : '';
                    $rowData['UHID'] = '';
                    $rowData['Sum Insured'] = '';
                }
            }

            $finalData[] = $rowData;
        }
        return collect($finalData);
        // return collect($approvedRequests);
    }

    public function headings(): array
    {
        return [
            'RequestId', 'EmployeeId','Name','Email','Phone','Gender','Dob','Relationship','Policy Start Date','Policy End Date','UHID','Sum Insured'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Make header bold and add background color
        $sheet->getStyle('A1:L1')->getFont()->setBold(true);
        $sheet->getStyle('A1:L1')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB('cccccc'); // Gray background
        
        // Set header row height to be bigger
        $sheet->getRowDimension(1)->setRowHeight(20);
        
        // Center align header text
        // $sheet->getStyle('A1:K1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:L1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        // Auto wrap text in all columns
        $sheet->getStyle('A:L')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A:L')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
        
        // Set column widths based on content
        $sheet->getColumnDimension('A')->setAutoSize(true); // Request ID
        $sheet->getColumnDimension('B')->setAutoSize(true); // EmployeeId
        $sheet->getColumnDimension('C')->setAutoSize(true); // Name
        $sheet->getColumnDimension('D')->setAutoSize(true); // Email
        $sheet->getColumnDimension('E')->setAutoSize(true); // Phone
        $sheet->getColumnDimension('F')->setAutoSize(true); // Gender
        $sheet->getColumnDimension('G')->setAutoSize(true); // Dob
        $sheet->getColumnDimension('H')->setAutoSize(true); // Relationship
        $sheet->getColumnDimension('I')->setAutoSize(true); // Policy Start Date
        $sheet->getColumnDimension('J')->setAutoSize(true); // Policy End Date
        $sheet->getColumnDimension('K')->setAutoSize(true); // UHID
        $sheet->getColumnDimension('L')->setAutoSize(true); // Sum Insured

        return [];
    }
}
