<x-app-layout>
    @section('title', 'Employee Account Request')
    <?php 
        $relationshipTypes = config('constant.relationship_type') ?? [];
        $genderTypes = config('constant.gender_type') ?? [];
        $companyId = $companyId ?? '';
        $companyName = $companyName ?? '';
        $policyType = $policyType ?? '';
        $allowMaxEmployeeMembers = config('constant.allow_max_employee_members')[$policyType] ?? 0; 
        $allowMaxEmployeeMembers = $allowMaxEmployeeMembers - 1;
        $allowRelationshipWithEmployee = config('constant.allow_relationship_with_employee')[$policyType] ?? [];
    ?>
    <style>
        #add_employee_member_container span{
            font-size: 14px;
            /* font-weight: 500; */
        }
        #add_employee_member_container a{
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
        }
        #add_employee_member_container a:hover{
            color: #0056b3;
        }
        .item_disabled{
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <div class="breadcrumbs px-4">
                <a href="#" class="breadcrumb-item">Add</a>
                <span class="breadcrumb-separator">/</span>
                <a href="#" class="breadcrumb-item">Employee Management</a>
                <span class="breadcrumb-separator">/</span>
                <span class="breadcrumb-current">Create Employee Account Request</span>
            </div>
        </div>
    </div>

    <div class="py-12 px-4">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <section class="header-operation container-fluid animated fadeIn d-flex mb-2 align-items-baseline d-print-none" bp-section="page-header">
                <h2 class="main-title">{{ $companyName ? ucwords($companyName) : 'Employee Management' }}</h2>
                        <p class="subtitle">Add employee.</p>
                            <p class="mb-0 ms-2 ml-2" bp-section="page-subheading-back-button">
                        <small>
                            <a href="{{ route('dashboard') }}" class="back-link">
                                <span><i class="bi bi-arrow-left-circle"></i> Back to all  <span>Employee Management</span></span>
                            </a>
                        </small>
                    </p>
                </section>
            <div class="form-container">
                <form id="EmployeeDetailsForm" class="form-item-container" novalidate>
                    <input type="hidden" name="company_id" id="company_id" value="{{ $companyId ?? '' }}">
                    <div class="form-row">
                        <!-- Employee Name -->
                        <div class="form-section input-item-container">
                            <label for="employee_name" class="form-label">
                                Employee Name <span class="required">*</span>
                            </label>
                            <input type="text" id="employee_name" value="" name="employee_name" class="form-input form-input-item" placeholder="Enter employee name" required>
                            <div class="invalid-feedback input-error-message" id="employee_name_error">
                                Please enter employee name.
                            </div>
                        </div>
                        {{-- Employee Email --}}
                        <div class="form-section input-item-container">
                            <label for="employee_email" class="form-label">
                                Employee Email <span class="required">*</span>
                            </label>
                            <input type="email" id="employee_email" value="" name="employee_email" class="form-input form-input-item" placeholder="Enter employee email" required>
                            <div class="invalid-feedback input-error-message" id="employee_email_error">
                                Please enter employee email.
                            </div>
                        </div>
                    </div>

                    <!-- Industry Type and Employee Type in one row -->
                    <div class="form-row">
                        <div class="form-section input-item-container">
                            <label for="employee_phone" class="form-label">
                                Employee Phone Number <span class="required">*</span>
                            </label>
                            <input type="tel" id="employee_phone" value="" name="employee_phone" class="form-input form-input-item" placeholder="Enter employee phone number" required>
                            <div class="invalid-feedback input-error-message" id="employee_phone_error">
                                Please enter employee phone number.
                            </div>
                        </div>
                        <div class="form-section input-item-container">
                            <label for="employee_gender" class="form-label">
                                Employee Gender <span class="required">*</span>
                            </label>
                            <select id="employee_gender" name="employee_gender" class="form-select form-input-item" required>
                                <option value="" selected>Select employee gender</option>
                                @foreach(config('constant.gender_type') as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback input-error-message" id="employee_gender_error">
                                Please select an employee gender.
                            </div>
                        </div>
                    </div>

                     <!-- Employee Designation and Employee Type in one row -->
                     <div class="form-row">

                        {{-- Employee ID --}}
                        <div class="form-section input-item-container">
                            <label for="employee_id" class="form-label">
                                Employee ID <span class="required">*</span>
                            </label>
                            <input type="text" id="employee_id" value="" name="employee_id" class="form-input form-input-item" placeholder="Enter employee ID" required>
                            <div class="invalid-feedback input-error-message" id="employee_id_error">
                                Please enter employee ID.
                            </div>
                        </div>
                        
                        <div class="form-section input-item-container">
                            <label for="employee_dob" class="form-label">
                                Employee DOB <span class="required">*</span>
                            </label>
                            <input type="date" id="employee_dob" min="{{ date('Y-m-d', strtotime('-100 years')) }}" max="{{ date('Y-m-d', strtotime('-18 years')) }}" value="" name="employee_dob" class="form-input form-input-item" placeholder="Enter employee DOB" required>
                            <div class="invalid-feedback input-error-message" id="employee_dob_error">
                                Please enter employee DOB.
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-section input-item-container">
                            <label for="employee_joining_date" class="form-label">
                                Employee Joining Date <span class="required">*</span>
                            </label>
                            <input type="date" id="employee_joining_date" value="" name="employee_joining_date" class="form-input form-input-item" placeholder="Enter employee joining date" required>
                            <div class="invalid-feedback input-error-message" id="employee_joining_date_error">
                                Please enter employee joining date.
                            </div>
                        </div>
                    </div>

                    <div class="form-section input-item-container">
                        <div class="d-flex align-items-center gap-2" id="add_employee_member_container">
                            <span class="">Add Employee Member</span>
                            <a href="javascript:void(0)" id="add_employee_member_btn" class="action-link action-link-item {{ $allowMaxEmployeeMembers == 0 ? 'item_disabled' : '' }}"> <i class="bi bi-plus-circle"></i> Add Member</a>
                        </div>
                    </div>

                    <div id="employee_member_details_container" class="mt-4">

                    </div>
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="button" class="btn btn-primary" onclick="submitEmployeeDetailsForm()">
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

    <style>
        body{
            counter-reset: step-counter 0; 
        }
        #employee_member_details_container .employee_member_details_form{
            font-size: 16px;
            font-weight: 500;
            color: #666;
            margin-right: 10px;
        }
        #employee_member_details_container .member_heading::before{
            content: counter(step-counter) ".";
            counter-increment: step-counter;
        }
        #employee_member_details_container .step-counter{
            font-size: 1.2rem;
            font-weight: 500;
            color: #666;
            margin-right: 10px;
        }
    </style>
    <script>
        function submitEmployeeDetailsForm() {
            if (validateEmployeeDetailsForm()) {
                $formData = $('#EmployeeDetailsForm').serialize();
                console.log($formData);
                $.ajax({
                    url: '{{ route('employee.store') }}',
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
                                    console.log(field);
                                    const regex = /\bmembers?\b/i; // matches "member" or "members"
                                    if(regex.test(field)){
                                        let parts = field.split(".");
                                        const element = document.getElementById(parts[2]+"_"+parts[1]);
                                        const errorId = parts[2] + '_error_' + parts[1];
                                        showError(element, errorId, messages[0]);
                                    } else {
                                        const element = document.getElementById(field);
                                        const errorId = field + '_error';
                                        showError(element, errorId, messages[0]);
                                    }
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
        function validateEmployeeDetailsForm() {
            let isValid = true;
            let maxChildAgeDate = '{{config('constant.children_age_limit')}}';
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            var phoneRegex = /^[0-9\-\(\)\s]+$/;
            clearAllErrors();
            // Validate Employee Name
            const employeeName = document.getElementById('employee_name');
            var allowRelationshipWithEmployee = @json($allowRelationshipWithEmployee);
            if (!employeeName.value) {
                showError(employeeName, 'employee_name_error');
                isValid = false;
            }
            // Validate Employee Email
            const employeeEmail = document.getElementById('employee_email');
            if (!employeeEmail.value) {
                showError(employeeEmail, 'employee_email_error');
                isValid = false;
            }

            if(employeeEmail.value != '' && employeeEmail.value != null && !emailRegex.test(employeeEmail.value)){
                showError(employeeEmail, 'employee_email_error', 'Please enter a valid email address.');
                isValid = false;
            }
            // Validate Employee Phone
            const employeePhone = document.getElementById('employee_phone');
            if (!employeePhone.value) {
                showError(employeePhone, 'employee_phone_error');
                isValid = false;
            }
            if(employeePhone.value != '' && employeePhone.value != null && !phoneRegex.test(employeePhone.value)){
                showError(employeePhone, 'employee_phone_error', 'Please enter a valid phone number.');
                isValid = false;
            }
            // Validate Employee Gender
            const employeeGender = document.getElementById('employee_gender');
            if (!employeeGender.value) {
                showError(employeeGender, 'employee_gender_error');
                isValid = false;
            }
            // Validate Employee ID
            const employeeId = document.getElementById('employee_id');
            if (!employeeId.value) {
                showError(employeeId, 'employee_id_error');
                isValid = false;
            }
            // Validate Employee DOB
            const employeeDob = document.getElementById('employee_dob');
            if (!employeeDob.value) {
                showError(employeeDob, 'employee_dob_error');
                isValid = false;
            }
            // Validate Employee Joining Date
            const employeeJoiningDate = document.getElementById('employee_joining_date');
            if (!employeeJoiningDate.value) {
                showError(employeeJoiningDate, 'employee_joining_date_error');
                isValid = false;
            }
            var allMemberRelationship = [];
            // validate employee member details
            $(".employee_member_details_form").each(function() {
                let employeeId = $(this).find(".member_error_id").val();
                let memberName =  document.getElementById('member_name_' + employeeId);
                let memberEmail = document.getElementById('member_email_' + employeeId);
                let memberPhone = document.getElementById('member_phone_' + employeeId);
                let memberRelationship = document.getElementById('member_relationship_' + employeeId);
                let memberGender = document.getElementById('member_gender_' + employeeId);
                let memberDob = document.getElementById('member_dob_' + employeeId);
                let memberDobCount = getYearDiffSimple(memberDob.value);

                let employeeGenderValue = document.getElementById('employee_gender').value.toLowerCase();
                if(memberName.value == '' || memberName.value == null){
                    showError(memberName, 'member_name_error_' + employeeId);
                    isValid = false;
                }
            
                if(memberEmail.value != '' && memberEmail.value != null && !emailRegex.test(memberEmail.value)){
                    showError(memberEmail, 'member_email_error_' + employeeId, 'Please enter a valid email address.');
                    isValid = false;
                }
                
                if(memberPhone.value != '' && memberPhone.value != null && !phoneRegex.test(memberPhone.value)){
                    showError(memberPhone, 'member_phone_error_' + employeeId, 'Please enter a valid phone number.');
                    isValid = false;
                }

                if(memberGender.value == '' || memberGender.value == null){
                    showError(memberGender, 'member_gender_error_' + employeeId);
                    isValid = false;
                }
                
                if(memberDob.value == '' || memberDob.value == null){
                    showError(memberDob, 'member_dob_error_' + employeeId);
                    isValid = false;
                }

                // relationship validation for all types
                if(memberRelationship.value == '' || memberRelationship.value == null){
                    showError(memberRelationship, 'member_relationship_error_' + employeeId);
                    isValid = false;
                }

                if(memberRelationship.value && !allowRelationshipWithEmployee.includes(memberRelationship.value)){
                    showError(memberRelationship, 'member_relationship_error_' + employeeId, 'Relationship not allowed');
                    isValid = false;
                }
                if(allMemberRelationship.includes(memberRelationship.value) && memberRelationship.value != 'child'){
                    showError(memberRelationship, 'member_relationship_error_' + employeeId, 'Employee already has this relationship');
                    isValid = false;
                }
                let childCount = allMemberRelationship.filter(val => val === "child").length;
                if(allMemberRelationship.includes(memberRelationship.value) && memberRelationship.value == 'child' && childCount >= 2){
                    showError(memberRelationship, 'member_relationship_error_' + employeeId, 'Employee already has this relationship');
                    isValid = false;
                }

                if(employeeGenderValue == 'm' && memberRelationship.value == 'husband'){
                    showError(memberRelationship, 'member_relationship_error_' + employeeId, 'Invalid relationship as per employee Gender');
                    isValid = false;
                }

                if(employeeGenderValue == 'f' && memberRelationship.value == 'wife'){
                    showError(memberRelationship, 'member_relationship_error_' + employeeId, 'Invalid relationship as per employee Gender');
                    isValid = false;
                }

                if(['husband','father','father-in-law'].includes(memberRelationship.value) && memberGender.value.toLowerCase() == 'f'){
                    showError(memberRelationship, 'member_relationship_error_' + employeeId, 'Invalid relationship as per Gender');
                    isValid = false;
                }
                if(['wife','mother','mother-in-law'].includes(memberRelationship.value) && memberGender.value.toLowerCase() == 'm'){
                    showError(memberRelationship, 'member_relationship_error_' + employeeId, 'Invalid relationship as per Gender');
                    isValid = false;
                }

                if(memberRelationship.value == 'child' && memberDobCount > maxChildAgeDate){
                    showError(memberDob, 'member_dob_error_' + employeeId, 'Child dob is greater than ' + maxChildAgeDate + ' years old');
                    isValid = false;
                }
                allMemberRelationship.push(memberRelationship.value.toLowerCase());
                console.log(employeeGenderValue+' '+memberRelationship.value);
            });

            if (isValid == false) {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
            return isValid;
        }

        $(document).ready(function() {
            var relationshipTypes = @json($relationshipTypes);
            var genderTypes = @json($genderTypes);
            var allowMaxEmployeeMembers = @json($allowMaxEmployeeMembers);
            
            var count = 0;
            $('#add_employee_member_btn').click(function() {
                var memberCounter = $(".employee_member_details_form").length + 1 ;
                const index = count++; 
                $html = `<div class="form-container mt-4 employee_member_details_form" id="employee_member_details_form_container_${count}">
                        <input type="hidden" class="member_error_id" value="${index}">
                        <div class="form-section border-bottom pb-3 d-flex justify-content-between align-items-center">
                            <h4 class="form-heading font-weight-bold"><span class="member_heading"></span> Employee Member :</h4>
                            <a href="javascript:void(0)" class="action-link action-link-item" onclick="removeEmployeeMember(${count})"> <i class="bi bi-x-circle"></i> Remove</a>
                        </div>
                        <div class="form-row">
                            <div class="form-section input-item-container">
                                <label for="member_name" class="form-label">
                                    Member Name <span class="required">*</span>
                                </label>
                                <input type="text" id="member_name_${index}" value="" onchange="clearInputError(this)" name="members[${index}][member_name]" class="form-input member_name" placeholder="Enter member name" required>
                                <div class="invalid-feedback input-error-message" id="member_name_error_${index}">
                                    Please enter member name.
                                </div>
                            </div>
                            <div class="form-section input-item-container">
                                <label for="member_email" class="form-label">
                                    Member Email</span>
                                </label>
                                <input type="email" id="member_email_${index}" value="" onchange="clearInputError(this)" name="members[${index}][member_email]" class="form-input member_email" placeholder="Enter employee email" required>
                                <div class="invalid-feedback input-error-message" id="member_email_error_${index}">
                                    Please enter member email.
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-section input-item-container">
                                <label for="member_phone" class="form-label">
                                    Member Phone</span>
                                </label>
                                <input type="tel" id="member_phone_${index}" value="" onchange="clearInputError(this)" name="members[${index}][member_phone]" class="form-input member_phone" placeholder="Enter member phone number" required>
                                <div class="invalid-feedback input-error-message" id="member_phone_error_${index}">
                                    Please enter member phone number.
                                </div>
                            </div>

                            <div class="form-section input-item-container">
                                <label for="member_relationship" class="form-label">
                                    Member Relationship <span class="required">*</span>
                                </label>
                                <select id="member_relationship_${index}" onchange="clearInputError(this)" name="members[${index}][member_relationship]" class="form-select member_relationship" required>
                                    <option value="" selected>Select member relationship</option>
                                    ${Object.entries(relationshipTypes).map(function(entry){
                                        return `<option value="${entry[0]}">${entry[1]}</option>`
                                    })}
                                </select>
                                <div class="invalid-feedback input-error-message" id="member_relationship_error_${index}">
                                    Please select an member relationship.
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-section input-item-container">
                                <label for="member_gender" class="form-label">
                                    Member Gender <span class="required">*</span>
                                </label>
                                <select id="member_gender_${index}" onchange="clearInputError(this)" name="members[${index}][member_gender]" class="form-select member_gender" required>
                                    <option value="" selected>Select member gender</option>
                                    ${Object.entries(genderTypes).map(function(entry){
                                        return `<option value="${entry[0]}">${entry[1]}</option>`
                                    })}
                                </select>
                                <div class="invalid-feedback input-error-message" id="member_gender_error_${index}">
                                    Please select an member gender.
                                </div>
                            </div>

                            <div class="form-section input-item-container">
                                <label for="member_dob" class="form-label">
                                    Member Date of Birth <span class="required">*</span>
                                </label>
                                <input type="date" id="member_dob_${index}" value="" max="{{ date('Y-m-d') }}" onchange="clearInputError(this)" name="members[${index}][member_dob]" class="form-input member_dob" placeholder="Enter member date of birth" required>
                                <div class="invalid-feedback input-error-message" id="member_dob_error_${index}">
                                    Please enter member date of birth.
                                </div>
                            </div>
                        </div>
                    </div>`;
                $('#employee_member_details_container').append($html);
                if(memberCounter >= allowMaxEmployeeMembers){
                    toggleAddEmployeeMemberButton(false);
                } else {
                    toggleAddEmployeeMemberButton(true);
                }
            });
        });

        function removeEmployeeMember(count){
            toggleAddEmployeeMemberButton(true);
            $('#employee_member_details_form_container_' + count).remove();
        }

        function toggleAddEmployeeMemberButton(enabled) {
            $("#add_employee_member_btn").prop('disabled', !enabled)
            .css({
                'opacity': enabled ? '1' : '0.5',
                'cursor': enabled ? 'pointer' : 'not-allowed',
                'pointer-events': enabled ? 'auto' : 'none'
            });
        }

        function getYearDiffSimple(DOB){
            let dobDate = new Date(DOB);
            let today = new Date();
            let age = today.getFullYear() - dobDate.getFullYear();
            return age;
        }
    </script>
</x-app-layout>
