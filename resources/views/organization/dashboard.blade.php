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
    ?>
    <div class="main-dashboard">
        <div class="sm:px-4 lg:px-4" style="padding: 1rem 3.0rem;">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="card-container">
                    <!-- Preview Section -->
                    <div class="preview-section">
                        <h3 class="preview-title">{{ $companyDetails?->company_name ?? 'N/A' }}</h3>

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
                 <div class="">
                        <div class="table-preview">
                           <div class="table-container">
                                @include('employee_details_listing', compact('companyDetails'))
                           </div>
                       </div>
                 </div>
             </div>
        </div>
    </div>
</x-app-layout>
