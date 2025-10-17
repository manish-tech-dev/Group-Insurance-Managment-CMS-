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

    /* Data Comparison Styling */
    .custom_modal_content .data-comparison-card {
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .custom_modal_content .data-comparison-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .custom_modal_content .existing-data {
        border-left: 4px solid #10b981;
    }

    .custom_modal_content .existing-data::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #10b981, #059669);
    }

    .custom_modal_content .updated-data {
        border-left: 4px solid #3b82f6;
    }

    .custom_modal_content .updated-data::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #3b82f6, #2563eb);
    }

    .custom_modal_content .comparison-header {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e5e7eb;
    }

    .custom_modal_content .comparison-header .icon {
        width: 20px;
        height: 20px;
    }

    .custom_modal_content .existing-data .comparison-header {
        color: #059669;
    }

    .custom_modal_content .updated-data .comparison-header {
        color: #2563eb;
    }

    .custom_modal_content .data-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .custom_modal_content .data-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 12px;
        background: rgba(255, 255, 255, 0.7);
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .custom_modal_content .data-item:hover {
        background: rgba(255, 255, 255, 0.9);
        border-color: #d1d5db;
        transform: translateX(2px);
    }

    .custom_modal_content .data-label {
        font-size: 14px;
        font-weight: 600;
        color: #6b7280;
        min-width: 120px;
    }

    .custom_modal_content .data-value {
        font-size: 14px;
        font-weight: 500;
        color: #1f2937;
        text-align: right;
        flex: 1;
    }

    .custom_modal_content .existing-data .data-value {
        color: #059669;
    }

    .custom_modal_content .updated-data .data-value {
        color: #2563eb;
    }

    /* Data change highlighting */
    .custom_modal_content .data-changed {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%) !important;
        border-color: #f59e0b !important;
        color: #92400e !important;
        font-weight: 600 !important;
        position: relative;
    }

    .custom_modal_content .data-changed::after {
        content: '↗';
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 12px;
        color: #f59e0b;
        font-weight: bold;
    }

    .custom_modal_content .data-unchanged {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%) !important;
        border-color: #10b981 !important;
        color: #047857 !important;
        position: relative;
    }

    .custom_modal_content .data-unchanged::after {
        content: '✓';
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 12px;
        color: #10b981;
        font-weight: bold;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .custom_modal_content .data-comparison-card {
            margin-bottom: 16px;
        }
        
        .custom_modal_content .data-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
        
        .custom_modal_content .data-value {
            text-align: left;
        }
    }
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

        <!-- Action Buttons -->
        {{-- <div class="d-flex justify-content-end gap-3 mt-4 custom-modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeCustomModal()">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
                Cancel
            </button>
            <button type="button" id="leaveEmployeeBtn" class="btn btn-primary">
                <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                Leave Employee
            </button>
        </div> --}}
    </div>
</div>

<script>
    // Function to populate data comparison
    // function populateDataComparison(existingData, updatedData) {
    //     // Populate existing data
    //     if (existingData) {
    //         document.getElementById('existing_name').textContent = existingData.name || 'N/A';
    //         document.getElementById('existing_dob').textContent = existingData.dob || 'N/A';
    //         document.getElementById('existing_gender').textContent = existingData.gender || 'N/A';
    //         document.getElementById('existing_relationship').textContent = existingData.relationship || 'N/A';
    //     }

    //     // Populate updated data
    //     if (updatedData) {
    //         document.getElementById('updated_name').textContent = updatedData.name || 'N/A';
    //         document.getElementById('updated_dob').textContent = updatedData.dob || 'N/A';
    //         document.getElementById('updated_gender').textContent = updatedData.gender || 'N/A';
    //         document.getElementById('updated_relationship').textContent = updatedData.relationship || 'N/A';
    //     }

    //     // Highlight differences
    //     highlightDifferences();
    // }

    // // Function to highlight differences between existing and updated data
    // function highlightDifferences() {
    //     const fields = ['name', 'dob', 'gender', 'relationship'];
        
    //     fields.forEach(field => {
    //         const existingValue = document.getElementById(`existing_${field}`).textContent;
    //         const updatedValue = document.getElementById(`updated_${field}`).textContent;
            
    //         const existingElement = document.getElementById(`existing_${field}`);
    //         const updatedElement = document.getElementById(`updated_${field}`);
            
    //         // Remove existing highlight classes
    //         existingElement.classList.remove('data-changed', 'data-unchanged');
    //         updatedElement.classList.remove('data-changed', 'data-unchanged');
            
    //         if (existingValue !== updatedValue) {
    //             // Values are different - highlight as changed
    //             existingElement.classList.add('data-changed');
    //             updatedElement.classList.add('data-changed');
    //         } else {
    //             // Values are the same - highlight as unchanged
    //             existingElement.classList.add('data-unchanged');
    //             updatedElement.classList.add('data-unchanged');
    //         }
    //     });
    // }

    // // Sample data population - replace with actual data from your backend
    // document.addEventListener('DOMContentLoaded', function() {
    //     // Example data - replace with actual data from your controller
    //     const existingData = {
    //         name: 'John Doe',
    //         dob: '1990-01-15',
    //         gender: 'Male',
    //         relationship: 'Self'
    //     };

    //     const updatedData = {
    //         name: 'John Smith',
    //         dob: '1990-01-20',
    //         gender: 'Male',
    //         relationship: 'Spouse'
    //     };

    //     // Populate the comparison when modal loads
    //     populateDataComparison(existingData, updatedData);
    // });