<style>
    /* Enhanced Modal Styling */
    .update-employee-details-form {
        margin-bottom: 40px !important;
    }
    .form-modal-body {
        padding: 24px !important;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    }

    /* .form-modal-item {
        padding: 12px 16px !important;
        font-size: 14px;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.3s ease;
    } */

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
    $raisedRequest = $raisedRequest ?? null;
    $employeeDetail = $raisedRequest->new_data ? json_decode($raisedRequest->new_data, true) : null;
    $existingData = $raisedRequest->existing_data ? json_decode($raisedRequest->existing_data, true) : null;
    $existingRelationship = isset($existingData['user_relationship']) ? $existingData['user_relationship'] : null;
    $updatedRelationship = isset($employeeDetail['user_relationship']) ? $employeeDetail['user_relationship'] : null;
    $requestType = $raisedRequest->request_type ?? 'N/A';
    $userType = $raisedRequest->user_type ?? 'N/A';
    $showRelationship = '';
    if($requestType == 'update' && $userType == 'member' && $updatedRelationship == null){
        $showRelationship = $existingRelationship;
    }else{
        $showRelationship = $updatedRelationship;
    }
    $companyName = $raisedRequest->companyDetail?->company_name ?? 'N/A';
    $companyId = $raisedRequest->companyDetail?->id ?? null;
    $isMember = $raisedRequest->user_type
?>
<div class="modal-content" style="border-radius: 12px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);">
    <div class="modal-header text-white custom_color">
        <h5 class="modal-title">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
                Edit Raised Request
        </h5>
        <button type="button" class="close text-white close-btn" onclick="closeEditRaisedRequestsModal()">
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

        <!-- Email Input Section -->
        <form class="form-item-container" id="updateEmployeeDetailsForm">
            <input type="hidden" id="isMember" name="isMember" value="{{ $isMember }}">
            {{-- <input type="hidden" id="employee_id" name="employee_id" value="{{ $employeeDetail->employee_id }}"> --}}
            {{-- <input type="hidden" id="company_id" name="company_id" value="{{ $companyId }}">
            <input type="hidden" id="user_id" name="user_id" value="{{ $employeeDetail->id }}">
            <input type="hidden" id="member_id" name="member_id" value="{{ $employeeDetail->id }}"> --}}
            <div class="form-group update-employee-details-form">
                <div class="row">
                    <div class="col-md-6">
                        <label for="user_name" class="form-label">
                            Name
                        </label>
                        <input type="text" class="form-control form-input-field" id="user_name" value="{{ $employeeDetail['user_name'] ?? '' }}" name="user_name" placeholder="Enter name" required>
                        <div class="invalid-feedback" id="user_name_error">
                            Please enter a valid name.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="user_gender" class="form-label">
                            Gender
                        </label>
                        <select class="form-control form-input-field" id="user_gender" name="user_gender" required>
                            <option value="">Select gender</option>
                            <option value="male" {{ strtolower($employeeDetail['user_gender']) == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ strtolower($employeeDetail['user_gender']) == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ strtolower($employeeDetail['user_gender']) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <div class="invalid-feedback" id="user_gender_error">
                            Please select a gender.
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label for="user_dob" class="form-label mt-3">
                                Date of Birth
                        </label>
                        <input type="date" max="{{ date('Y-m-d') }}" class="form-control form-input-field" id="user_dob" name="user_dob" value="{{ $employeeDetail['user_dob'] ?? '' }}" required>
                        <div class="invalid-feedback" id="user_dob_error">
                            Please enter a valid date of birth.
                        </div>
                    </div>
                    @if($isMember && $showRelationship)
                    <div class="col-md-6">
                        <label for="user_relationship" class="form-label mt-3">
                            Relationship
                        </label>
                        <select class="form-control form-input-field" id="user_relationship" name="user_relationship" required>
                            <option value="">Select Relationship</option>
                            <option {{strtolower($showRelationship)=='husband' ? 'selected' : ''}} value="husband">Husband</option>
                            <option {{strtolower($showRelationship)=='wife' ? 'selected' : ''}} value="wife">Wife</option>
                            <option {{strtolower($showRelationship)=='child' ? 'selected' : ''}} value="child">Child</option>
                            <option {{strtolower($showRelationship)=='father' ? 'selected' : ''}} value="father">Father</option>
                            <option {{strtolower($showRelationship)=='mother' ? 'selected' : ''}} value="mother">Mother</option>
                            <option {{strtolower($showRelationship)=='father-in-law' ? 'selected' : ''}} value="father-in-law">Father in Law</option>
                            <option {{strtolower($showRelationship)=='mother-in-law' ? 'selected' : ''}} value="mother-in-law">Mother in Law</option>
                        </select>
                        <div class="invalid-feedback" id="user_relationship_error">
                            Please select a relationship.
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </form>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-end gap-3 mt-4 form-modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeEditRaisedRequestsModal()">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
                Cancel
            </button>
            <button type="button" class="btn btn-primary" onclick="updateRaisedRequest()">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                Update Details
            </button>
        </div>
    </div>
</div>

<script>
    function closeEditRaisedRequestsModal() {
        $('#editRaisedRequestsModal').modal('hide');
    }

    // function updateRaisedRequest() {
    //     if(validateForm()){
    //         let assignBtn = document.querySelector('button[onclick="updateEmployeeDetails()"]');
    //         let originalText = assignBtn.innerHTML;

    //         let formDate = $('#updateEmployeeDetailsForm').serialize();
    //         let existingSystemData = @json($raisedRequest->existing_data ?? []);
            
    //         $.ajax({
    //             url: '{{ route('employee.update.details') }}',
    //             type: 'POST',
    //             headers: {  
    //                 'X-CSRF-TOKEN': '{{ csrf_token() }}',
    //             },
    //             data: {
    //                 formDate: formDate,
    //                 existingSystemData: existingSystemData,
    //             },
    //             success: function(response) {
    //                 if(response.success){
    //                     toastr.success(response.message, 'Success', {
    //                         timeOut: 2000, // toast display time
    //                         onHidden: function() {
    //                             window.location.href = '{{ route("dashboard") }}';
    //                         }
    //                     });
    //                 }else{
    //                     if(response.error){
    //                         for (let key in response.error) {
    //                             if (response.error.hasOwnProperty(key)) {
    //                                 console.log("Key:", key, "Value:", response.error[key]);
    //                                 showError(document.getElementById(key), key + '_error', response.error[key]);
    //                             }
    //                         }
    //                     }
    //                     toastr.error(response.message, 'Error');
    //                 }
    //             },
    //             error: function(xhr, status, error) {
    //                 Object.values(xhr.responseJSON.errors).forEach(error => {
    //                     toastr.error(error, 'Error');
    //                 });
    //                 let key = Object.keys(xhr.responseJSON.errors) ;
    //                 key.forEach(key => {
    //                     let element = document.getElementById(key);
    //                     showError(element, key + '_error', xhr.responseJSON.errors[key]);
    //                 });
    //             },beforeSend: function() {
    //                 assignBtn.innerHTML = `<svg class="icon" fill="currentColor" viewBox="0 0 20 20" style="animation: spin 1s linear infinite;">
    //                     <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.61A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
    //                 </svg>Updating...`;
    //                 assignBtn.disabled = true;
    //             },
    //             complete: function() {
    //                 assignBtn.innerHTML = originalText;
    //                 assignBtn.disabled = false;
    //             }
    //         })
    //     }
    // }
    
    function validateForm(){
        clearAllErrors();
        let isValid = true;
        let user_name = document.getElementById('user_name');
        let user_gender = document.getElementById('user_gender');
        let user_dob = document.getElementById('user_dob');
        let user_relationship = document.getElementById('user_relationship');
        let isMember = document.getElementById('isMember').value;
        if(user_name.value == '' || user_name.value == null){
            showError(user_name, 'user_name_error');
            isValid = false;
        }
        if(user_gender.value == '' || user_gender.value == null){
            showError(user_gender, 'user_gender_error');
            isValid = false;
        }
        if(user_dob.value == '' || user_dob.value == null){
            showError(user_dob, 'user_dob_error');
            isValid = false;
        }
        if(isMember){
            if(user_relationship.value == '' || user_relationship.value == null){
                showError(user_relationship, 'user_relationship_error');
                isValid = false;
            }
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
