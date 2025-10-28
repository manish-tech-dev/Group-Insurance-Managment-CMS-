<?php 
    // $companyId = $companyId ? base64_encode($companyId) : null;
    // $employeeId = $employeeId ? base64_encode($employeeId) : null;
    // $memberId = $memberId ? base64_encode($memberId) : null;
    // $companyName = $companyName ?? 'N/A';
    // $isMember = $isMember ?? false;
    // $leaveEmployeeDate = $leaveEmployeeDate ?? null;
    // $requestId = $requestId ? base64_encode($requestId) : null;
    $companyDetail = $companyDetail ?? null;
    $companyId = $companyDetail?->id ?? null;
    $companyName = $companyDetail?->company_name ?? 'N/A';
?>

<style>
    .health_card_file_input_container {
        border: 2px dashed #ced4da;
        border-radius: 5px;
        padding: 9px;
        text-align: center;
        cursor: pointer;
        background: #fff;
        transition: all 0.3s ease;
    }
    .health_card_file_input_container:hover {
        border-color: #007bff;
        background: #f8f9ff;
    }
    .health_card_file_input_container i {
        font-size: 24px;
        color: #6c757d;
        padding-left: 8px;
    }
    .health_card_file_input_container p {
        margin: 0;
        color: #6c757d;
        font-size: 14px;
        text-align: left;
        padding-left: 8px;
    }
    .health_card_file_input_container.uploaded {
        border-color: #28a745 !important;
        background: #d4edda;
    }
    .health_card_file_input_container.is-invalid {
        border-color: #ff0000 !important;
        background: #f8d7da;
    }
</style>
<div class="modal-content custom_modal_content" style="border-radius: 12px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);">
    <div class="modal-header text-white custom_color">
        <h5 class="modal-title">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            Upload Health Cards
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

        <form action="" id="uploadHealthCardForm" enctype="multipart/form-data">
            <input type="hidden" name="company_id" value="{{ $companyId }}">
            <div class="form-row form-item-container mb-4">
                <div class="form-section input-item-container">
                    <label for="health_card_file" class="form-label">
                        Health Card File <span class="required">*</span>
                    </label>
                    <div class="health_card_file_input_container" id="health_card_file_container" onclick="document.getElementById('health_card_file').click()" title="Click to upload JPG, PNG, JPEG, PDF file">
                        <span class="d-flex align-items-center">
                            <i class="bi bi-cloud-upload" style="font-size: 1em; color: #007bff;"></i>
                            <p style="margin: 0;">Click to Upload Health Card</p>
                        </span>
                    </div>  
                    <input type="file" class="form-control hidden" id="health_card_file" name="health_card_file[]" accept=".pdf" onchange="handleHealthCardFileUpload(this)" multiple required>
                    <small class="form-text">Accepted formats: PDF (Max size: 5MB)</small>
                    <div class="invalid-feedback" id="health_card_file_error">
                        Please Upload a valid Health Card.
                    </div>
                </div>
            </div>
        </form>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-end gap-3 mt-4 custom-modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeCustomModal()">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
                Cancel
            </button>
            <button type="button" id="uploadHealthCardBtn" data-company-id="{{ $companyId }}" class="btn btn-primary" onclick="uploadHealthCards(this)" disabled>
                <i class="bi bi-cloud-upload"></i>
                <span>Upload Health Card</span>
            </button>
    </div>
</div>