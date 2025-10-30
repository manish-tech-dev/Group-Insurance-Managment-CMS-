<?php 
    $companyBase64Id = $companyBase64Id ?? null;
?>
<table class="employee-table" id="employees-table">
    <thead>
        <tr>
            <th><span>EMP ID</span></th>
            <th><span>NAME</span></th>
            <th><span>EMAIL</span></th>
            <th><span>CONTACT NO</span></th>
            <th><span>GENDER</span></th>
            <th><span>DOB</span></th>
            <th><span>POLICY START DATE</span></th>
            <th><span>POLICY END DATE</span></th>
            <th><span>UHID</span></th>
            <th><span>SUM INSURED</span></th>
            <th><span>STATUS</span></th>
            <th>ACTIONS</th>
        </tr>
    </thead>
</table>

<script>
    $(document).ready(function() {
        var debounceTimeout;
        var table = $('#employees-table').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 5, // show 5 records per page
            ajax: "{{ route('employees.data', $companyBase64Id) }}",
            language: {
                search: "",
                searchPlaceholder: "Search employees...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "No entries found",
                infoFiltered: "(filtered from _MAX_ total entries)",
                processing: "Loading...",
                emptyTable: "No employees found",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            },
            columns: [
                { data: 'emp_id', name: 'emp_id' },
                { data: 'user_name', name: 'user_name' },
                { data: 'user_email', name: 'user_email' },
                { data: 'user_contact_no', name: 'user_contact_no' },
                { data: 'user_gender', name: 'user_gender' },
                { data: 'user_dob', name: 'user_dob' },
                { data: 'policy_start_date', name: 'policy_start_date' },
                { data: 'policy_end_date', name: 'policy_end_date' },
                { data: 'uhid', name: 'uhid' },
                { data: 'sum_insured', name: 'sum_insured' },
                { data: 'status', name: 'status' },
                { data: 'actions', name: 'actions' }
            ]
        });

        $('#employees-table_filter input').unbind().bind('keyup', function() {
            var value = $(this).val();
            clearTimeout(debounceTimeout);
            debounceTimeout = setTimeout(function(){
                table.search(value).draw();
            }, 300);
        });
    });
</script>