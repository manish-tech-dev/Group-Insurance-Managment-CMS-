

function closeCustomModal() {
    $('.custom-modal').modal('hide');
}

function updateUserRequestDetails(obj) {
    if(validateForm()){
        
        let assignBtn = obj;
        let originalText = assignBtn.innerHTML;
        let existingSystemData = [];
        let formDate = $(obj).parents('.form-modal-actions').siblings('.form-item-container').serialize();
        // let isFormRequest = document.getElementById('isFormRequest');
        // let isFormRequestValue = isFormRequest ? (isFormRequest.value || null) : null;
        let exstingSystemDataElem = document.getElementById('exstingSystemData');
        let exstingSystemData = exstingSystemDataElem ? (exstingSystemDataElem.value || null) : null;
        if(exstingSystemData){
            existingSystemData = JSON.parse(exstingSystemData);
        }
        $.ajax({
            url: '/request-to-update-details',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            data: {
                formDate: formDate,
                existingSystemData: existingSystemData,
            },
            success: function(response) {
                if(response.success){
                    toastr.success(response.message, 'Success', {
                        timeOut: 2000, // toast display time
                        onHidden: function() {
                            window.location.href = '/dashboard';
                        }
                    });
                }else{
                    if(response.error){
                        for (let key in response.error) {
                            if (response.error.hasOwnProperty(key)) {
                                console.log("Key:", key, "Value:", response.error[key]);
                                showError(document.getElementById(key), key + '_error', response.error[key]);
                            }
                        }
                    }
                    toastr.error(response.message, 'Error');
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
            },beforeSend: function() {
                assignBtn.innerHTML = `<svg class="icon" fill="currentColor" viewBox="0 0 20 20" style="animation: spin 1s linear infinite;">
                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.61A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                </svg>Updating...`;
                assignBtn.disabled = true;
            },
            complete: function() {
                assignBtn.innerHTML = originalText;
                assignBtn.disabled = false;
            }
        })
    }
}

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