<style>
    /* Enhanced Modal Styling */
    .hr-modal-body {
        padding: 24px !important;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    }

    .hr-modal-item {
        padding: 12px 16px !important;
        font-size: 14px;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .hr-modal-actions button {
        padding: 12px 24px !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .hr-modal-actions button:hover {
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
    $companyDetail = $companyDetail ?? null;
    $companyName = $companyDetail?->company_name ?? 'N/A';
    $companyId = $companyDetail->id ? base64_encode($companyDetail->id) : null;
?>
<div class="modal-content" style="border-radius: 12px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);">
    <div class="modal-header text-white custom_color">
        <h5 class="modal-title">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            Assign HR Account
        </h5>
        <button type="button" class="close text-white close-btn" onclick="closeHrAccountModal()">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>
    </div>
    <div class="modal-body hr-modal-body">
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
            <label for="hr_user_email_address" class="form-label">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                </svg>
                HR Email Address
            </label>
            <input type="email" class="form-control" id="hr_user_email_address" name="hr_user_email_address" placeholder="Enter HR email address" required>
            <div class="invalid-feedback" id="hr_user_email_address_error">
                Please enter a valid HR email address.
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-end gap-3 mt-4 hr-modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeHrAccountModal()">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
                Cancel
            </button>
            <button type="button" class="btn btn-primary" onclick="assignHRAccount()">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                Assign HR Account
            </button>
        </div>
    </div>
</div>

<script>
    function closeHrAccountModal() {
        $('#hrAccountModal').modal('hide');
    }

    function assignHRAccount() {
        let email = document.getElementById('hr_user_email_address').value;
        email = email.trim();
        if (!email) {
            showError(document.getElementById('hr_user_email_address'), 'hr_user_email_address_error', 'HR email address is required.');
            return;
        }
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            showError(document.getElementById('hr_user_email_address'), 'hr_user_email_address_error', 'Please enter a valid email address.');
            return;
        }
        clearError(document.getElementById('hr_user_email_address'));

        let assignBtn = document.querySelector('button[onclick="assignHRAccount()"]');
        let originalText = assignBtn.innerHTML;

        $.ajax({
            url: '{{ route('hr.store') }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN' : '{{ csrf_token()}}'
            },
            data: {
                companyId: '{{ $companyId }}',
                hrEmail: email
            },
            success: function(response) {
                if(response.success){
                        toastr.success(response.message, 'Success', {
                            timeOut: 2000, // toast display time
                            onHidden: function() {
                                window.location.href = '{{ route("dashboard") }}';
                            }
                        });
                    // closeHrAccountModal();
                }else{
                    toastr.error(response.message, 'Error');
                    showError(document.getElementById('hr_user_email_address'), 'hr_user_email_address_error', response.message);
                }
            },
            error: function(xhr, status, error) {
                toastr.error(error, 'Error');
            },
            beforeSend: function() {
                assignBtn.innerHTML = `<svg class="icon" fill="currentColor" viewBox="0 0 20 20" style="animation: spin 1s linear infinite;">
                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.61A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                </svg>Assigning...`;
                assignBtn.disabled = true;
            },
            complete: function() {
                assignBtn.innerHTML = originalText;
                assignBtn.disabled = false;
            }
        });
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
    });
</script>
