<x-app-layout>
    @section('title', 'Dashboard')
    <style>
        .preview-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #6a5acd;
        }
        .preview-title a {
            color: #6a5acd;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
        }
        .preview-title a:hover {    
            color: #5a4fcf;
            text-decoration: none;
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
    
        .employee-table{
            width: 100% !important;
        }
    </style>

    <?php 
        $companyId = $companyDetails->id ?? null;
        $companyBase64Id = base64_encode($companyDetails->id) ?? null;
        $approvedRequestsCount = $approvedRequestsCount ?? 0;
        $policyDocumentUrl = null;
        if($companyDetails->insurancePlan->policy_document){
            $policyDocument = json_decode($companyDetails->insurancePlan->policy_document, true);
            $policyDocumentUrl = url('uploads/insurance_plan_document/'.$policyDocument['uploaded_name']);
        }
    ?>
    <div class="main-dashboard">
        <div class="sm:px-4 lg:px-4" style="padding: 1rem 3.0rem;">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="card-container">
                    <!-- Preview Section -->
                    <div class="preview-section">
                        <div class="preview-title d-flex justify-content-between align-items-center">
                            <h3 class="">{{ $companyDetails?->company_name ?? 'N/A' }}</h3>
                            <span>
                            @if ($companyDetails->employee_detail_count > 0)
                                @can('isOrganization')
                                    {{-- <a href="{{ route('hr.create', ['companyId' => base64_encode($companyDetails->id)]) }}"><i class="bi bi-plus"></i>Add HR Account</a> --}}
                                    <a href="javascript:void(0)" onclick="openHrAccountModal('{{$companyBase64Id}}')">
                                        <i class="bi bi-plus-circle"></i> Add HR Account
                                    </a>
                                @endcan                            
                            @endif
                            @if($policyDocumentUrl)
	                            <a href="{{ $policyDocumentUrl }}" target="_blank" style="cursor: pointer; padding-left: 10px;">
	                                <i class="download-icon bi bi-download"></i> Download Policy Document
	                            </a>
                            @endif
                        </span>
                        </div>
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

                    </div>
                </div>
            </div>
             <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="margin-top: 20px;">
                 <div class="card-container">
                     <!-- Tab Navigation -->
                     <div class="tab-navigation">
                         <x-dashboard-tabs/>
                     </div>
                     <!-- Tab Content -->
                     <div class="tab-content active" id="employees-tab">
                         <div class="tab-panel">
                            <div style="padding: 15px 0px 0px 24px;">
                                <div class="tab-panel-title d-flex justify-content-between align-items-center mb-0">
                                    <span class="d-flex align-items-center gap-2">
                                        <svg class="tab-icon" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                        </svg>
                                        Employee Management
                                    </span>
                                    <span class="d-flex align-items-center gap-2">
	                                    @if ($companyDetails->insurance_plan_id)
	                                    <a class="action-link add-employee-link" href="{{ route('create.employee.account.request', ['companyId' => $companyBase64Id]) }}">
	                                        <i class="bi bi-plus-circle"></i>
	                                        Add Employee
	                                    </a>
	                                    @endif
	                                    @if ($companyDetails->employee_detail_count > 0)
	                                        <a class="action-link add-employee-link" onclick="openUploadHealthCardModal('{{$companyBase64Id}}')" href="javascript:void(0)">
	                                            <i class="bi bi-upload"></i>
	                                            Health Cards
	                                        </a>
	                                    @endif
                                    </span>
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
                     @if(Auth::user()->role->name == 'organization')
                     <div class="tab-content" id="hr-tab">
                         <div class="tab-panel">
                            <div style="padding: 24px 0px 0px 24px;">
                                <div class="tab-panel-title">
                                    <svg class="tab-icon" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    HR Account Management
                                </div>
                                <div class="tab-panel-subtitle">
                                    Manage HR accounts and permissions for this company
                                </div>
                             </div>
                             
                             <!-- HR Content will be loaded here -->
                             <div id="hr-content" class="server-side-table-renderer">
                                @include('hr_details_listing', compact('companyId'))
                             </div>
                         </div>
                     </div>
                     @endif

                    <!-- All Raised Requests Section -->
                    <div class="tab-content" id="allRequests-tab">
                        <div class="tab-panel">
                        <div style="padding: 24px 0px 0px 24px;">
                            <div class="tab-panel-title">
                                <svg class="tab-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                                All Raised Requests
                            </div>
                            <div class="tab-panel-subtitle">
                                Manage all raised requests for this company
                            </div>
                            </div>
                            
                            <!-- All Raised Requests will be loaded here -->
                            <div id="allRequests-content" class="server-side-table-renderer">
                                @include('all_raised_requests_listing', compact('companyBase64Id'))
                            </div>
                        </div>
                    </div>

                    <!-- Approved Requests Section -->
                    <div class="tab-content" id="approvedRequests-tab">
                        <div class="tab-panel">
                            <div style="padding: 15px 0px 0px 24px;">
                                <div class="tab-panel-title d-flex justify-content-between align-items-center mb-0">
                                    <span class="d-flex align-items-center gap-2">
                                        <svg class="tab-icon" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                        </svg>
                                        Approved Requests
                                    </span>
                                    @if($approvedRequestsCount > 0)
                                        <a class="action-link add-employee-link" href="javascript:void(0)" onclick="exportApprovedRequests('{{$companyBase64Id}}')">
                                            <i class="bi bi-file-earmark-spreadsheet"></i>
                                            Export Requests
                                        </a>
                                    @endif
                                </div>
                                <div class="tab-panel-subtitle">
                                    Manage and view all approved requests for this company
                                </div>
                            </div>
                            <div class="table-preview">
                                <div class="table-container server-side-table-renderer">
                                    @include('approved_raised_requests_listing', compact('companyBase64Id'))
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Closed Requests Section -->
                    <div class="tab-content" id="closedRequests-tab">
                    <div class="tab-panel">
                    <div style="padding: 24px 0px 0px 24px;">
                        <div class="tab-panel-title">
                            <svg class="tab-icon" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                            Closed Requests
                        </div>
                        <div class="tab-panel-subtitle">
                            Manage closed requests for this company
                        </div>
                        </div>
                            <!-- Closed Raised Requests will be loaded here -->
                        <div id="closedRequests-content" class="server-side-table-renderer">
                            @include('closed_raised_requests_listing', compact('companyBase64Id'))
                        </div>
                    </div>
                    </div>
             </div>
        </div>
    </div>

      <!--  HR Account Modal -->
      <div class="modal fade" id="hrAccountModal" tabindex="-1" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-container" id="hrAccountModalContent">
        </div>
    </div>

    <!--  Upload Health Card Modal -->
    <div class="modal custom-modal fade" id="uploadHealthCardModal" tabindex="-1" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-container" id="uploadHealthCardModalContent">
        </div>
    </div>
    
    <script>

        function openHrAccountModal(companyId) {
            if(companyId){
                $.ajax({
                    url: '{{ route('hr.create') }}',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN' : '{{ csrf_token()}}'
                    },
                    data: {
                        companyId: companyId
                    },
                    success: function(response) {
                        $('#hrAccountModalContent').html(response);
                        $('#hrAccountModal').modal('show');
                    },
                    beforeSend: function() {
                        $('#spinner-loader').show();
                    },
                    complete: function() {
                        $('#spinner-loader').hide();
                    }
                });
            }
        }

        function exportApprovedRequests(companyId) {
            if(companyId){
                $('#spinner-loader').show();
                let url = '{{ route('exportApprovedRequestsData') }}';
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN' : '{{ csrf_token()}}'
                    },
                    body: JSON.stringify({ companyId: companyId })
                })
                .then(response => response.blob())
                .then(blob =>{
                    if (blob.type === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = 'approved_requests.xlsx';
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                        window.URL.revokeObjectURL(url); // free memory
                    } else {
                        // If not Excel, do not download
                        blob.text().then(text => {
                            console.error('Server returned something else:', text);
                            toastr.error('Failed to download file. Server returned an error.', 'Error');
                        });
                    }
                })
                .finally(() => {
                    $('#spinner-loader').hide();
                });
            }
        }
        
        // Add spin animation for loading state
        const style = document.createElement('style');
        style.textContent = `
            @keyframes spin {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);
    </script>

</x-app-layout>
