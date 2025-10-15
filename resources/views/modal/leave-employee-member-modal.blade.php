<style>
    /* Enhanced Modal Styling */
    .custom-modal-body {
        padding: 24px !important;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    }

    .custom-modal-item {
        padding: 12px 16px !important;
        font-size: 14px;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .custom-modal-actions button {
        padding: 12px 24px !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .custom-modal-actions button:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .custom_modal_content #leave_employee_date_error {
        font-size: 12px !important;
        margin-top: 4px;
    }

    .custom_modal_content .custom_color {
        background: linear-gradient(135deg, #6a5acd 0%, #5a4fcf 100%);
        border: none;
    }

    .custom_modal_content .modal-header.custom_color {
        padding: 20px 24px !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .custom_modal_content .modal-title {
        font-size: 18px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .custom_modal_content .close-btn {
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

    .custom_modal_content .close-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: scale(1.1);
    }

    /* Enhanced Form Styling */
    .custom_modal_content .form-group {
        margin-bottom: 20px;
    }

    .custom_modal_content .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .custom_modal_content .form-control {
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
        background-color: #ffffff;
    }

    .custom_modal_content .form-control:focus {
        border-color: #6a5acd;
        box-shadow: 0 0 0 3px rgba(106, 90, 205, 0.1);
        outline: none;
    }

    .custom_modal_content .form-control.is-invalid {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    /* Company Display Card */
    .custom_modal_content .company-display-card {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px;
        position: relative;
        overflow: hidden;
    }

    .custom_modal_content .company-display-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #6a5acd, #5a4fcf);
    }

    .custom_modal_content .company-display-card .company-name {
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .custom_modal_content .company-display-card .company-label {
        font-size: 12px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }

    /* Enhanced Button Styling */
    .custom_modal_content .btn-primary {
        background: linear-gradient(135deg, #6a5acd 0%, #5a4fcf 100%);
        border: none;
        color: white;
    }

    .custom_modal_content .btn-primary:hover {
        background: linear-gradient(135deg, #5a4fcf 0%, #4c46d8 100%);
        transform: translateY(-1px);
    }

    .custom_modal_content .btn-secondary {
        background: #f3f4f6;
        border: 2px solid #e5e7eb;
        color: #6b7280;
    }

    .custom_modal_content .btn-secondary:hover {
        background: #e5e7eb;
        border-color: #d1d5db;
        color: #374151;
    }

    /* Icon Styling */
    .custom_modal_content .icon {
        width: 16px;
        height: 16px;
        display: inline-block;
    }
</style>
<?php 
    $companyId = $companyId ? base64_encode($companyId) : null;
    $employeeId = $employeeId ? base64_encode($employeeId) : null;
    $memberId = $memberId ? base64_encode($memberId) : null;
    $companyName = $companyName ?? 'N/A';
    $isMember = $isMember ?? false;
    $leaveEmployeeDate = $leaveEmployeeDate ?? null;
    $requestId = $requestId ? base64_encode($requestId) : null;
?>
<div class="modal-content custom_modal_content" style="border-radius: 12px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);">
    <div class="modal-header text-white custom_color">
        <h5 class="modal-title">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            @if($isMember)
                Leave Employee Member
            @else
                Leave Employee
            @endif
        </h5>
        <button type="button" class="close text-white close-btn" onclick="closeCustomModal()">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>
    </div>
    <div class="modal-body custom-modal-body">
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
                <div class="company-name">{{ $companyName }}</div>
            </div>
        </div>

        <!-- Email Input Section -->
        <div class="form-group">
            <label for="leave_employee_date" class="form-label">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                </svg>
                Leave Employee Date
            </label>
            <input type="date" class="form-control" value="{{ $leaveEmployeeDate ?? '' }}" id="leave_employee_date" min="{{ date('Y-m-d')}}" name="leave_employee_date" placeholder="Enter leave employee date" required>
            <div class="invalid-feedback" id="leave_employee_date_error">
                Please enter a valid leave employee date.
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-end gap-3 mt-4 custom-modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeCustomModal()">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
                Cancel
            </button>
            <button type="button" id="leaveEmployeeBtn" class="btn btn-primary" onclick="leaveEmployee('{{ $companyId }}', '{{ $employeeId }}', '{{ $isMember }}', '{{ $memberId }}')">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                Leave Employee
            </button>
        </div>
    </div>
</div>

<script>

    function leaveEmployee(companyId, employeeId, isMember, memberId=null) {
        let leaveEmployeeDate = document.getElementById('leave_employee_date').value;
        leaveEmployeeDate = leaveEmployeeDate.trim();
        if (!leaveEmployeeDate) {
            showError(document.getElementById('leave_employee_date'), 'leave_employee_date_error', 'Please enter a valid leave employee date.');
            return;
        }
        clearError(document.getElementById('leave_employee_date'));

        let leaveBtn = document.getElementById('leaveEmployeeBtn');
        let originalText = leaveBtn.innerHTML;

        $.ajax({
            url: '{{ route('employee.leave') }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN' : '{{ csrf_token()}}'
            },
            data: {
                companyId: companyId,
                leaveEmployeeDate: leaveEmployeeDate,
                employeeId: employeeId,
                isMember: isMember,
                memberId: memberId,
                requestId: '{{ $requestId }}'
            },
            success: function(response) {
                if(response.success){
                    closeCustomModal();
                    toastr.success(response.message, 'Success', {
                        timeOut: 2000,
                        onHidden: function() {
                            window.location.href = '{{ route("dashboard") }}';
                        }
                    });
                }else{
                    toastr.error(response.message, 'Error');
                    showError(document.getElementById('leave_employee_date'), 'leave_employee_date_error', response.message);
                }
            },
            error: function(xhr, status, error) {
                toastr.error(xhr.responseJSON.message, 'Error');
                showError(document.getElementById('leave_employee_date'), 'leave_employee_date_error', xhr.responseJSON.message);
            },
            beforeSend: function() {
                leaveBtn.innerHTML = `<svg class="icon" fill="currentColor" viewBox="0 0 20 20" style="animation: spin 1s linear infinite;">
                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.61A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                </svg>Leaving...`;
                leaveBtn.disabled = true;
            },
            complete: function() {
                leaveBtn.innerHTML = originalText;
                leaveBtn.disabled = false;
            }
        });
    }