<x-app-layout>

    @section('title', 'Preview Company Details')
    <?php 
        $industryType = '';
        if($companyDetail){
            $industryType = $companyDetail->industry_type;
        }
    ?>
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
                <h2 class="main-title">{{ ucwords($companyDetail->company_name) ?? 'Companies' }}</h2>
                        <p class="subtitle">Preview company details.</p>
                            <p class="mb-0 ms-2 ml-2" bp-section="page-subheading-back-button">
                        <small>
                            <a href="{{ route('dashboard') }}" class="back-link">
                                <span><i class="bi bi-arrow-left-circle"></i> Back to all  <span>companies</span></span>
                            </a>
                        </small>
                    </p>
            </section>
            <!-- Company Details Preview Card -->
            <div class="preview-card">
                <div class="preview-row">
                    <div class="preview-label">Company Name:</div>
                    <div class="preview-value">{{ ucwords($companyDetail->company_name) ?? '' }}</div>
                </div>
                
                <div class="preview-row">
                    <div class="preview-label">Industry Type:</div>
                    <div class="preview-value">
                        @if($industryType == 'it/bpo')
                            IT/BPO
                        @else
                            {{ strtoupper($industryType) }}
                        @endif
                    </div>
                </div>
                
                <div class="preview-row">
                    <div class="preview-label">Employee Type:</div>
                    <div class="preview-value">{{ strtoupper($companyDetail->employee_type) ?? '' }}</div>
                </div>
                
                <div class="preview-row">
                    <div class="preview-label">Address Line:</div>
                    <div class="preview-value">{{ $companyDetail->company_address }}</div>
                </div>
                
                <div class="preview-row">
                    <div class="preview-label">Pin Code:</div>
                    <div class="preview-value">{{ $companyDetail->pin_code ?? '' }}</div>
                </div>
                
                <div class="preview-row">
                    <div class="preview-label">Company Phone Number:</div>
                    <div class="preview-value">{{ $companyDetail->company_phone ?? '' }}</div>
                </div>
                
                <div class="preview-row">
                    <div class="preview-label">City:</div>
                    <div class="preview-value">{{ ucwords($companyDetail->city) ?? '' }}</div>
                </div>
                
                <div class="preview-row">
                    <div class="preview-label">State:</div>
                    <div class="preview-value">{{ ucwords($companyDetail->state) ?? '' }}</div>
                </div>
                
                <div class="preview-row">
                    <div class="preview-label">Company Email ID:</div>
                    <div class="preview-value">{{ $companyDetail->company_email }}</div>
                </div>
                
                <div class="preview-row">
                    <div class="preview-label">Created:</div>
                    <div class="preview-value">{{ $companyDetail->created_at->format('d M Y, H:i') }}</div>
                </div>
                
                <div class="preview-row">
                    <div class="preview-label">Updated:</div>
                    <div class="preview-value">{{ $companyDetail->updated_at->format('d M Y, H:i') }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
