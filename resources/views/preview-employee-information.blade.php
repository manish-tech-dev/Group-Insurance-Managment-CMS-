<x-app-layout>

    @section('title', 'Preview Company Details')
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <div class="breadcrumbs px-4">
                <a href="#" class="breadcrumb-item">Admin</a>
                <span class="breadcrumb-separator">/</span>
                <a href="#" class="breadcrumb-item">Companies</a>
                <span class="breadcrumb-separator">/</span>
                <span class="breadcrumb-current">Preview</span>
            </div>
        </div>
    </div>

    <div class="py-12 px-4">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <section class="header-operation container-fluid animated fadeIn d-flex mb-2 align-items-baseline d-print-none" bp-section="page-header">
                <h2 class="main-title">{{ ucwords($employeeDetail->company?->company_name) ?? '' }}</h2>
                <p class="subtitle">Preview policy plan details.</p>
                <p class="mb-0 ms-2 ml-2" bp-section="page-subheading-back-button">
                    <small>
                        <a href="{{ route('dashboard') }}" class="back-link">
                            <span><i class="bi bi-arrow-left-circle"></i> Back to all <span>companies</span></span>
                        </a>
                    </small>
                </p>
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
                                <div class="preview-value" style="width:200px;" >{{ $employeeDetail->company?->company_name ?? 'N/A' }}</div>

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
                                <div class="preview-value">{{ $employeeDetail->company?->city ?? 'N/A' }}</div>

                                <div class="preview-label">State:</div>
                                <div class="preview-value">{{ $employeeDetail->company?->state ?? 'N/A' }}</div>
                            </div>
                        </div>
                    @else
                        <div class="no-data">
                            <p>No company details found.</p>
                        </div>
                    @endif
                </div>

                <!-- User Details Section -->
                <div class="user-details-section mb-4">
                    @if ($employeeDetail && $employeeDetail->user)
                    <div class="preview-card">
                            <h3 class="preview-title">Employee Details</h3>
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
                        </div>
                    @else
                        <div class="no-data">
                            <p>No employee details found.</p>
                        </div>
                    @endif
                </div>
            </div>

            <style>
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
                    margin-bottom: 20px;
                    padding-bottom: 10px;
                    /* border-bottom: 2px solid #e5e7eb; */
                }

                .preview-row {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 16px;
                    margin-bottom: 16px;
                }

                .preview-row > div {
                    /* flex: 1; */
                    min-width: 150px;
                    max-width: calc(33.333% - 11px);
                    display: flex;
                    flex-direction: column;
                    margin-bottom: 8px;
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
</x-app-layout>
