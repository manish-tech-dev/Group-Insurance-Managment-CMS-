<?php 
    $companyId = $companyId ?? null;
?>
<style>
    #company-details-table_paginate .paginate_button{
        padding: 0px !important;
    }
</style>
<table class="employee-table" id="company-details-table">
    <thead>
        <tr>
            <th>COMPANY NAME</th>
            <th>INDUSTRY TYPE</th>
            <th>EMPLOYEE TYPE</th>
            <th>CONTACT NO.</th>
            <th>EMAIL</th>
            <th>PIN CODE</th>
            <th>ACTIONS</th>
        </tr>
    </thead>
</table>

<script>
    $(document).ready(function() {
        var debounceTimeout;
        var table = $('#company-details-table').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 5, // show 5 records per page
            ajax: "{{ route('company.data') }}",
            language: {
                search: "",
                searchPlaceholder: "Search companies...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "No entries found",
                infoFiltered: "(filtered from _MAX_ total entries)",
                processing: "Loading...",
                emptyTable: "No companies found",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            },
            columns: [
                { data: 'company_name', name: 'company_name' },
                { data: 'industry_type', name: 'industry_type' },
                { data: 'employee_type', name: 'employee_type' },
                { data: 'company_phone', name: 'company_phone' },
                { data: 'company_email', name: 'company_email' },
                { data: 'pin_code', name: 'pin_code' },
                { data: 'action', name: 'action' },
            ]
        });

        $('#company-details-table_filter input').unbind().bind('keyup', function() {
            var value = $(this).val();
            clearTimeout(debounceTimeout);
            debounceTimeout = setTimeout(function(){
                table.search(value).draw();
            }, 300);
        });
    });
</script>