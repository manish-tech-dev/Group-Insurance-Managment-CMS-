<?php 
    $companyId = $companyId ?? null;
?>
<table class="employee-table" id="hr-table">
    <thead>
        <tr>
            <th><span>NAME</span></th>
            <th><span>EMAIL</span></th>
            <th><span>CONTACT NO</span></th>
            <th><span>GENDER</span></th>
            <th><span>DOB</span></th>
        </tr>
    </thead>
</table>

<script>
    $(document).ready(function() {
        var debounceTimeout;
        var table = $('#hr-table').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 5, // show 5 records per page
            ajax: "{{ route('hr.data', $companyId) }}",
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
                { data: 'user_name', name: 'user_name' },
                { data: 'user_email', name: 'user_email' },
                { data: 'user_contact_no', name: 'user_contact_no' },
                { data: 'user_gender', name: 'user_gender' },
                { data: 'user_dob', name: 'user_dob' },
            ]
        });

        $('#hr-table_filter input').unbind().bind('keyup', function() {
            var value = $(this).val();
            clearTimeout(debounceTimeout);
            debounceTimeout = setTimeout(function(){
                table.search(value).draw();
            }, 300);
        });
    });
</script>