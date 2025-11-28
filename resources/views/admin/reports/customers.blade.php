@extends('admin.templates.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset("admin_assets/assets/css/jquery.dataTables.min.css") }}">
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card" id="orderList">
                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">Customer Reports</h5>
                        </div>
                        <div class="col-sm-auto">
                            <div class="d-flex gap-1 flex-wrap">
                                {{--<button type="button" class="btn btn-info" id="export-pdf"><i class="ri-file-download-line align-bottom me-1"></i> Export to PDF</button>--}}
                                <button type="button" class="btn btn-info" id="export-excel"><i class="ri-file-download-line align-bottom me-1"></i> Export to Excel</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <form id="DriverReportForm" name="DriverReportForm" novalidate>
                        <div class="row g-3">
                            <div class="col-xxl-3 col-sm-4">
                                <label for="search_value">Search by User Code, Name, Email</label>
                                <input type="text" id="search_value" name="search_value" class="form-control search" placeholder="Search for User Code, Name or Email..." />
                            </div>
                            <!--end col-->
                            <div class="col-xxl-1 col-sm-4">
                                <div>
                                    <label for="idStatus">Status</label>
                                    <select class="form-control" data-choices data-choices-search-false name="status" id="idStatus">
                                        <option value="all" selected>All Status</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>


                            </div>
                            <!--end col-->
                            <div class="col-xxl-1 col-sm-4">
                                <div>
                                    <label for="idGender">Gender</label>
                                    <select class="form-control" data-choices data-choices-search-false name="gender" id="idGender">
                                        <option value="all" selected>All gender</option>
                                        <option value="1">Male</option>
                                        <option value="2">Female</option>
                                        <option value="3">N/A</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <label for="start_date">Registration Starts From</label>
                                <input type="text" name="start_date" id="start_date" class="form-control" max="{{ $today }}" placeholder="Start Date From">

                            </div>
                            <div class="col-xxl-2 col-sm-4">

                                <label for="end_date">Registration End Date</label>
                                <input type="text" id="end_date" name="end_date" class="form-control" placeholder="End Date" max="{{ $today }}">

                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <div class="search-box">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary w-100" id="filterButton" name="filterButton"> <i class="ri-equalizer-fill me-1 align-bottom"></i>
                                        Filters
                                    </button>
                                </div>
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->
                    </form>
                </div>
                <div class="card-body pt-0 mt-4">
                    <div>

                        <div class="table-responsive table-card mb-1" >
                            <table class="table table-nowrap align-middle" id="CustomersReportTable">
                                <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Sl No</th>
                                    <th>User Code</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Gender</th>
                                    <th>Status</th>

                                    {{--<th>Date of Birth</th>

                                    <th>Wallet Amount</th>--}}
                                    <th>Registered On</th>
                                </tr>
                                </thead>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>
        <!--end col-->
    </div>
@stop

@section('script')
    <script src="{{ asset("admin_assets/assets/js/jquery.dataTables.min.js") }}"></script>
    <script type='text/javascript' src="{{asset('/')}}admin_assets/assets/libs/flatpickr/flatpickr.min.js"></script>

    <script>
        jQuery(document).ready(function(){
            const startDatePicker = flatpickr("#start_date", {
                enableTime: false, // Set to true if you need a time picker
                dateFormat: "Y-m-d", // Customize the format (e.g., YYYY-MM-DD)
                maxDate: "today",
                onChange: function(selectedDates, dateStr) {
                    // Set the minimum date for the End Date picker
                    endDatePicker.set('minDate', dateStr);
                    document.getElementById("end_date").value = "";
                }
            });

            const endDatePicker = flatpickr("#end_date", {
                enableTime: false, // Set to true if you need a time picker
                dateFormat: "Y-m-d", // Customize the format (e.g., YYYY-MM-DD)
                maxDate: "today"
            });
            var table = $('#CustomersReportTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: false, // Disable the default search box
                ajax: {
                    url: "{{ route('admin.reports.customers.list') }}",
                    type:'GET',
                    data: function(d) {
                        // Add the external search value to the request
                        d.search.value  = $('#search_value').val();
                        d.status        = $('#idStatus').val();
                        d.gender        = $("#idGender").val();
                        d.start_date    = $("#start_date").val();
                        d.end_date      = $("#end_date").val();
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            // Handle validation errors
                            const errors = xhr.responseJSON.errors;

                            // Clear previous error messages
                            $(".server-error").remove();

                            // Display errors dynamically
                            /*for (let field in errors) {
                                const errorMessage = errors[field][0];
                                const inputField = $(`[name="${field}"]`);
                                inputField
                                    .closest("div")
                                    .append(`<span class="server-error" style="color:red;">${errorMessage}</span>`);
                            }*/
                            $.each(errors, function (key, errorMessages) {
                                $("input[name=" + key + "], select[name=" + key + "]").after('<label class="error">' + errorMessages[0] + '</label>');
                            });
                        }
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center'},
                    {
                        data:"user_code",
                        title: "User Code",
                        render: function (data, type, row) {
                            return "<span class='fw-medium link-primary'>"+row.user_code+"</span>";
                        }, className: 'text-center', orderable: false
                    },
                    { data: 'name', name: 'name', className: 'text-center' },
                    { data:"email", name: "email", className: 'text-center', orderable: false},
                    {
                        // Merged Column
                        data: null, // Indicates that this column does not map directly to the data source
                        title: 'Phone',
                        render: function (data, type, row) {
                            // Merge 'name' and 'position' into a single string
                            return row.dial_code?`${row.dial_code} ${row.phone}`:"N/A";
                        }, className: 'text-center', orderable:false
                    },
                    { data: 'gender_text', name: 'gender', searchable: false, className: 'text-center', orderable:false},
                    { data: 'status_text', name: 'status', searchable: false, className: 'text-center', orderable: false},
                    /*{ data: 'dob', name: 'dob', searchable: false},


                    { data: 'wallet_amount', name:'wallet_amount'},*/
                    { data: 'format_created_at', name: 'created_at', searchable: false, className: 'text-center'},
                ],
                columnDefs: [{
                    targets: 0,
                    searchable: false,
                    orderable: false,
                }],
                order: [[7, 'desc']],
                pageLength: 10
            });
            /*$('#filterButton').click(function () {
                table.ajax.reload();
            });
*/
            $('#export-excel').click(function () {
                window.location.href = '{{ route('admin.reports.customers.export.excel') }}?' + $('#DriverReportForm').serialize();
            });

            $('#export-pdf').click(function () {
                window.location.href = '{{ route('admin.reports.drivers.export.pdf') }}?' + $('#DriverReportForm').serialize();
            });
            $('#search_value').on('keyup', function() {
                // Trigger the search for DataTable using the external input value
                table.draw();
            });
            $('[name="status"]').change(function () {
                table.ajax.reload();
            });

            $('#idGender').change(function () {
                table.ajax.reload();
            });

            $("#DriverReportForm").validate({
                rules: {
                    start_date: {
                        date: true,
                        startBeforeEnd: true // Custom rule to check start_date < end_date
                    },
                    end_date: {
                        date: true,
                        maxDateToday: true // Custom rule to check end_date <= today
                    }
                },
                messages: {
                    start_date: {
                        required: "Start date is required.",
                        date: "Please enter a valid date.",
                        startBeforeEnd: "Start date cannot be after the end date."
                    },
                    end_date: {
                        required: "End date is required.",
                        date: "Please enter a valid date.",
                        maxDateToday: "End date cannot be after today."
                    }
                },
                submitHandler: function (form) {
                    // Perform AJAX request to server
                    /*const formData = $(form).serialize(); // Serialize form data
                    $.ajax({
                        url: "/your-server-endpoint", // Replace with your endpoint URL
                        method: "POST",
                        data: formData,
                        success: function (response) {
                            if (response.success) {
                                // If the server validation passes, handle success
                                alert("Filter applied successfully!");
                            } else {
                                // If the server returns validation errors, display them
                                displayServerErrors(response.errors);
                            }
                        },
                        error: function (xhr) {
                            // Handle unexpected errors
                            alert("An error occurred while processing your request.");
                        }
                    });*/
                    table.ajax.reload();
                    return false;
                }
            });

            $.validator.addMethod(
                "startBeforeEnd",
                function (value, element) {
                    const startDate = new Date(value);
                    const endDateVal = $("#end_date").val(); // Get end_date value
                    if (!endDateVal) {
                        return true; // If end_date is empty, skip validation
                    }
                    const endDate = new Date(endDateVal);
                    return this.optional(element) || startDate <= endDate;
                },
                "Start date cannot be after the end date."
            );

            // Custom validation method to check that end_date is not in the future
            $.validator.addMethod(
                "maxDateToday",
                function (value, element) {
                    const endDate = new Date(value);
                    const today = new Date();
                   // today.setHours(0, 0, 0, 0); // Normalize to midnight
                    return this.optional(element) || endDate <= today;
                },
                "End date cannot be after today."
            );
            $('#start_date').change(function() {
                $('#end_date').val('');  // Clear the end date field
            });


        });
    </script>
@stop
