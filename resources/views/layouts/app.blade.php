@props(['is_temp_password' => false])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="{{ asset('js/common.js') }}"></script>
        {{-- <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script> --}}
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
        
        <link rel="icon" href="{{ asset('images/fondostech_circle_logo.png') }}" type="image/png">
        <!-- Toastr CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
        <!-- DataTables CSS -->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Scripts -->
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <!-- From Uiverse.io by david-mohseni --> 
        <div class="page-overlay" id="spinner-loader">
            <div class="loader">
                <div class="bar1"></div>
                <div class="bar2"></div>
                <div class="bar3"></div>
                <div class="bar4"></div>
                <div class="bar5"></div>
                <div class="bar6"></div>
                <div class="bar7"></div>
                <div class="bar8"></div>
                <div class="bar9"></div>
                <div class="bar10"></div>
                <div class="bar11"></div>
                <div class="bar12"></div>
            </div>
        </div>

        <div class="min-h-screen main-container">
            @if($is_temp_password)
                <div class="alert alert-warning">
                    <strong>Warning!</strong> Your password is temporary. Please change it right now.
                </div>
            @else
                @include('layouts.navigation')
            @endif

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        
        <style>
            .toast {
                width: 400px !important;   /* set custom width */
                max-width: 100%; /* prevent overflow on small screens */
            }

            .employee-table {
                width: 100% !important;
            }
            .server-side-table-renderer .dataTables_wrapper .dataTables_filter input {
                border: 1px solid #d1d5db;
                border-radius: 6px;
                padding: 8px 30px;
                font-size: 14px;
                background-color: white;
                margin-left: 8px;
                width: 250px;
                transition: all 0.2s ease;
            }

            .server-side-table-renderer .dataTables_wrapper .dataTables_filter input:focus {
                outline: none;
                border-color: #6a5acd;
                box-shadow: 0 0 0 3px rgba(106, 90, 205, 0.1);
            }

            .server-side-table-renderer .dataTables_wrapper .dataTables_filter input::placeholder {
                color: #9ca3af;
                font-size: 14px;
            }


            .server-side-table-renderer .dataTables_wrapper .dataTables_filter::before {
                display: none;
            }

            .server-side-table-renderer .dataTables_wrapper .dataTables_filter{
                position: absolute !important;
                right: 0px;
                top: -52px;
            }
            .server-side-table-renderer .dataTables_wrapper .dataTables_paginate {
                float: right;
                text-align: right;
                margin-bottom: 20px;
                margin-top: 5px;
            }

            .server-side-table-renderer .dataTables_wrapper .dataTables_paginate .paginate_button {
                padding: 8px 12px;
                margin: 0 2px;
                border: 1px solid #d1d5db;
                border-radius: 6px;
                background: white;
                color: #374151;
                text-decoration: none;
                font-size: 14px;
                transition: all 0.2s ease;
            }

            .server-side-table-renderer .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
                background: #f3f4f6;
                border-color: #9ca3af;
                color: #374151;
            }

            .server-side-table-renderer .dataTables_wrapper .dataTables_paginate .paginate_button.current {
                background: #6a5acd;
                border-color: #6a5acd;
                color: white;
            }

            .server-side-table-renderer .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
                background: #f9fafb;
                color: #9ca3af;
                cursor: not-allowed;
            }

            .server-side-table-renderer .employee-table thead th:first-child {
                padding-left: 24px !important;
            }
            .server-side-table-renderer .employee-table tbody td:first-child {
                padding-left: 24px !important;
            }
            div.server-side-table-renderer .dataTables_wrapper div.dataTables_info {
                padding-left: 24px !important;
            }
            div.server-side-table-renderer .dataTables_wrapper div.dataTables_filter,
            div.dataTables_wrapper div.dataTables_paginate{
                padding-right: 12px !important;
            }
            .server-side-table-renderer .dataTables_length{
                display: none;
            }
            .server-side-table-renderer .dataTables_filter{
                position: absolute !important;
                right: 0px;
                bottom: 360px;
            }

            .employee-table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            font-size: 13px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            }

            .employee-table thead {
                background-color: #f8f9fa;
            }

            .employee-table th {
                padding: 12px 16px;
                text-align: left;
                font-weight: 600;
                color: #333;
                border-bottom: 2px solid #e9ecef;
                font-size: 12px;
                white-space: nowrap;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .employee-table th.sortable {
                cursor: pointer;
                position: relative;
                user-select: none;
            }

            .employee-table th.sortable:hover {
                background-color: #e9ecef;
            }
        
            .employee-table td {
                padding: 12px 16px;
                border-bottom: 1px solid #f1f3f4;
                color: #555;
                font-size: 13px;
                white-space: nowrap;
            }

            .employee-table tbody tr:nth-child(even) {
                background-color: #f8f9fa;
            }

            .employee-table tbody tr:nth-child(odd) {
                background-color: white;
            }

            .employee-table tbody tr:hover {
                background-color: #e3f2fd !important;
            }

            .employee-table tbody tr:last-child td {
                border-bottom: none;
            }

            /* Owner Link Styles */
            .employee-table .owner-link {
                color: #6a5acd;
                text-decoration: none;
                font-weight: 500;
            }

            .employee-table .owner-link:hover {
                color: #0056b3;
                text-decoration: underline;
            }

            /* Actions Column Styles */
            .employee-table .actions {
                display: flex;
                gap: 12px;
                align-items: center;
            }

            .employee-table .action-link {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                color: #6a5acd;
                text-decoration: none;
                font-size: 13px;
                font-weight: 500;
                transition: color 0.2s ease;
                padding-left: 10px;
            }

            .employee-table .action-link:hover {
                color: #5a4fcf;
                text-decoration: none;
            }

            .employee-table .action-link svg {
                flex-shrink: 0;
            }

            /* Sort States */
            .employee-table th.sort-asc .sort-icon:first-child {
                color: #6a5acd;
            }

            .employee-table th.sort-desc .sort-icon:last-child {
                color: #6a5acd;
            }
            .employee-table {
                background-color: #f8f9fa;
            }

             /* Tab Navigation Styles */
            .tab-navigation {
                background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
                /* border-radius: 12px; */
                padding: 7px 8px;
                margin-bottom: 15px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                border: 1px solid #e5e7eb;
                /* width: 30%; */
            }

            .tab-list {
                display: flex;
                list-style: none;
                margin: 0;
                padding: 0;
                /* gap: 4px; */
            }

            .tab-item {
                flex: 1;
            }

            .tab-button {
                width: 100%;
                padding: 8px 20px;
                background: transparent;
                border: 2px solid transparent;
                /* border-radius: 8px; */
                font-size: 14px;
                font-weight: 600;
                color: #6b7280;
                cursor: pointer;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                position: relative;
                overflow: hidden;
            }

            .tab-button::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(106, 90, 205, 0.1), transparent);
                transition: left 0.5s ease;
            }

            .tab-button:hover::before {
                left: 100%;
            }

            /* .tab-button:hover {
                color: #6a5acd;
                background: rgba(106, 90, 205, 0.05);
                border-color: rgba(106, 90, 205, 0.2);
                transform: translateY(-1px);
            } */

            .tab-button.active {
                background: linear-gradient(135deg, #6a5acd 0%, #5a4fcf 100%);
                color: white;
                border-color: #6a5acd;
                box-shadow: 0 4px 12px rgba(106, 90, 205, 0.3);
                transform: translateY(-2px);
            }

            .tab-button.active::before {
                display: none;
            }

            .tab-icon {
                width: 16px;
                height: 16px;
                transition: all 0.3s ease;
            }

            .tab-button.active .tab-icon {
                transform: scale(1.1);
            }

            .tab-content {
                display: none;
                animation: fadeInUp 0.4s ease;
            }

            .tab-content.active {
                display: block;
            }


            .tab-panel {
                background: white;
                border-radius: 12px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
                border: 1px solid #e5e7eb;
            }

            .tab-panel-title {
                font-size: 18px;
                font-weight: 700;
                color: #1f2937;
                margin-bottom: 10px;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .tab-panel-subtitle {
                font-size: 14px;
                color: #6b7280;
                margin-bottom: 20px;
            }
            .card-container{
                padding: 1rem;
            }
            .add-employee-link {
                padding: 0px 15px 18px 0px;
                font-size: 16px;
            }
            /* Tab Content Styling */
        </style>
        <!-- Toastr JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        
        <!-- Toastr Configuration -->
        <script>
            toastr.options = {
                "closeButton": true,
                "debug": false,
                "newestOnTop": false,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };

            // common js
            function showError(element, errorId, customMessage = null) {
                clearError(element);
                if (element) {
                    element.classList.add('is-invalid');
                }
                const errorDiv = document.getElementById(errorId);
                if (errorDiv) {
                    if (customMessage) {
                        errorDiv.textContent = customMessage;
                    }
                    errorDiv.classList.add('show');
                }
            }

            function clearError(element) {
                if (element) {
                    element.classList.remove('is-invalid');
                    const errorDivs = element.parentElement.querySelectorAll('.invalid-feedback');
                    errorDivs.forEach(errorDiv => {
                        errorDiv.classList.remove('show');
                    });
                }
            }

            function clearAllErrors() {
                document.querySelectorAll('.is-invalid').forEach(element => {
                    element.classList.remove('is-invalid');
                });

                document.querySelectorAll('.invalid-feedback').forEach(errorDiv => {
                    errorDiv.classList.remove('show');
                });
            }
            $(".form-input-item").on('change', function() {
                $(this).removeClass('is-invalid');
                $(this).closest('.input-item-container').find('.invalid-feedback').removeClass('show');
            });

            function clearInputError(element) {
                $(element).removeClass('is-invalid');
                $(element).closest('.input-item-container').find('.invalid-feedback').removeClass('show');
            }
        </script>
    </body>
</html>
