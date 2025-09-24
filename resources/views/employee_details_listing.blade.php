<?php 
    $companyId = $companyId ?? null;
?>
<table class="employee-table" id="employees-table">
    <thead>
        <tr>
            <th>
                <span>NAME</span>
                <div class="sort-icons">
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="18,15 12,9 6,15"></polyline>
                    </svg>
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6,9 12,15 18,9"></polyline>
                    </svg>
                </div>
            </th>
            <th>
                <span>EMAIL</span>
                <div class="sort-icons">
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="18,15 12,9 6,15"></polyline>
                    </svg>
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6,9 12,15 18,9"></polyline>
                    </svg>
                </div>
            </th>
            <th>
                <span>CONTACT NO</span>
                <div class="sort-icons">
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="18,15 12,9 6,15"></polyline>
                    </svg>
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6,9 12,15 18,9"></polyline>
                    </svg>
                </div>
            </th>
            <th>
                <span>GENDER</span>
                <div class="sort-icons">
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="18,15 12,9 6,15"></polyline>
                    </svg>
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6,9 12,15 18,9"></polyline>
                    </svg>
                </div>
            </th>
            <th>
                <span>DOB</span>
                <div class="sort-icons">
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="18,15 12,9 6,15"></polyline>
                    </svg>
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6,9 12,15 18,9"></polyline>
                    </svg>
                </div>
            </th>
            <th>
                <span>POLICY START DATE</span>
                <div class="sort-icons">
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="18,15 12,9 6,15"></polyline>
                    </svg>
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6,9 12,15 18,9"></polyline>
                    </svg>
                </div>
            </th>
             <th>
                 <span>POLICY END DATE</span>
                 <div class="sort-icons">
                     <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                         <polyline points="18,15 12,9 6,15"></polyline>
                     </svg>
                     <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                         <polyline points="6,9 12,15 18,9"></polyline>
                     </svg>
                 </div>
             </th>
             <th>
                <span>UHID</span>
                <div class="sort-icons">
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="18,15 12,9 6,15"></polyline>
                    </svg>
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6,9 12,15 18,9"></polyline>
                    </svg>
                </div>
            </th>
            <th>
                <span>SUM INSURED</span>
                <div class="sort-icons">
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="18,15 12,9 6,15"></polyline>
                    </svg>
                    <svg class="sort-icon" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6,9 12,15 18,9"></polyline>
                    </svg>
                </div>
            </th>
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
            ajax: "{{ route('employees.data', $companyId) }}",
            columns: [
                { data: 'user_name', name: 'user_name' },
                { data: 'user_email', name: 'user_email' },
                { data: 'user_contact_no', name: 'user_contact_no' },
                { data: 'user_gender', name: 'user_gender' },
                { data: 'user_dob', name: 'user_dob' },
                { data: 'policy_start_date', name: 'policy_start_date' },
                { data: 'policy_end_date', name: 'policy_end_date' },
                { data: 'uhid', name: 'uhid' },
                { data: 'sum_insured', name: 'sum_insured' },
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