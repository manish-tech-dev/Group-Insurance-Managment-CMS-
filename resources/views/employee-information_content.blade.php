<!-- Page Header -->
<?php 
    $employeeDetail = $employeeDetail ?? null;
    $companyBase64Id = base64_encode($employeeDetail->company_id ?? null);
    $employeeBase64Id = base64_encode($employeeDetail->employee_id ?? null);
    $addUserRequestCount = $employeeDetail->addUserRequestCount ?? 0;
    $policyType = $employeeDetail->company?->insurancePlan?->policy_type ?? null;
    $enrolledMembersCount = $employeeDetail->employeeMemberDetails->count() ?? 0;
    $totalMembers = $addUserRequestCount + $enrolledMembersCount;
    $totalValidMembers = config('constant.allow_max_employee_members')[$policyType] - 1 ?? 0;
    $isMaxMembersReached = $totalMembers >= $totalValidMembers ? true : false;
    $uhid = $employeeDetail->uhid ?? null;
    $healthCardUrl = null;
    if($uhid){
        $healthCardFileName = strtolower($uhid) . '.pdf';
        $healthCardPath = public_path('health_cards/'.$healthCardFileName);
        if(file_exists($healthCardPath)){
            $healthCardUrl = url('health_cards/'.$healthCardFileName);
        }
    }
?>
<div class="page-header">
    <div class="header-content">
        <div class="breadcrumbs px-4">
            <a href="#" class="breadcrumb-item">Employee</a>
            <span class="breadcrumb-separator">/</span>
            <a href="#" class="breadcrumb-item">Employee Details</a>
            <span class="breadcrumb-separator">/</span>
            <span class="breadcrumb-current">Preview</span>
        </div>
    </div>
</div>

<div class="py-12 px-4">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <section class="header-operation container-fluid animated fadeIn d-flex mb-2 align-items-baseline d-print-none" bp-section="page-header">
            <h2 class="main-title">{{ ucwords($employeeDetail->company?->company_name) ?? '' }}</h2>
            <p class="subtitle">Preview employee details.</p>
            @cannot('isEmployee')
            <p class="mb-0 ms-2 ml-2" bp-section="page-subheading-back-button">
                <small>
                    <a href="{{ url()->previous() }}" class="back-link">
                        <span><i class="bi bi-arrow-left-circle"></i> Back to all <span>companies</span></span>
                    </a>
                </small>
            </p>
            @endcan
        </section>

        <!-- Employee Information Preview -->
        <div class="preview-section">

            <!-- Company Details Section -->
            <div class="company-details-section">
                @if ($employeeDetail)
                    <div class="preview-card">
                        <h3 class="preview-title">Company Details</h3>
                        <div class="preview-row">
                            <div class="preview-label">Company Name:</div>
                            <div class="preview-value" style="width:200px;">{{ $employeeDetail->company?->company_name ?? 'N/A' }}</div>

                            <div class="preview-label">Industry Type:</div>
                            <div class="preview-value">
                                {{ $employeeDetail->company?->industryType?->industry_name ? ($employeeDetail->company?->industryType->industry_name === 'it/bpo' ? 'IT/BPO' : strtoupper($employeeDetail->company?->industryType->industry_name)) : 'N/A' }}
                            </div>
                            <div class="preview-label">Company Phone:</div>
                            <div class="preview-value">{{ $employeeDetail->company?->company_phone ?? 'N/A' }}</div>
                        </div>

                        <div class="preview-row">
                            <div class="preview-label">Company Address:</div>
                            <div class="preview-value">{{ $employeeDetail->company?->company_address ?? 'N/A' }}</div>

                            <div class="preview-label">City:</div>
                            <div class="preview-value">{{ strtoupper($employeeDetail->company?->city ?? 'N/A') }}</div>

                            <div class="preview-label">State:</div>
                            <div class="preview-value">{{ strtoupper($employeeDetail->company?->state ?? 'N/A') }}</div>
                        </div>
                    </div>
                @else
                    <div class="no-data">
                        <p>No company details found.</p>
                    </div>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="card-container">
                    @can('isEmployee')
                    <!-- Tab Navigation -->
                    <div class="tab-navigation">
                        <x-dashboard-tabs/>
                    </div>
                    @endcan

                    <!-- Employee Details Section -->
                    <div class="tab-content active" id="employees-tab">
                        @if ($employeeDetail && $employeeDetail->user)
                            @php $employeeDetailId = base64_encode($employeeDetail->id); @endphp
                            <div class="preview-card">
                                <div class="preview-card-content d-flex justify-content-between align-items-center">
                                    <h3 class="preview-title">Employee Details</h3>
                                    <div class="d-flex align-items-center gap-3"> 
                                        @cannot('isBroker')
                                        {{-- download heath card  --}}
                                        @if($healthCardUrl) 
                                        <a href="{{ $healthCardUrl }}" target="_blank" class="action-link action-link-item font16"> <i class="bi bi-download"></i> Health Card</a>
                                        @endif
                                        <a href="javascript:void(0)" onclick="openLeaveEmployeeMemberModal('{{ $companyBase64Id }}', '{{ $employeeBase64Id }}', false)" class="action-link action-link-item font16"> <i class="bi bi-pencil-square"></i> Leave Employee</a>
                                        <a href="javascript:void(0)" onclick="openEmployeeMemberAddDetailsModal('edit', '{{ $employeeDetailId }}',false)" class="action-link action-link-item font16"> <i class="bi bi-pencil-square"></i> Edit Details</a>
                                        @endcannot
                                    </div>
                                </div>

                                <div class="preview-row">
                                    <div class="preview-label">Name:</div>
                                    <div class="preview-value">{{ $employeeDetail->user->name ?? 'N/A' }}</div>

                                    <div class="preview-label">Email:</div>
                                    <div class="preview-value">{{ $employeeDetail->user->email ?? 'N/A' }}</div>

                                    <div class="preview-label">Contact No.:</div>
                                    <div class="preview-value">{{ $employeeDetail->user->contact_no ?? 'N/A' }}</div>

                                    <div class="preview-label">Gender:</div>
                                    <div class="preview-value">{{ $employeeDetail->user->gender ?? 'N/A' }}</div>
                                </div>

                                <div class="preview-row">
                                    <div class="preview-label">Date of Birth:</div>
                                    <div class="preview-value">{{ $employeeDetail->user->dob ?? 'N/A' }}</div>

                                    <div class="preview-label">Sum Insured:</div>
                                    <div class="preview-value">{{ $employeeDetail->sum_insured ?? 'N/A' }}</div>

                                    <div class="preview-label">Policy Start Date:</div>
                                    <div class="preview-value">{{ $employeeDetail->policy_start_date ?? 'N/A' }}</div>

                                    <div class="preview-label">Policy End Date:</div>
                                    <div class="preview-value">{{ $employeeDetail->policy_end_date ?? 'N/A' }}</div>
                                </div>

                                <div class="preview-row">
                                    <div class="preview-label">Insurer:</div>
                                    <div class="preview-value">{{ strtoupper($employeeDetail->company?->insurancePlan?->insurer?->insurer_name) ?? 'N/A' }}</div>

                                    <div class="preview-label">TPA:</div>
                                    <div class="preview-value">{{ strtoupper($employeeDetail->company?->insurancePlan?->tpa?->tpa_name) ?? 'N/A' }}</div>

                                    <div class="preview-label">Policy Number:</div>
                                    <div class="preview-value">{{ $employeeDetail->company?->insurancePlan?->policy_number ?? 'N/A' }}</div>

                                    <div class="preview-label">Premium Amount:</div>
                                    <div class="preview-value">{{ $employeeDetail->company?->insurancePlan->premium_amount ?? 'N/A' }}</div>
                                </div>
                                <div class="preview-row">
                                    <div class="preview-label">Policy Type:</div>
                                    <div class="preview-value">
                                        {{ config('constant.policy_type')[$employeeDetail->company?->insurancePlan?->policy_type ?? ''] ?? 'N/A' }}
                                    </div>
                                    <div class="preview-label"></div>
                                    <div class="preview-value">

                                    </div>
                                </div>
                                @else
                                    <div class="no-data">
                                        <p>No employee details found.</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Employee Member Details Section -->
                            <div class="employee-member-details-section">
                                <div class="preview-card">
                                    <div class="preview-card-content d-flex justify-content-between align-items-center">
                                        <h3 class="preview-title">Employee Member's Details</h3>
                                        @cannot('isBroker')
                                        @if(!$isMaxMembersReached)
                                            <a href="javascript:void(0)" class="action-link action-link-item font16" onclick="openEmployeeMemberAddDetailsModal('add', '{{ $employeeDetailId }}',false)"> <i class="bi bi-plus-circle"></i> Add Member</a>
                                        @endif
                                        @endcannot
                                    </div>
                                    <table class="employee-member-table">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Gender</th>
                                                <th>DOB</th>
                                                <th>Relationship</th>
                                                @cannot('isBroker')
                                                <th>Actions</th>
                                                @endcannot
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($employeeDetail->employeeMemberDetails && $employeeDetail->employeeMemberDetails->count() > 0)
                                                @foreach ($employeeDetail->employeeMemberDetails as $employeeMemberDetail)
                                                    @php
                                                        $employeeMemberDetailId = base64_encode($employeeMemberDetail->id);
                                                        $uhid = $employeeMemberDetail->uhid ?? null;
                                                        $memberHealthCardUrl = null;
                                                        if($uhid){
                                                            $memberHealthCardFileName = strtolower($uhid) . '.pdf';
                                                            $memberHealthCardPath = public_path('health_cards/'.$memberHealthCardFileName);
                                                            if(file_exists($memberHealthCardPath)){
                                                                $memberHealthCardUrl = url('health_cards/'.$memberHealthCardFileName);
                                                            }
                                                        }
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $employeeMemberDetail->name }}</td>
                                                        <td>{{ $employeeMemberDetail->email ?? 'N/A' }}</td>
                                                        <td>{{ $employeeMemberDetail->phone ?? 'N/A' }}</td>
                                                        <td>{{ $employeeMemberDetail->gender ?? 'N/A' }}</td>
                                                        <td>{{ $employeeMemberDetail->dob ?? 'N/A' }}</td>
                                                        <td>{{ ucwords($employeeMemberDetail->relationship) }}</td>
                                                        @cannot('isBroker')
                                                        <td>
                                                            <div class="preview-card-content d-flex align-items-center gap-3">
                                                                <a href="javascript:void(0)" onclick="openEmployeeMemberAddDetailsModal('edit', '{{ $employeeMemberDetailId }}',true)" class="action-link action-link-item"> <i class="bi bi-pencil-square"></i> Edit</a>
                                                                <a href="javascript:void(0)" onclick="openLeaveEmployeeMemberModal('{{ $companyBase64Id }}', '{{ $employeeBase64Id }}', true ,'{{ $employeeMemberDetailId }}')" class="action-link action-link-item"> <i class="bi bi-trash"></i> Delete Member</a>
                                                                @if($memberHealthCardUrl)
                                                                <a href="{{ $memberHealthCardUrl }}" target="_blank" class="action-link action-link-item font16"> <i class="bi bi-download"></i> Health Card</a>
                                                                @endif
                                                            </div>
                                                        </td>
                                                        @endcannot
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="12" class="text-center">No employee member details found.</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    </div>

                    @can('isEmployee')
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
                                @include('all_raised_requests_listing', compact('companyBase64Id','employeeBase64Id'))
                            </div>
                        </div>
                    </div>

                    <!-- Approved Requests Section -->
                    <div class="tab-content" id="approvedRequests-tab">
                        <div class="tab-panel">
                        <div style="padding: 24px 0px 0px 24px;">
                            <div class="tab-panel-title">
                                <svg class="tab-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                                Approved Requests
                            </div>
                            <div class="tab-panel-subtitle">
                                Manage approved requests for this company
                            </div>
                            </div>
                            
                            <!-- Approved Raised Requests will be loaded here -->
                            <div id="approvedRequests-content" class="server-side-table-renderer">
                                @include('approved_raised_requests_listing', compact('companyBase64Id','employeeBase64Id'))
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
                            @include('closed_raised_requests_listing', compact('companyBase64Id','employeeBase64Id'))
                            </div>
                        </div>
                    </div>
                    @endcan
                </div>
            </div>

        <style>
            /* Employee Member Table Styling to Match Screenshot Theme */
            .font16 {
                font-size: 16px;
            }

            .action-link-item {
                margin-bottom: 10px;
            }

            .employee-member-table {
                width: 100% !important;
                border-collapse: separate !important;
                border-spacing: 0 !important;
                background-color: white;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            }

            .employee-member-table thead th {
                background-color: #f8f9fa !important;
                border-bottom: 2px solid #e9ecef !important;
                border-right: 1px solid #e9ecef !important;
                padding: 12px 16px !important;
                font-weight: 600 !important;
                font-size: 12px !important;
                color: #333 !important;
                text-align: left !important;
                vertical-align: middle !important;
                white-space: nowrap !important;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .employee-member-table thead th:last-child {
                border-right: none !important;
            }

            .employee-member-table tbody td {
                padding: 12px 16px !important;
                border-bottom: 1px solid #f1f3f4 !important;
                border-right: 1px solid #f1f3f4 !important;
                font-size: 13px !important;
                color: #555 !important;
                vertical-align: middle !important;
                white-space: nowrap !important;
            }

            .employee-member-table tbody td:last-child {
                border-right: none !important;
            }

            /* Even-Odd Row Colors */
            .employee-member-table tbody tr:nth-child(even) {
                background-color: #f8f9fa !important;
            }

            .employee-member-table tbody tr:nth-child(odd) {
                background-color: white !important;
            }

            .employee-member-table tbody tr:hover {
                background-color: #e3f2fd !important;
            }

            .employee-member-table tbody tr:last-child td {
                border-bottom: none !important;
            }

            /* Enhanced styling for existing theme */
            .preview-section {
                /* max-width: 1200px; */
                margin: 0 auto;
                padding: 0 1rem;
            }

            .preview-card {
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                padding: 24px;
                margin-bottom: 20px;
                border: 1px solid #e5e7eb;
                transition: box-shadow 0.2s ease;
            }

            .preview-card:hover {
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            }

            .preview-title {
                color: #374151;
                font-size: 1.25rem;
                font-weight: 600;
                margin-bottom: 10px;
                padding-bottom: 10px;
                /* border-bottom: 2px solid #e5e7eb; */
            }

            .preview-row {
                display: flex;
                flex-wrap: wrap;
                gap: 16px;
                /* margin-bottom: 16px; */
            }

            .preview-row>div {
                /* flex: 1; */
                min-width: 130px;
                max-width: calc(33.333% - 11px);
                display: flex;
                flex-direction: column;
                /* margin-bottom: 8px; */
            }

            .preview-label {
                font-weight: 600;
                color: #6b7280;
                font-size: 0.875rem;
                margin-bottom: 4px;
                text-align: left;
            }

            .preview-value {
                color: #1f2937;
                font-size: 0.95rem;
                margin-bottom: 0;
                padding: 0;
                text-align: left;
            }

            .preview-value:last-child {
                border-bottom: none;
            }

            .no-data {
                text-align: center;
                color: #6b7280;
                padding: 40px 20px;
                background: #f9fafb;
                border-radius: 8px;
                border: 1px solid #e5e7eb;
            }

            /* Responsive improvements */
            /* @media (max-width: 768px) {
                        .preview-row {
                            grid-template-columns: 1fr;
                            gap: 12px;
                        }
                        
                        .preview-card {
                            padding: 20px;
                            margin-bottom: 16px;
                        }
                        
                        .preview-title {
                            font-size: 1.1rem;
                        }
                    }

                    @media (max-width: 480px) {
                        .preview-section {
                            padding: 0 0.5rem;
                        }
                        
                        .preview-card {
                            padding: 16px;
                        }
                        
                        .preview-title {
                            font-size: 1rem;
                        }
                    } */
        </style>
    </div>
</div>

<!--  Employee Change Details Modal -->
<div class="modal custom-modal fade" id="employeeChangeDetailsModal" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-container" id="employeeChangeDetailsModalContent" style="min-width: 680px !important;">
    </div>
</div>

<!--  Leave Employee Modal -->
<div class="modal custom-modal fade" id="leaveEmployeeModal" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-container" id="leaveEmployeeModalContent" style="min-width: 680px !important;">
    </div>
</div>

<script>
    function openEmployeeMemberAddDetailsModal(type, employeeId, isMember = false) {
        let url = (type == 'add') ? "{{ route('employees.addDetails.modal') }}" : "{{ route('employees.editDetails.modal') }}";
        $.ajax({
            url: url,
            type: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            data: {
                employee_id: employeeId,
                isMember: isMember,
                type: type,
            },
            success: function(response) {
                $('#employeeChangeDetailsModalContent').html(response);
                $('#employeeChangeDetailsModal').modal('show');
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
            }
        });
    }

    function openLeaveEmployeeMemberModal(companyId, employeeId, isMember = false, memberId = null) {
        $.ajax({
            url: '{{ route('employee.leave.modal') }}',
            type: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            data: {
                companyId: companyId,
                employeeId: employeeId,
                isMember: isMember,
                memberId: memberId,
            },
            success: function(response) {
                $('#leaveEmployeeModalContent').html(response);
                $('#leaveEmployeeModal').modal('show');
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
            },
            beforeSend: function() {
                $("#spinner-loader").show();
            },
            complete: function() {
                $("#spinner-loader").hide();
            }
        });
    }
</script>

<style>
    .tab-navigation{
        width: 100% !important;
    }
</style>
