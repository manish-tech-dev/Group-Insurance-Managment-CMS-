<?php 
    $companyBase64Id = $companyBase64Id ?? null;
    $employeeBase64Id = $employeeBase64Id ?? 0;
    $role = auth()->user()->role->name;
    $isEmployee = false;
    if(auth()->user()->role->name == 'employee'){
        $isEmployee = true;
    };
?>
<table class="employee-table" id="allRequests-table">
    <thead>
        <tr>
            <th><span>NAME</span></th>
            <th><span>GENDER</span></th>
            <th><span>DOB</span></th>
            <th><span>RELATION</span></th>
            <th><span>STATUS</span></th>
            <th><span>CREATED AT</span></th>
            <th><span>REQUEST TYPE</span></th>
            <th><span>ACTIONS</span></th>
        </tr>
    </thead>
</table>
 <!--   Edit Raised Requests Modal -->
 <div class="modal custom-modal fade" id="editRaisedRequestsModal" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-container" id="editRaisedRequestsModalContent">
    </div>
</div>

<!--   View Raised Requests Modal -->
 <div class="modal custom-modal fade" id="viewRaisedRequestsModal" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-container" id="viewRaisedRequestsModalContent">
    </div>
</div>

<script>
    $(document).ready(function() {
        var debounceTimeout;
        var isEmployee = '{{ $isEmployee }}';
        var columns = [
            { data: 'user_name', name: 'user_name' },
            { data: 'user_gender', name: 'user_gender' },
            { data: 'user_dob', name: 'user_dob' },
            { data: 'user_type', name: 'user_type' },
            { data: 'status', name: 'status' },
            { data: 'created_at', name: 'created_at' },
            { data: 'request_type', name: 'request_type' },
            { data: 'actions', name: 'actions' }
        ];
        // Destroy existing DataTable if it exists
        if ($.fn.DataTable.isDataTable('#allRequests-table')) {
            $('#allRequests-table').DataTable().destroy();
        }
        
        var table = $('#allRequests-table').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 5, // show 5 records per page
            ajax: "{{ route('all.raised.requests.data', ['companyId' => $companyBase64Id, 'employeeId' => $employeeBase64Id]) }}",
            language: {
                search: "",
                searchPlaceholder: "Search all raised requests...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "No entries found",
                infoFiltered: "(filtered from _MAX_ total entries)",
                processing: "Loading...",
                emptyTable: "No all raised requests found",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            },
            columns: columns
        });

        $('#allRequests-table_filter input').unbind().bind('keyup', function() {
            var value = $(this).val();
            clearTimeout(debounceTimeout);
            debounceTimeout = setTimeout(function(){
                table.search(value).draw();
            }, 300);
        });
    });

    function approvedRaisedRequestsData(requestId)
    {
        if(!requestId){
            alert('Request ID is required');
            return;
        }
        if(confirm('Are you sure you want to approve this request?')){
            $.ajax({
                url: "{{ route('approved.raised.requests.data') }}",
                type: "POST",
                data: { id: requestId },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if(response.status){
                        toastr.success(response.message, 'Success', {
                            timeOut: 2000, // toast display time
                            onHidden: function() {
                                window.location.href = '{{ route("dashboard") }}';
                            }
                        });
                    }else{
                        toastr.error(response.message, 'Error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseJSON.message);
                    toastr.error(xhr.responseJSON.message, 'Error');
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

    function editRaisedRequestsData(obj){
        var requestId = $(obj).attr('value');
        var requestType = $(obj).attr('data-request-type');
        let url = '';
        if(requestType=='leave'){
            url = "{{ route('employee.leave.modal') }}";
            data = {
                id: requestId,
                isUpdateRaiseRequest: true
            }
        }else{
            url = "{{ route('edit.raised.request.modal') }}";
            data = {
                id: requestId,
            }
        }
        if(!requestId){
            toastr.error('Request ID is required', 'Error');
            return;
        }
        $.ajax({
            url: url,
            type: "POST",
            data: data,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // if(response.status){
                    $('#editRaisedRequestsModalContent').html(response);
                    $('#editRaisedRequestsModal').modal('show');
                // }else{
                //     toastr.error(response.message, 'Error');
                // }
            },   
            beforeSend: function() {
                $("#spinner-loader").show();
            },
            complete: function() {
                $("#spinner-loader").hide();
            },
            error: function(xhr, status, error) {
                toastr.error(xhr.responseJSON.error, 'Error');
            }
        });
    }

    function viewRaisedRequestsData(requestId)
    {
        if(!requestId){
            alert('Request ID is required');
            return;
        }
        $.ajax({
            url: "{{ route('view.raised.requests.data') }}",
            type: "POST",
            data: { id: requestId },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log(response);
                if(response){
                    $('#viewRaisedRequestsModalContent').html(response);
                    $('#viewRaisedRequestsModal').modal('show');
                }else{
                    toastr.error(response.message, 'Error');
                }
            },
            error: function(xhr, status, error) {
                toastr.error(xhr.responseJSON.message ?? 'Something went wrong', 'Error');
            },
            beforeSend: function() {
                $("#spinner-loader").show();
            },
            complete: function() {
                $("#spinner-loader").hide();
            },
        });
    }
</script>