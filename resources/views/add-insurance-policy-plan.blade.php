<x-app-layout>
@section('title', 'Add Insurance Policy Plan')

<?php  
    $insurers = $insurers ?? []; 
    $tpaDetails = $tpaDetails ?? []; 
    $companyId = $companyId ?? null;
    $insuranceDetails = $insuranceDetails ?? null;
    $planType = config('constant.policy_type') ?? [];
    $insuranceInsurer =  $insuranceTpa = $insuranceType = null;  
    $title = 'Add';     
    $insurancePolicyDocument = [];
    if($insuranceDetails){
        $insuranceId = $insuranceDetails->id;
        $insurancePolicyNumber = $insuranceDetails->policy_number;
        $insuranceType = $insuranceDetails->policy_type;
        $insuranceTpa = $insuranceDetails->tpa_id;
        $insuranceStartDate = $insuranceDetails->start_date;
        $insuranceEndDate = $insuranceDetails->end_date;
        $insurancePremiumAmount = $insuranceDetails->premium_amount;
        $insuranceFloatBalance = $insuranceDetails->float_balance;
        $insuranceInsurer = $insuranceDetails->insurer_id;
        $title = 'Edit';
        $insurancePolicyDocument = json_decode($insuranceDetails->policy_document, true);
    }
?>
<style>
      .policy_file_input_container {
            border: 2px dashed #ced4da;
            border-radius: 5px;
            padding: 7px;
            text-align: center;
            cursor: pointer;
            background: #fff;
            transition: all 0.3s ease;
            font-size: 14px;
            display: flex;
            justify-content: left;
            gap: 10px;
            align-items: center;
            padding-left: 20px;
        }

        .policy_file_input_container:hover {
            border-color: #007bff;
            background: #f8f9ff;
        }

        .policy_file_input_container i {
            font-size: 24px;
            color: #6c757d;
        }

        .policy_file_input_container p {
            margin: 0;
            color: #6c757d;
            font-size: 14px;
        }

        .policy_file_input_container.uploaded {
            border-color: #28a745 !important;
            background: #d4edda;
        }

        .policy_file_input_container.is-invalid {
            border-color: #dc3545 !important;
            background: #f8d7da;
        }
</style>
<!-- Page Header -->
<div class="page-header">
    <div class="header-content">
        <div class="breadcrumbs px-4">
            <a href="#" class="breadcrumb-item">Admin</a>
            <span class="breadcrumb-separator">/</span>
            <a href="#" class="breadcrumb-item">Companies</a>
            <span class="breadcrumb-separator">/</span>
            <span class="breadcrumb-current">{{$title}} Insurance Policy Plan</span>
        </div>
    </div>
</div>

<div class="py-12 px-4">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <section class="header-operation container-fluid animated fadeIn d-flex mb-2 align-items-baseline d-print-none" bp-section="page-header">
            <h2 class="main-title">{{ $companyName }}</h2>
                    <p class="subtitle">{{$title}} Insurance Policy Plan</p>
                        <p class="mb-0 ms-2 ml-2" bp-section="page-subheading-back-button">
                    <small>
                        <a href="{{ route('dashboard') }}" class="back-link">
                            <span><i class="bi bi-arrow-left-circle"></i> Back to all  <span>companies</span></span>
                        </a>
                    </small>
                </p>
            </section>
        <div class="form-container">

            <form id="addInsurancePolicyPlanForm"  enctype="multipart/form-data" class="form-item-container" novalidate >
                <input type="hidden" name="company_id" value="{{ $companyId }}">
                <input type="hidden" name="insurance_id" value="{{ $insuranceDetails->id ?? '' }}">
                <input type="hidden" id="policy_file_upload_status" name="policy_file_upload_status" value="{{ $insuranceDetails && $insurancePolicyDocument['uploaded_path'] ? 'true' : 'false' }}">
                <div class="form-row">
                    <!-- Insurer Name -->
                    <div class="form-section input-item-container">
                        <label for="insurer_item" class="form-label">
                            Insurer Name <span class="required">*</span>
                        </label>
                        <select id="insurer_item" name="insurer_item" class="form-select form-input-item" required>
                            <option value="" disabled selected>Select an insurer</option>
                            @foreach($insurers as $insurer)
                                <option value="{{ $insurer->id }}" {{ $insuranceInsurer == $insurer->id ? 'selected' : '' }}>{{ strtoupper($insurer->insurer_name) }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback input-error-message" id="insurer_item_error">
                            Please select an insurer.
                        </div>
                    </div>
                    <!-- Premium Amount -->
                    <div class="form-section input-item-container">
                        <label for="premium_amount" class="form-label">
                            Premium Amount <span class="required">*</span>
                        </label>
                        <input type="number" id="premium_amount" value="{{ $insuranceDetails->premium_amount ?? '' }}" name="premium_amount" class="form-input form-input-item" placeholder="Enter premium amount" required>
                        <div class="invalid-feedback input-error-message" id="premium_amount_error">
                            Please enter premium amount.
                        </div>
                    </div>
                </div>

                <!-- Premium Amount and Policy Number in one row -->
                <div class="form-row">
                    <!-- Policy Number -->
                    <div class="form-section input-item-container">
                        <label for="policy_number" class="form-label">
                            Policy Number <span class="required">*</span>
                        </label>
                        <input type="text" id="policy_number" name="policy_number" value="{{ $insuranceDetails->policy_number ?? '' }}" class="form-input form-input-item" placeholder="Enter policy number" required>
                        <div class="invalid-feedback input-error-message" id="policy_number_error">
                            Please enter policy number.
                        </div>
                    </div>

                       <!-- Float Balance(CD) -->
                    <div class="form-section input-item-container">
                        <label for="float_balance" class="form-label">
                            Float Balance(CD) <span class="required">*</span>
                        </label>
                        <input type="number" id="float_balance" name="float_balance" value="{{ $insuranceDetails->float_balance ?? '' }}" class="form-input form-input-item" placeholder="Enter float balance" required>
                        <div class="invalid-feedback input-error-message" id="float_balance_error">
                            Please enter float balance.
                        </div>
                    </div>
                </div>

                <!-- Start Date and End Date in one row -->
                <div class="form-row">
                    <div class="form-section input-item-container">
                        <label for="start_date" class="form-label">
                            Start Date <span class="required">*</span>
                        </label>
                        <input type="date" id="start_date" name="start_date" value="{{ $insuranceDetails->start_date ?? '' }}" class="form-input form-input-item" required>
                        <div class="invalid-feedback input-error-message" id="start_date_error">
                            Please select start date.
                        </div>
                    </div>
                    <div class="form-section input-item-container">
                        <label for="end_date" class="form-label">
                            End Date <span class="required">*</span>
                        </label>
                        <input type="date" id="end_date" name="end_date" value="{{ $insuranceDetails->end_date ?? '' }}" class="form-input form-input-item" required>
                        <div class="invalid-feedback input-error-message" id="end_date_error">
                            Please select end date.
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <!-- TPA Name -->
                    <div class="form-section input-item-container">
                        <label for="tpa_item" class="form-label">
                            TPA Name <span class="required">*</span>
                        </label>
                        <select id="tpa_item" name="tpa_item" class="form-select form-input-item" required>
                            <option value="" disabled selected>Select TPA name</option>
                            @foreach($tpaDetails as $tpaDetail)
                                <option value="{{ $tpaDetail->id }}" {{ $insuranceTpa == $tpaDetail->id ? 'selected' : '' }}>{{ strtoupper($tpaDetail->tpa_name) }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback input-error-message" id="tpa_item_error">
                            Please select TPA name.
                        </div>
                    </div>

                    <!-- Plan Type -->
                    <div class="form-section input-item-container">
                        <label for="policy_type" class="form-label">
                            Plan Type <span class="required">*</span>
                        </label>
                        <select id="policy_type" name="policy_type" class="form-select form-input-item" required>
                            <option value="" disabled selected>Select plan type</option>
                            @foreach($planType as $key => $value)
                                <option value="{{ $key }}" {{ $insuranceType == $key ? 'selected' : '' }}>{{ $value }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback input-error-message" id="policy_type_error">
                            Please select plan type.
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-section input-item-container">
                        <label for="policy_file" class="form-label">
                            Master Policy File <span class="required">*</span>
                        </label>
                        <div class="policy_file_input_container {{ $insuranceDetails && $insurancePolicyDocument['uploaded_path'] ? 'uploaded' : '' }}" id="policy_file_container" onclick="document.getElementById('policy_file').click()" title="Click to upload JPG, PNG, JPEG, PDF file">
                            <i class="fa fa-cloud-upload"></i>
                            <p>{{ $insuranceDetails && $insurancePolicyDocument['original_name'] ? $insurancePolicyDocument['original_name'] : 'Click to Upload Policy Document' }}</p>
                        </div>  
                        <input type="file" class="form-control hidden" id="policy_file" name="policy_file" accept=".pdf,.jpg,.jpeg,.png" onchange="handlePolicyFileUpload(this)" required>
                        <small class="form-text">Accepted formats: PDF (Max size: 5MB)</small>
                        <div class="invalid-feedback" id="policy_file_error">
                            Please Upload a valid Policy Document.
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="button" class="btn btn-primary" onclick="submitCompanyInsuranceDetailsForm()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17,21 17,13 7,13 7,21"></polyline>
                            <polyline points="7,3 7,8 15,8"></polyline>
                        </svg>
                        Submit
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

    function handlePolicyFileUpload(obj) {
        const file = obj.files[0];
        const inputId = obj.id;
        const errorClass = inputId + '_error';
        const container = document.getElementById(inputId + '_container');
        clearError(container);

        if (file) {
            let is_uploaded = true;
            if (!['application/pdf'].includes(file.type)) {
                is_uploaded = false;
                showError(container, errorClass, 'Please upload a valid file format for policy document.');
            }
            if (file.size > 5 * 1024 * 1024) {
                is_uploaded = false;
                showError(container, errorClass, 'Please upload a file size less than 5MB for policy document.');
            }
            if (is_uploaded) {
                obj.parentElement.querySelector('.policy_file_input_container i').classList.replace('fa-cloud-upload','fa-check-circle');
                obj.parentElement.querySelector('.policy_file_input_container p').textContent = file.name;
                obj.parentElement.querySelector('.policy_file_input_container').classList.add('uploaded');
                document.getElementById('policy_file_upload_status').value = 'false';
            } else {
                obj.parentElement.querySelector('.policy_file_input_container i').classList.replace('fa-check-circle','fa-cloud-upload');
                obj.parentElement.querySelector('.policy_file_input_container p').textContent = 'Click to Upload Policy Document';
                obj.parentElement.querySelector('.policy_file_input_container').classList.remove('uploaded');
                obj.parentElement.querySelector('.policy_file_input_container').classList.add('is-invalid');
            }
        } else {
            showError(container, errorClass, 'Please Upload a valid policy document.');
        }
    }

    function submitCompanyInsuranceDetailsForm() {
        if (validateCompanyInsuranceDetailsForm()) {
            var formElement = document.getElementById('addInsurancePolicyPlanForm');
            var formData = new FormData(formElement);
            $.ajax({
                url: '{{ route('policyPlan.store') }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN' : '{{csrf_token()}}'
                },
                data: formData,
                processData: false,  
                contentType: false, 
                success: function(response) {
                    if(response.success){
                        toastr.success(response.message, 'Success', {
                        timeOut: 2000, // toast display time
                        onHidden: function() {
                            window.location.href = '{{ route("dashboard") }}';
                        }
                    });
                    }else{
                        toastr.error(response.message, 'Error');
                    }
                },
                error: function(xhr, status, error) {
                    if(xhr.status === 422) {
                        const response = JSON.parse(xhr.responseText);
                        if(response.errors) {
                            $.each(response.errors, function(field, messages) {
                                const element = document.getElementById(field);
                                const errorId = field + '_error';
                                showError(element, errorId, messages[0]);
                            });
                            toastr.error(response.message, 'Error');
                        }
                    } else {
                        console.log('Error:', error);
                        toastr.error(error, 'Error');
                    }
                },
                beforeSend: function() {
                    $("#spinner-loader").show();
                },
                complete: function() {
                    $("#spinner-loader").hide();
                }
            });
        }
    }

    function validateCompanyInsuranceDetailsForm() {
        let isValid = true;
        clearAllErrors();
        // Validate Company Email
        const insurerName = document.getElementById('insurer_item');
        if (!insurerName.value) {
            showError(insurerName, 'insurer_item_error');
            isValid = false;
        }
        // Validate Company Phone
        const premiumAmount = document.getElementById('premium_amount');
        if (!premiumAmount.value) {
            showError(premiumAmount, 'premium_amount_error');
            isValid = false;
        }
        // Validate City
        const policyNumber = document.getElementById('policy_number');
        if (!policyNumber.value) {
            showError(policyNumber, 'policy_number_error');
            isValid = false;
        }
        // Validate State
        const floatBalance = document.getElementById('float_balance');
        if (!floatBalance.value) {
            showError(floatBalance, 'float_balance_error');
            isValid = false;
        }
        // Validate Pin Code
        const startDate = document.getElementById('start_date');
        if (!startDate.value) {
            showError(startDate, 'start_date_error');
            isValid = false;
        }
        // Validate Employee Type
        const endDate = document.getElementById('end_date');
        if (!endDate.value) {
            showError(endDate, 'end_date_error');
            isValid = false;
        }
        // Validate Industry Type
        const tpaName = document.getElementById('tpa_item');
        if (!tpaName.value) {
            showError(tpaName, 'tpa_item_error');
            isValid = false;
        }
        // Validate Company Name
        const planType = document.getElementById('policy_type');
        if (!planType.value) {
            showError(planType, 'policy_type_error');
            isValid = false;
        }

        // Validate Policy File
        const policyFile = document.getElementById('policy_file_container');
        if (!policyFile.classList.contains('uploaded')) {
            document.getElementById('policy_file_container').classList.add('is-invalid');
            isValid = false;
        }

        if (isValid == false) {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
        return isValid;
    }
</script>
</x-app-layout>
