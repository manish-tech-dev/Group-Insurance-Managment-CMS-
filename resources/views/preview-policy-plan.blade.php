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
                <h2 class="main-title">{{ ucwords($insuranceDetails->company_name) ?? '' }}</h2>
                        <p class="subtitle">Preview policy plan details.</p>
                            <p class="mb-0 ms-2 ml-2" bp-section="page-subheading-back-button">
                        <small>
                            <a href="{{ route('dashboard') }}" class="back-link">
                                <span><i class="bi bi-arrow-left-circle"></i> Back to all  <span>companies</span></span>
                            </a>
                        </small>
                    </p>
                </section>

                <!-- Insurance Policy Plan Preview Card -->
                <div class="preview-card">
                    <div class="preview-row">
                        <div class="preview-label">Insurer Name:</div>
                        <div class="preview-value">{{ ucwords($insuranceDetails->insurer_name) ?? '' }}</div>
                    </div>
                    
                    <div class="preview-row">
                        <div class="preview-label">Premium Amount:</div>
                        <div class="preview-value">
                           {{ $insuranceDetails->premium_amount ?? '' }}
                        </div>
                    </div>
                    
                    <div class="preview-row">
                        <div class="preview-label">Policy Number:</div>
                        <div class="preview-value">{{ strtoupper($insuranceDetails->policy_number) ?? '' }}</div>
                    </div>
                    
                    <div class="preview-row">
                        <div class="preview-label">Float Balance(CD)</div>
                        <div class="preview-value">{{ $insuranceDetails->float_balance ?? '' }}</div>
                    </div>
                    
                    <div class="preview-row">
                        <div class="preview-label">Start Date:</div>
                        <div class="preview-value">{{ $insuranceDetails->start_date ?? '' }}</div>
                    </div>
                    
                    <div class="preview-row">
                        <div class="preview-label">End Date:</div>
                        <div class="preview-value">{{ $insuranceDetails->end_date ?? '' }}</div>
                    </div>
                    
                    <div class="preview-row">
                        <div class="preview-label">TPA Name:</div>
                        <div class="preview-value">{{ ucwords($insuranceDetails->tpa_name) ?? '' }}</div>
                    </div>
                    
                    <div class="preview-row">
                        <div class="preview-label">Plan Type:</div>
                        <div class="preview-value">{{ ucwords(config('constant.policy_type')[$insuranceDetails->policy_type]) ?? '' }}</div>
                    </div>
                </div>
        </div>
    </div>
</x-app-layout>
