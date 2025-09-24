<x-app-layout>
    @section('title', 'Company Creation')
    <?php 
        $industryTypes = $industryTypes ?? [];
        $employeeTypes = config('constant.employee_type') ?? []; 
        $companyDetail = $companyDetail ?? null;
        $title = 'Add';
        $selectedIndustryType = $selectedEmployeeType = $requestId = $userId = $companyName = '';
        if($companyDetail){
            $requestId = $companyDetail->id;
            $userId = $companyDetail->user_id;
            $companyName = $companyDetail->company_name;
            $selectedIndustryType = $companyDetail->industry_id;
            $selectedEmployeeType = $companyDetail->employee_type;
            $companyAddress = $companyDetail->company_address;
            $pinCode = $companyDetail->pin_code;
            $city = strtoupper($companyDetail->city);
            $state = strtoupper($companyDetail->state);
            $companyPhone = $companyDetail->company_phone;
            $companyEmail = $companyDetail->company_email;
            $title = 'Edit';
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
                <span class="breadcrumb-current">{{ $title }}</span>
            </div>
        </div>
    </div>

    <div class="py-12 px-4">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <section class="header-operation container-fluid animated fadeIn d-flex mb-2 align-items-baseline d-print-none" bp-section="page-header">
                <h2 class="main-title">{{ $companyName ? ucwords($companyName) : 'Companies' }}</h2>
                        <p class="subtitle">{{ $title }} company.</p>
                            <p class="mb-0 ms-2 ml-2" bp-section="page-subheading-back-button">
                        <small>
                            <a href="{{ route('dashboard') }}" class="back-link">
                                <span><i class="bi bi-arrow-left-circle"></i> Back to all  <span>companies</span></span>
                            </a>
                        </small>
                    </p>
                </section>
            <div class="form-container">

                <form id="companyDetailsForm" class="form-item-container" novalidate>
                    <input type="hidden" name="request_id" id="request_id" value="{{ $requestId ?? '' }}">
                    <input type="hidden" name="user_id" id="user_id" value="{{ $userId ?? '' }}">
                    <!-- Company Name -->
                    <div class="form-section input-item-container">
                        <label for="company_name" class="form-label">
                            Company Name <span class="required">*</span>
                        </label>
                        <input type="text" id="company_name" value="{{ $companyName ?? '' }}" name="company_name" class="form-input form-input-item" placeholder="Enter company name" required>
                        <div class="invalid-feedback input-error-message" id="company_name_error">
                            Please enter company name.
                        </div>
                    </div>

                    <!-- Industry Type and Employee Type in one row -->
                    <div class="form-row">
                        <div class="form-section input-item-container">
                            <label for="industry_type" class="form-label">
                                Industry Type <span class="required">*</span>
                            </label>
                            <select id="industry_type" name="industry_type" class="form-select form-input-item" required>
                                <option value="" disabled {{ $selectedIndustryType ? '' : 'selected' }}>Select an industry type</option>
                                @foreach($industryTypes as $type)
                                    <option value="{{ $type->id }}" {{ strtolower($selectedIndustryType) == strtolower($type->id) ? 'selected' : '' }}>{{ strtoupper($type->industry_name) }}</option>
                                @endforeach

                            </select>
                            <div class="invalid-feedback input-error-message" id="industry_type_error">
                                Please select an industry type.
                            </div>
                        </div>
                        <div class="form-section input-item-container">
                            <label for="employee_type" class="form-label">
                                Employee Type <span class="required">*</span>
                            </label>
                            <select id="employee_type" name="employee_type" class="form-select form-input-item" required>
                                <option value="" disabled {{ $selectedEmployeeType ? '' : 'selected' }}>Select employee type</option>
                                @foreach($employeeTypes as $type)
                                    <option value="{{ $type }}" {{ strtolower($selectedEmployeeType) == strtolower($type) ? 'selected' : '' }}>{{ strtoupper($type) }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback input-error-message" id="employee_type_error">
                                Please select an employee type.
                            </div>
                        </div>
                    </div>

                    <!-- Address Line 1 -->
                    <div class="form-section input-item-container">
                        <label for="company_address" class="form-label">
                            Address Line <span class="required">*</span>
                        </label>
                        <textarea id="company_address" value="{{ $companyAddress ?? '' }}" name="company_address" class="form-textarea form-input-item" placeholder="Enter address line 1" required>{{ $companyAddress ?? '' }}</textarea>
                        <div class="invalid-feedback input-error-message" id="company_address_error">
                            Please enter address line.
                        </div>
                    </div>

                    <!-- Pin Code and Company Phone in one row -->
                    <div class="form-row">
                        <div class="form-section input-item-container">
                            <label for="pin_code" class="form-label">
                                Pin Code <span class="required">*</span>
                            </label>
                            <div class="number-input">
                                <input type="text" id="pin_code" value="{{ $pinCode ?? '' }}" name="pin_code" class="form-input form-input-item" placeholder="Enter pin code" required>
                                <div class="invalid-feedback input-error-message" id="pin_code_error">
                                    Please enter pin code.
                                </div>
                            </div>
                        </div>
                        <div class="form-section input-item-container">
                            <label for="company_phone" class="form-label">
                                Company Phone Number <span class="required">*</span>
                            </label>
                            <input type="tel" id="company_phone" value="{{ $companyPhone ?? '' }}" name="company_phone" class="form-input form-input-item" placeholder="Enter company phone number" required>
                            <div class="invalid-feedback input-error-message" id="company_phone_error">
                                Please enter company phone number.
                            </div>
                        </div>
                    </div>

                    <!-- City -->
                    <div class="form-row">
                        <div class="form-section input-item-container">
                            <label for="city" class="form-label">
                                City <span class="required">*</span>
                            </label>
                            <input type="text" id="city" value="{{ $city ?? '' }}" name="city" class="form-input form-input-item" placeholder="Enter city" readonly required>
                            <div class="invalid-feedback input-error-message" id="city_error">
                                Please enter city.
                            </div>
                        </div>
                          <!-- state -->
                        <div class="form-section input-item-container">
                            <label for="state" class="form-label">
                                State <span class="required">*</span>
                            </label>
                            <input type="text" id="state" value="{{ $state ?? '' }}" name="state" class="form-input form-input-item" placeholder="Enter state" readonly required>
                            <div class="invalid-feedback" id="state_error">
                                Please enter state.
                            </div>
                        </div>
                    </div>
                    
                    <!-- Company Email -->
                    <div class="form-section input-item-container">
                        <label for="company_email" class="form-label">
                            Company Email ID <span class="required">*</span>
                        </label>
                        <input type="email" id="company_email" value="{{ $companyEmail ?? '' }}" name="company_email" class="form-input form-input-item" placeholder="Enter company email" required>
                        <div class="invalid-feedback" id="company_email_error">
                            Please enter company email.
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="button" class="btn btn-primary" onclick="submitCompanyDetailsForm()">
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
        var timeout;
        $(document).ready(function () {
            var element = document.getElementById('pin_code');
            $('#pin_code').on('keyup', function () {
                clearTimeout(timeout);
                var pinCode = $(this).val();
                timeout = setTimeout(function () {
                    clearError(element);

                    if (!pinCode) {
                        showError(element, 'pin_code_error', 'Please enter pin code.');
                        return;
                    }

                    if (isNaN(pinCode)) {
                        showError(element, 'pin_code_error', 'Pin code must be a number.');
                        return;
                    }

                    if (pinCode.length !== 6) {
                        showError(element, 'pin_code_error', 'Pin code must be exactly 6 digits.');
                        return;
                    }
                    fetchCityState(pinCode);

                }, 1000);
            });
        });

        // fetch city and state from pin code
        function fetchCityState(pin_code) {
            $.ajax({
                url: '{{ route('company.getCityState') }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: {pincode: pin_code},
                success: function(response) {
                    if(response.success){
                        $('#city').val(response.city);
                        $('#state').val(response.state);
                        clearError(document.getElementById('pin_code'));
                        clearError(document.getElementById('city'));
                        clearError(document.getElementById('state'));
                    }else{
                        showError(document.getElementById('pin_code'), 'pin_code_error', 'Invalid pin code.');
                        $('#city').val('');
                        $('#state').val('');
                    }
                }
            });
        } 

        function submitCompanyDetailsForm() {
            // if (validateCompanyDetailsForm()) {
                $formData = $('#companyDetailsForm').serialize();
                console.log($formData);
                $.ajax({
                    url: '{{ route('company.store') }}',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN' : '{{csrf_token()}}'
                    },
                    data: $formData,
                    success: function(response) {
                        if(response.success){
                            toastr.success(response.message, 'Success', {
                            timeOut: 2000, // toast display time
                            onHidden: function() {
                                window.location.href = '{{ route("dashboard") }}';
                            }
                        });
                        }else{
                            if(response.errors) {
                                $.each(response.errors, function(field, messages) {
                                    const element = document.getElementById(field);
                                    const errorId = field + '_error';
                                    showError(element, errorId, messages[0]);
                                });
                                toastr.error(response.message, 'Error');
                            }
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
            // }
        }

        function validateCompanyDetailsForm() {
            let isValid = true;
            clearAllErrors();
            // Validate Company Email
            const companyEmail = document.getElementById('company_email');
            if (!companyEmail.value) {
                showError(companyEmail, 'company_email_error');
                isValid = false;
            }
            // Validate Company Phone
            const companyPhone = document.getElementById('company_phone');
            if (!companyPhone.value) {
                showError(companyPhone, 'company_phone_error');
                isValid = false;
            }
            // Validate City
            const city = document.getElementById('city');
            if (!city.value) {
                showError(city, 'city_error');
                isValid = false;
            }
            // Validate State
            const state = document.getElementById('state');
            if (!state.value) {
                showError(state, 'state_error');
                isValid = false;
            }
            // Validate Pin Code
            const pinCode = document.getElementById('pin_code');
            if (!pinCode.value) {
                showError(pinCode, 'pin_code_error');
                isValid = false;
            }
            // Validate Employee Type
            const employeeType = document.getElementById('employee_type');
            if (!employeeType.value) {
                showError(employeeType, 'employee_type_error');
                isValid = false;
            }
            // Validate Industry Type
            const industryType = document.getElementById('industry_type');
            if (!industryType.value) {
                showError(industryType, 'industry_type_error');
                isValid = false;
            }
            // Validate Company Name
            const companyName = document.getElementById('company_name');
            if (!companyName.value) {
                showError(companyName, 'company_name_error');
                isValid = false;
            }
            // Validate Company Address
            const companyAddress = document.getElementById('company_address');
            if (!companyAddress.value) {
                showError(companyAddress, 'company_address_error');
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
