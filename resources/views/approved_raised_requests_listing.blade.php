<?php 
    $companyBase64Id = $companyBase64Id ?? null;
    $employeeBase64Id = $employeeBase64Id ?? 0;
?>
<table class="employee-table" id="approvedRequests-table">
    <thead>
        <tr>
            <th><span>NAME</span></th>
            <th><span>GENDER</span></th>
            <th><span>DOB</span></th>
            <th><span>USER TYPE</span></th>
            <th><span>STATUS</span></th>
            <th><span>CREATED AT</span></th>
            {{-- <th><span>ACTIONS</span></th> --}}
        </tr>
    </thead>
</table>

<script>
    $(document).ready(function() {
        var debounceTimeout;
        
        // Destroy existing DataTable if it exists
        if ($.fn.DataTable.isDataTable('#approvedRequests-table')) {
            $('#allRequests-table').DataTable().destroy();
        }
        
        var table = $('#approvedRequests-table').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 5, // show 5 records per page
            ajax: "{{ route('all.raised.requests.data', ['companyId' => $companyBase64Id, 'employeeId' => $employeeBase64Id, 'type' => 'approved'])}}",
            language: {
                search: "",
                searchPlaceholder: "Search approved raised requests...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "No entries found",
                infoFiltered: "(filtered from _MAX_ total entries)",
                processing: "Loading...",
                emptyTable: "No approved raised requests found",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            },
            columns: [
                { data: 'user_name', name: 'user_name' },
                { data: 'user_gender', name: 'user_gender' },
                { data: 'user_dob', name: 'user_dob' },
                { data: 'user_type', name: 'user_type' },
                { data: 'status', name: 'status' },
                { data: 'created_at', name: 'created_at' },
                // { data: 'actions', name: 'actions' }
            ]
        });

        $('#approvedRequests-table_filter input').unbind().bind('keyup', function() {
            var value = $(this).val();
            clearTimeout(debounceTimeout);
            debounceTimeout = setTimeout(function(){
                table.search(value).draw();
            }, 300);
        });
    });
</script>