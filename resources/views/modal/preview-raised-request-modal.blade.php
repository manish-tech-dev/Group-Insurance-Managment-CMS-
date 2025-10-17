<style>
    .preview-raised-request-modal{
        border-radius: 12px; 
        overflow: hidden; 
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
</style>
<?php 
    $raisedRequest = $raisedRequest ?? null;
    $companyName = $raisedRequest?->companyDetail?->company_name ?? 'N/A';
    $existing_data = $raisedRequest?->existing_data ? json_decode($raisedRequest->existing_data, true) : null;
    $new_data = $raisedRequest?->new_data ? json_decode($raisedRequest->new_data, true) : null;
    $existing_relationship = isset($existing_data['user_relationship']) ? $existing_data['user_relationship'] : null;
    $updated_relationship = isset($new_data['user_relationship']) ? $new_data['user_relationship'] : null;
    $request_type = $raisedRequest?->request_type ?? 'N/A';
?>
<div class="modal-content custom_modal_content preview-raised-request-modal">
    <div class="modal-header text-white custom_color">
        <h5 class="modal-title">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ ucwords($request_type) }} Request Details Preview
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
                Company Details
            </label>
            <div class="company-display-card">
                <div class="company-label">Selected Company</div>
                <div class="company-name">{{ $companyName }}</div>
            </div>
        </div>

        <!-- Data Comparison Section -->
        <div class="mb-4">
            <label class="form-label">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                </svg>
                Data Comparison
            </label>
            
            <!-- Comparison Containers -->
            <div class="row g-3">
                <!-- Existing Data Container -->
                <div class="col-md-6">
                    <div class="data-comparison-card existing-data">
                        <div class="comparison-header">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>Existing Data</span>
                        </div>
                        <div class="data-list">
                            <div class="data-item">
                                <span class="data-label">Name:</span>
                                <span class="data-value" id="existing_name">{{ isset($existing_data['user_name']) 
                                    ? ucwords($existing_data['user_name']) 
                                    : 'N/A'; }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Date of Birth:</span>
                                <span class="data-value" id="existing_dob">{{ $existing_data['user_dob'] ?? 'N/A' }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Gender:</span>
                                <span class="data-value" id="existing_gender">{{ isset($existing_data['user_gender']) ? ucwords($existing_data['user_gender']) : 'N/A' }}</span>
                            </div>
                            @if($updated_relationship !== null || $existing_relationship !== null)
                                <div class="data-item">
                                    <span class="data-label">Relationship:</span>
                                    <span class="data-value" id="existing_relationship">{{ isset($existing_relationship) ? ucwords($existing_relationship) : 'N/A' }}</span>
                                </div>
                            @endif
                            @if($request_type == 'leave')
                            <div class="data-item">
                                <span class="data-label">Leave Employee Date:</span>
                                <span class="data-value" id="existing_leave_employee_date">{{ isset($existing_data['leave_employee_date']) ? $existing_data['leave_employee_date'] : 'N/A' }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Updated Data Container -->
                <div class="col-md-6">
                    <div class="data-comparison-card updated-data">
                        <div class="comparison-header">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.61A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                            </svg>
                            <span>Updated Data</span>
                        </div>
                        <div class="data-list">
                            <div class="data-item">
                                <span class="data-label">Name:</span>
                                <span class="data-value" id="updated_name">{{ $new_data['user_name'] ? ucwords($new_data['user_name']) : 'N/A' }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Date of Birth:</span>
                                <span class="data-value" id="updated_dob">{{ $new_data['user_dob'] ?? 'N/A' }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Gender:</span>
                                <span class="data-value" id="updated_gender">{{ $new_data['user_gender'] ? ucwords($new_data['user_gender']) : 'N/A' }}</span>
                            </div>
                            @if($updated_relationship !== null || $existing_relationship !== null)
                                <div class="data-item">
                                    <span class="data-label">Relationship:</span>
                                    <span class="data-value" id="updated_relationship">{{ $updated_relationship!==null ?  ucwords($updated_relationship) : ($existing_relationship!==null ?  ucwords($existing_relationship) : 'N/A') }}</span>
                                </div>
                            @endif
                            @if($request_type == 'leave')
                            <div class="data-item">
                                <span class="data-label">Leave Employee Date:</span>
                                    <span class="data-value" id="updated_leave_employee_date">{{ isset($new_data['leave_employee_date']) ? $new_data['leave_employee_date'] : 'N/A' }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>