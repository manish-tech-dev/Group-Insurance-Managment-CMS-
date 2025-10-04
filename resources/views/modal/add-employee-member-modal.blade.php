<style>
    /* Enhanced Modal Styling */
    .update-employee-details-form {
        margin-bottom: 40px !important;
    }
    .form-modal-body {
        padding: 24px !important;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    }

    .form-modal-actions button {
        padding: 12px 24px !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .form-modal-actions button:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    #hr_user_email_address_error {
        font-size: 12px !important;
        margin-top: 4px;
    }

    .custom_color {
        background: linear-gradient(135deg, #6a5acd 0%, #5a4fcf 100%);
        border: none;
    }

    .modal-header.custom_color {
        padding: 20px 24px !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .modal-title {
        font-size: 18px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .close-btn {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .close-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: scale(1.1);
    }

    /* Enhanced Form Styling */
    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-control {
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
        background-color: #ffffff;
    }

    .form-control:focus {
        border-color: #6a5acd;
        box-shadow: 0 0 0 3px rgba(106, 90, 205, 0.1);
        outline: none;
    }

    .form-control.is-invalid {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    /* Company Display Card */
    .company-display-card {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px;
        position: relative;
        overflow: hidden;
    }

    .company-display-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #6a5acd, #5a4fcf);
    }

    .company-display-card .company-name {
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .company-display-card .company-label {
        font-size: 12px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }

    /* Enhanced Button Styling */
    .btn-primary {
        background: linear-gradient(135deg, #6a5acd 0%, #5a4fcf 100%);
        border: none;
        color: white;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5a4fcf 0%, #4c46d8 100%);
        transform: translateY(-1px);
    }

    .btn-secondary {
        background: #f3f4f6;
        border: 2px solid #e5e7eb;
        color: #6b7280;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
        border-color: #d1d5db;
        color: #374151;
    }

    /* Icon Styling */
    .icon {
        width: 16px;
        height: 16px;
        display: inline-block;
    }
</style>
<?php 
    $employeeId = $employeeId ?? null;
    $companyId = $companyId ?? null;
    $companyName = $companyName ?? 'N/A';
?>
<div class="modal-content" style="border-radius: 12px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);">
    <div class="modal-header text-white custom_color">
        <h5 class="modal-title">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            Add Employee Member Details
        </h5>
        <button type="button" class="close text-white close-btn" onclick="closeHrAccountModal()">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>
    </div>
    <div class="modal-body form-modal-body">
        <!-- Company Section -->
        <div class="mb-4">
            <label class="form-label">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/>
                </svg>
                Company
            </label>
            <div class="company-display-card">
                <div class="company-label">Selected Company</div>
                <div class="company-name">{{ $companyName  }}</div>
            </div>
        </div>

        <form class="form-item-container" id="addEmployeeMemberDetailsForm">
            <input type="hidden" id="employee_id" name="employee_id" value="{{ $employeeId }}">
            <input type="hidden" id="company_id" name="company_id" value="{{ $companyId }}">
            <div class="form-group update-employee-details-form">
                <div class="row">
                    <div class="col-md-6">
                        <label for="member_name" class="form-label">
                            Name
                        </label>
                        <input type="text" class="form-control form-input-field" id="member_name" value="" name="member_name" placeholder="Enter name" required>
                        <div class="invalid-feedback" id="member_name_error">
                            Please enter a valid name.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="member_email" class="form-label">
                            Email
                        </label>
                        <input type="email" class="form-control form-input-field" id="member_email" value="" name="member_email" placeholder="Enter email" required>
                        <div class="invalid-feedback" id="member_email_error">
                            Please enter a valid email address.
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="member_phone" class="form-label">
                            Phone
                        </label>
                        <input type="text" class="form-control form-input-field" id="member_phone" value="" name="member_phone" placeholder="Enter phone number" required>
                        <div class="invalid-feedback" id="member_phone_error">
                            Please enter a valid phone number.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="member_relationship" class="form-label">
                            Relationship
                        </label>
                        <select class="form-control form-input-field" id="member_relationship" name="member_relationship" required>
                            <option value="">Select Relationship</option>
                            <option value="self">Self</option>
                            <option value="husband">Husband</option>
                            <option value="wife">Wife</option>
                            <option value="child">Child</option>
                            <option value="father">Father</option>
                            <option value="mother">Mother</option>
                            <option value="father-in-law">Father in Law</option>
                            <option value="mother-in-law">Mother in Law</option>
                        </select>
                        <div class="invalid-feedback" id="member_relationship_error">
                            Please select a relationship.
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="member_gender" class="form-label">
                            Gender
                        </label>
                        <select class="form-control form-input-field" id="member_gender" name="member_gender" required>
                            <option value="">Select gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                        <div class="invalid-feedback" id="member_gender_error">
                            Please select a gender.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="member_dob" class="form-label">
                            Date of Birth
                        </label>
                        <input type="date" class="form-control form-input-field" id="member_dob" name="member_dob" value="" required>
                        <div class="invalid-feedback" id="member_dob_error">
                            Please enter a valid date of birth.
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-end gap-3 mt-4 form-modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeHrAccountModal()">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
                Cancel
            </button>
            <button type="button" class="btn btn-primary" onclick="addEmployeeMemberDetails()">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                Add Details
            </button>
        </div>
    </div>
</div>

<script>
    function closeHrAccountModal() {
        $('#employeeChangeDetailsModal').modal('hide');
    }

    function addEmployeeMemberDetails() {
        if(validateEmployeeMemberDetailsForm()){
            let formDate = $('#addEmployeeMemberDetailsForm').serialize();
            let addMemberBtn = document.querySelector('button[onclick="addEmployeeMemberDetails()"]');
            let originalText = addMemberBtn.innerHTML;
            $.ajax({
                url: '{{ route('employee.add.member.details') }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                data: formDate,
                success: function(response) {
                    if(response.success){
                        toastr.success(response.message, 'Success', {
                            timeOut: 2000,
                            onHidden: function() {
                                window.location.href = '{{ route("dashboard") }}';
                            }
                        });
                    }else{
                        if(response.error){
                            for (let key in response.error) {
                                if (response.error.hasOwnProperty(key)) {
                                    console.log("Key:", key, "Value:", response.error[key]);
                                    showError(document.getElementById(key), key + '_error', response.error[key]);
                                    toastr.error(response.message, 'Error');
                                }
                            }
                        }
                    }
                },
                error: function(xhr, status, error) {
                    Object.values(xhr.responseJSON.errors).forEach(error => {
                        toastr.error(error, 'Error');
                    });
                    let key = Object.keys(xhr.responseJSON.errors) ;
                    key.forEach(key => {
                        let element = document.getElementById(key);
                        showError(element, key + '_error', xhr.responseJSON.errors[key]);
                    });
                },
                beforeSend: function() {
                    addMemberBtn.innerHTML = `<svg class="icon" fill="currentColor" viewBox="0 0 20 20" style="animation: spin 1s linear infinite;">
                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.61A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                    </svg>Adding...`;
                    addMemberBtn.disabled = true;
                },
                complete: function() {
                    addMemberBtn.innerHTML = originalText;
                    addMemberBtn.disabled = false;
                }
            });
        }
    }


    function validateEmployeeMemberDetailsForm(){
        clearAllErrors();
        let isValid = true;
        let user_name = document.getElementById('member_name');
        let user_gender = document.getElementById('member_gender');
        let user_dob = document.getElementById('member_dob');
        let user_relationship = document.getElementById('member_relationship');
        let member_phone = document.getElementById('member_phone');
        let member_email = document.getElementById('member_email');
        if(user_name.value == '' || user_name.value == null){
            showError(user_name, 'member_name_error');
            isValid = false;
        }
        if(user_gender.value == '' || user_gender.value == null){
            showError(user_gender, 'member_gender_error');
            isValid = false;
        }
        if(user_dob.value == '' || user_dob.value == null){
            showError(user_dob, 'member_dob_error');
            isValid = false;
        }   
        if(user_relationship.value == '' || user_relationship.value == null){
            showError(user_relationship, 'member_relationship_error');
            isValid = false;
        }
        let phoneRegex = /^[0-9\s\-\(\)]+$/;
        if(member_phone && member_phone.value != '' && !phoneRegex.test(member_phone.value)) {
            showError(member_phone, 'member_phone_error', 'Please enter a valid phone number.');
            isValid = false;
        }

        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (member_email && member_email.value != '' && !emailRegex.test(member_email.value)) {
            showError(member_email, 'member_email_error', 'Please enter a valid email address.');
            isValid = false;
        }
        return isValid;
    }

    $(document).ready(function() {
        // Add spin animation for loading state
        var style = document.createElement('style');
        style.textContent = `
            @keyframes spin {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }`;
        document.head.appendChild(style);

        $(".form-input-field").on('change', function() {
            clearError(this);
        });
    });
    
</script>
