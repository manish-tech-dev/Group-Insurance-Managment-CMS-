<x-app-layout>
    @section('title', 'Dashboard')
    <style>
        .card-container{
            padding: 1rem;
        }
        .preview-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #6a5acd;
        }

        .preview-card {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            /* padding: 8px; */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .preview-row {
            display: flex;
            /* margin-bottom: 12px; */
            align-items: center;
            padding: 8px 10px;
            border-bottom: 1px solid #dedede;
        }

        .preview-row:last-child {
            margin-bottom: 0;
        }

        .preview-label {
            font-weight: 600;
            color: #555;
            min-width: 140px;
            font-size: 14px;
        }

        .preview-value {
            color: #333;
            font-size: 14px;
            flex: 1;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }

        /* CSV Upload Section Styles */

        .csv-section-conatiner{
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
        .csv-upload-section {
            /* margin-top: 30px; */
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .download-template-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .csv-upload-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }

        .csv-upload-form {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
        }

        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-input-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: #6a5acd;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(106, 90, 205, 0.2);
        }

        .file-input-button:hover {
            background-color: #5a4fcf;
            box-shadow: 0 4px 8px rgba(106, 90, 205, 0.3);
            transform: translateY(-1px);
        }

        .upload-btn {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(40, 167, 69, 0.2);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .upload-btn:hover {
            background-color: #218838;
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
            transform: translateY(-1px);
        }

        .upload-btn:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .file-name {
            color: #666;
            font-size: 14px;
            margin-left: 10px;
        }

        .csv-info {
            margin-top: 15px;
            padding: 10px;
            background-color: #e3f2fd;
            border-radius: 4px;
            font-size: 13px;
            color: #1976d2;
        }

        /* Table Preview Styles */
        .table-preview {
            margin: 20px 0;
        }

        .table-preview-title {
            font-size: 14px;
            font-weight: 600;
            color: #555;
            margin-bottom: 15px;
        }

        .table-container {
            /* overflow-x: auto; */
            /* border-radius: 8px; */
            /* border: 1px solid #e9ecef;
            margin-bottom: 20px; */
        }

        .employee-table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            font-size: 13px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .employee-table thead {
            background-color: #f8f9fa;
        }

        .employee-table th {
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e9ecef;
            font-size: 12px;
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .employee-table th.sortable {
            cursor: pointer;
            position: relative;
            user-select: none;
        }

        .employee-table th.sortable:hover {
            background-color: #e9ecef;
        }

        .sort-icons {
            display: inline-flex;
            flex-direction: column;
            margin-left: 8px;
            vertical-align: middle;
        }

        .sort-icon {
            color: #6c757d;
            margin: -2px 0;
        }

        .employee-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f3f4;
            color: #555;
            font-size: 13px;
            white-space: nowrap;
        }

        .employee-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .employee-table tbody tr:nth-child(odd) {
            background-color: white;
        }

        .employee-table tbody tr:hover {
            background-color: #e3f2fd !important;
        }

        .employee-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Owner Link Styles */
        .owner-link {
            color: #6a5acd;
            text-decoration: none;
            font-weight: 500;
        }

        .owner-link:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        /* Actions Column Styles */
        .actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #6a5acd;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .action-link:hover {
            color: #5a4fcf;
            text-decoration: none;
        }

        .action-link svg {
            flex-shrink: 0;
        }

        /* Sort States */
        .employee-table th.sort-asc .sort-icon:first-child {
            color: #6a5acd;
        }

        .employee-table th.sort-desc .sort-icon:last-child {
            color: #6a5acd;
        }

        .download-template-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: #6a5acd;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(106, 90, 205, 0.2);
        }

        .download-template-btn:hover {
            background-color: #5a4fcf;
            box-shadow: 0 4px 8px rgba(106, 90, 205, 0.3);
            transform: translateY(-1px);
            color: white;
            text-decoration: none;
        }
    </style>

    <?php 
        $companyId = $companyId ?? null;
        $companyBase64Id = $companyId ? base64_encode($companyId) : null;
    ?>
    <div class="main-dashboard">
        <div class="sm:px-4 lg:px-4" style="padding: 1rem 3.0rem;">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="card-container">
                    <!-- Preview Section -->
                    {{-- <div class="preview-section">
                        <h3 class="preview-title">{{ $companyDetails->company_name }}</h3>

                        @if ($companyDetails)
                            <div class="preview-card">
                                <div class="preview-row">

                                    <div class="preview-label">Industry Type:</div>
                                    <div class="preview-value">
                                        {{ $companyDetails->industryType?->industry_name ? ($companyDetails->industryType->industry_name === 'it/bpo' ? 'IT/BPO' : strtoupper($companyDetails->industryType->industry_name)) : 'N/A' }}
                                    </div>

                                    <div class="preview-label">Employee Type:</div>
                                    <div class="preview-value">{{ strtoupper($companyDetails->employee_type) ?? 'N/A' }}</div>
                                    <div class="preview-label">Contact No.:</div>
                                    <div class="preview-value">{{ $companyDetails->company_phone ?? 'N/A' }}</div>

                                    <div class="preview-label">Email:</div>
                                    <div class="preview-value">{{ $companyDetails->user?->email ?? 'N/A' }}</div>

                                </div>

                                <div class="preview-row">
                                    <div class="preview-label">Insurer:</div>
                                    <div class="preview-value">{{ strtoupper($companyDetails->insurancePlan?->insurer?->insurer_name) ?? 'N/A' }}</div>

                                    <div class="preview-label">TPA:</div>
                                    <div class="preview-value">{{ strtoupper($companyDetails->insurancePlan?->tpa?->tpa_name) ?? 'N/A' }}</div>

                                    <div class="preview-label">Policy Number:</div>
                                    <div class="preview-value">{{ $companyDetails->insurancePlan?->policy_number ?? 'N/A' }}</div>

                                    <div class="preview-label">Premium Amount:</div>
                                    <div class="preview-value">{{ $companyDetails->insurancePlan->premium_amount ?? 'N/A' }}</div>

                                </div>

                                <div class="preview-row">
                                    <div class="preview-label">Float Balance:</div>
                                    <div class="preview-value">{{ $companyDetails->insurancePlan?->float_balance ?? 'N/A' }}</div>

                                    <div class="preview-label">Policy Type:</div>
                                    <div class="preview-value">
                                        {{ config('constant.policy_type')[$companyDetails->insurancePlan?->policy_type ?? ''] ?? 'N/A' }}
                                    </div>
                                    <div class="preview-label">Start Date:</div>
                                    <div class="preview-value">{{ $companyDetails->insurancePlan?->start_date ?? 'N/A' }}</div>

                                    <div class="preview-label">End Date:</div>
                                    <div class="preview-value">{{ $companyDetails->insurancePlan?->end_date ?? 'N/A' }}</div>
                                </div>
                            </div>
                        @else
                            <div class="no-data">
                                <p>No company details found.</p>
                            </div>
                        @endif

                    </div> --}}

                    <!-- CSV Upload Section -->
                    <div class="csv-section-conatiner">
                        <div class="csv-upload-section">
                            <div class="csv-upload-section-inner">
                                <h4 class="csv-upload-title">Upload Employee Details (CSV)</h4>
                                
                                <form enctype="multipart/form-data" id="csvUploadForm">               
                                    <div class="csv-upload-form">
                                        <div class="file-input-wrapper">
                                            <input type="file" id="csvFile" name="csv_file" accept=".csv, .xlsx, .xls" class="file-input" required>
                                            <button type="button" class="file-input-button" onclick="document.getElementById('csvFile').click()">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                    <polyline points="14,2 14,8 20,8"></polyline>
                                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                                    <polyline points="10,9 9,9 8,9"></polyline>
                                                </svg>
                                                Choose CSV File
                                            </button>
                                        </div>
                                        
                                        <button type="button" onclick="uploadEmployeeDetailsFile()" class="upload-btn" id="uploadBtn" disabled>
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                <polyline points="7,10 12,15 17,10"></polyline>
                                                <line x1="12" y1="15" x2="12" y2="3"></line>
                                            </svg>
                                            Upload
                                        </button>
                                        <div>      
                                            <span class="file-name" id="fileName"></span>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="download-template-container">
                                <div class="title">
                                    Download Employee Sheet Template
                                </div>
                                <div class="download-template-btn">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7,10 12,15 17,10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                    <a href="{{ asset('/template/employee_sheet_template.xlsx') }}" download>
                                        Download Template
                                    </a>
                                </div>
                                {{-- <div class="download-template-btn">
                                    <a href="{{ route('employee.export') }}" download>
                                        Download Error Employee Details
                                    </a>
                                </div> --}}
                                {{-- <div class="download-template-btn danger-btn"> --}}
                                    {{-- <a href="{{ route('employee.export') }}">
                                        Download Error Employee Details
                                    </a> --}}
                                    {{-- <form action="{{ route('employee.export') }}" method="POST">
                                        @csrf
                                        <button type="submit" target="_blank">Download Error Employee Details</button>
                                    </form> --}}
                                    
                                {{-- </div> --}}
                            </div>
                            {{-- <div class="csv-info">
                                <strong>CSV Format Requirements:</strong><br>
                                • File must be in CSV format (.csv)<br>
                                • Include headers: Employee Name, Employee ID, Email, Phone, Department, Position<br>
                                • Maximum file size: 10MB<br>
                                • Ensure all required fields are filled
                            </div> --}}
                        </div>
                        <div id="downloadErrorEmployeeDetails"></div>
                    </div>

                </div>
            </div>
             <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="margin-top: 20px;">
                 {{-- <div class="">
                        <div class="table-preview">
                           <div class="table-container">
                                @include('employee_details_listing', compact('companyBase64Id'))
                           </div>
                       </div>
                 </div> --}}
                   <!-- Tab Content -->
                   <div class="tab-content active" id="employees-tab">
                    <div class="tab-panel">
                       <div style="padding: 24px 0px 0px 24px;">
                           <div class="tab-panel-title">
                               <svg class="tab-icon" fill="currentColor" viewBox="0 0 20 20">
                                   <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                               </svg>
                               Employee Management
                           </div>
                           <div class="tab-panel-subtitle">
                               Manage and view all employees associated with this company
                           </div>
                       </div>
                        
                        <div class="table-preview">
                            <div class="table-container server-side-table-renderer">
                                @include('employee_details_listing', compact('companyBase64Id'))
                            </div>
                        </div>
                    </div>
                </div>
             </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let csvFileInput = document.getElementById('csvFile');
            let fileNameSpan = document.getElementById('fileName');
            let uploadBtn = document.getElementById('uploadBtn');
            let csvUploadForm = document.getElementById('csvUploadForm');

            csvFileInput.addEventListener('change', function() {
                var file = this.files[0];
                if (file) {
                    // Validate file type
                    if (!file.name.toLowerCase().endsWith('.csv') && !file.name.toLowerCase().endsWith('.xlsx') && !file.name.toLowerCase().endsWith('.xls')) {
                        alert('Please select a CSV, XLSX or XLS file.');
                        this.value = '';
                        fileNameSpan.textContent = '';
                        uploadBtn.disabled = true;
                        return;
                    }

                    // Validate file size (10MB limit)
                    if (file.size > 10 * 1024 * 1024) {
                        alert('File size must be less than 10MB.');
                        this.value = '';
                        fileNameSpan.textContent = '';
                        uploadBtn.disabled = true;
                        return;
                    }

                    fileNameSpan.textContent = file.name;
                    uploadBtn.disabled = false;
                } else {
                    fileNameSpan.textContent = '';
                    uploadBtn.disabled = true;
                }
            });
        });

        function uploadEmployeeDetailsFile() {
            var fileObject = document.getElementById('csvFile').files[0];
            if(!fileObject){
                toastr.error('Please select a file');
                return;
            }
            var formData = new FormData();
            // Append file
            formData.append('csv_file', fileObject);
            formData.append('company_id', '{{ $companyId }}');

            var fileNameSpan = document.getElementById('fileName');
            var uploadBtn = document.getElementById('uploadBtn');
            var csvUploadForm = document.getElementById('csvUploadForm');
                $.ajax({
                    url: '{{ route('employee.import') }}',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(response);
                        if (response.success) {
                            csvUploadForm.reset();
                            toastr.success(response.message, 'Success', {
                            timeOut: 2000, // toast display time
                            onHidden: function() {
                                window.location.reload();
                            }
                            });
                            // Reset form
                        } else {
                            toastr.error(response.message);
                            if(response.status === 'data_error'){
                                let downloadUrl = response.downloadUrl;
                                let html = `<span style="font-size: 12px;">Error in Employee Details Excel file : <a href="${downloadUrl}" download style="color: #007bff; font-size: 12px;">Download</a></span>`;
                                document.getElementById('downloadErrorEmployeeDetails').innerHTML = html;
                            }
                            uploadBtn.disabled = true;
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        toastr.error(error);
                        uploadBtn.disabled = true;
                    },beforeSend: function() {
                        uploadBtn.disabled = true;
                        $("#spinner-loader").show();
                    },
                    complete: function() {
                        $("#spinner-loader").hide();
                    }
                });
        }
    </script>
</x-app-layout>
