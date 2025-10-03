<x-app-layout>
    @section('title', 'Dashboard')
    <style>
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            /* matches screenshot font size */
            color: #333;
        }

        .custom-table th {
            text-align: left;
            padding: 12px;
            font-weight: 600;
            font-size: 13px;
            color: #555;
            text-transform: uppercase;
            border-bottom: 2px solid #eee;
        }

        .custom-table td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
        }

        /* Alternate row background */
        .custom-table tbody tr:nth-child(odd) {
            background-color: #f7f7f7;
            /* light purple shade */
        }

        .custom-table tbody tr:hover {
            background-color: #e8ecff;
        }

        /* Links styling */
        .custom-table td a {
            color: #6a5acd;
            /* purple link */
            text-decoration: none;
            margin-right: 10px;
            font-size: 13px;
        }

        .custom-table td a:hover {
            text-decoration: underline;
        }

        .custom-table td a.danger {
            color: #dc3545;
            /* red for Trash */
        }

        /* Pagination Styles */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            background-color: #f8f9fa;
            margin-top: 20px;
            border-radius: 8px;
            padding: 15px 20px;
        }

        .entries-per-page {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #555;
        }

        .entries-select {
            padding: 6px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: white;
            font-size: 14px;
            color: #333;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 8px center;
            background-repeat: no-repeat;
            background-size: 16px;
            padding-right: 32px;
        }

        .pagination-controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pagination-btn {
            padding: 8px 12px;
            border: 1px solid #ddd;
            background-color: white;
            color: #666;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .pagination-btn:hover {
            background-color: #f5f5f5;
            border-color: #ccc;
        }

        .pagination-btn.active {
            background-color: #6a5acd;
            color: white;
            border-color: #6a5acd;
        }

        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination-btn:disabled:hover {
            background-color: white;
            border-color: #ddd;
        }

        /* Header Section Styles */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            /* margin-bottom: 20px; */
            border-radius: 4px;
        }

        .add-owner-btn {
            background-color: #6a5acd;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(106, 90, 205, 0.2);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .add-owner-btn:hover {
            background-color: #5a4fcf;
            box-shadow: 0 4px 8px rgba(106, 90, 205, 0.3);
            transform: translateY(-1px);
        }

        .search-container {
            position: relative;
            width: 300px;
        }

        .search-input {
            width: 100%;
            padding: 8px 16px 8px 35px;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            font-size: 14px;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.2s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #6a5acd;
            box-shadow: 0 2px 8px rgba(106, 90, 205, 0.2);
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #666;
            pointer-events: none;
        }
    </style>
    <!-- Custom DataTables Pagination Styles -->
    <style>
       
    </style>

    <div class="py-12 main-dashboard">
        <div class="sm:px-4 lg:px-4" style="padding: 0rem 3.0rem;">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Header Section with Add Button -->
                    <div class="header-section">
                        <a href="{{ route('company.create') }}" class="add-owner-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            Add owner
                        </a>
                    </div>
                    <div>
                        <div class="table-container">
                            {{-- <table class="custom-table" id="roles-table">
                                <thead>
                                    <tr>
                                        <th>COMPANY NAME</th>
                                        <th>INDUSTRY TYPE</th>
                                        <th>EMPLOYEE TYPE</th>
                                        <th>CONTACT NO.</th>
                                        <th>EMAIL</th>
                                        <th>PIN CODE</th>
                                        <th>ACTIONS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($companyDetails as $companyDetail)
                                    <?php 
                                    // $companyId = base64_encode($companyDetail->id); 
                                    // $insurancePlanId = $companyDetail->insurance_plan_id 
                                    // ? base64_encode($companyDetail->insurance_plan_id) 
                                    // : null;

                                    ?>
                                    <tr>
                                        <td>
                                            <a href="javascript:void(0)">{{ ucwords($companyDetail->company_name) }}</a>
                                        </td>
                                        <td><?php
                                            // if($companyDetail->industry_type=='it/bpo'){
                                            //     echo 'IT/BPO';
                                            // }else{
                                            //     echo strtoupper($companyDetail->industryType?->industry_name);
                                            // }
                                            ?>
                                        </td>
                                        <td>{{ strtoupper($companyDetail->employee_type) }}</td>
                                        <td>{{ $companyDetail->company_phone }}</td>
                                        <td>{{ $companyDetail->user?->email }}</td>
                                        <td>{{ $companyDetail->pin_code }}</td>
                                        <td>
                                            <a href="{{ route('company.preview', $companyId) }}"><i class="bi bi-eye"></i> Preview</a>
                                            <a href="{{ route('company.edit', $companyId) }}"><i class="bi bi-pencil"></i> Edit</a>
                                            @if($companyDetail->insurance_plan_id)
                                            <a href="{{ route('policyPlan.edit',  $insurancePlanId) }}"><i class="bi bi-pencil"></i> Edit Plan</a>
                                            <a href="{{ route('policyPlan.preview', $insurancePlanId) }}"><i class="bi bi-eye"></i> View Plan</a>
                                            <a href="{{ route('employee.add', $companyId) }}"><i class="bi bi-plus"></i>Add Employee</a>
                                            @else
                                            <a href="{{ route('policyPlan.create', $companyId) }}"><i class="bi bi-plus"></i> Add Plan</a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table> --}}
                            <div class="tab-content active">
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
                                            @include('company_details_listing')
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- jQuery and DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#roles-table').DataTable({
                "pageLength": 5,
                "lengthMenu": [
                    [5, 10, 25, 50, 100],
                    [5, 10, 25, 50, 100]
                ],
                "language": {
                    //  "lengthMenu": "_MENU_ entries per page",
                    "search": "",
                    "searchPlaceholder": "Search...",
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "infoEmpty": "Showing 0 to 0 of 0 entries",
                    //  "infoFiltered": "(filtered from _MAX_ total entries)",
                    "paginate": {
                        "previous": "‹",
                        "next": "›"
                    }
                },
                //  "dom": '<"top"lf>rt<"bottom"ip><"clear">',
                //  "pagingType": "simple_numbers",
                "responsive": true,
                "columnDefs": [{
                        "orderable": false,
                        "targets": 6
                    } // Disable sorting on Actions column
                ]
            });
        });
    </script>
</x-app-layout>
