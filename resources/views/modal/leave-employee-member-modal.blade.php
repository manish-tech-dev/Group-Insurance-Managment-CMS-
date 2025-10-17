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