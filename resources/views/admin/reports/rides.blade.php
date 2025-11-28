@extends('admin.templates.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset("admin_assets/assets/css/jquery.dataTables.min.css") }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

@endsection
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card" id="orderList">
                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">Ride Report</h5>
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
                    <form id="RidesReportForm" name="RidesReportForm" novalidate>
                        <div class="row g-3">
                            <div class="col-xxl-2 col-sm-4">

                                <label for="search_value">Search by Booking Code</label>
                                <input type="text" id="search_value" name="search_value" class="form-control search" placeholder="Search here..." />
                                {{--<i class="ri-search-line search-icon"></i>--}}

                            </div>
                            <!--end col-->
                            <div class="col-xxl-2 col-sm-4">
                                <div>
                                    <label for="payment_status">Payment Status</label>
                                    <select class="form-control" data-choices data-choices-search-false name="payment_status" id="payment_status">
                                        <option value="all" selected>All Payment Status</option>
                                        <option value="1">{{ get_payment_type_text(PAYMENT_TYPE_CARD) }}</option>
                                        <option value="2">{{ get_payment_type_text(PAYMENT_TYPE_CASH) }}</option>
                                        <option value="3">{{ get_payment_type_text(PAYMENT_TYPE_WALLET) }}</option>
                                        <option value="4">{{ get_payment_type_text(PAYMENT_TYPE_APPLE_PAY) }}</option>
                                        <option value="5">{{ get_payment_type_text(PAYMENT_TYPE_GOOGLE_PAY) }}</option>
                                        <option value="6">{{ get_payment_type_text(PAYMENT_TYPE_SAMSUNG_PAY) }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <div>
                                    <label for="booking_status">Booking Status</label>
                                    <select class="form-control" data-choices data-choices-search-false name="booking_status" id="booking_status">
                                        <option value="all" selected>All Booking Status</option>
                                        <option value="0"> {{ booking_status_text(BOOKING_STATUS_PENDING) }}</option>
                                        <option value="1"> {{ booking_status_text(BOOKING_CABY_ON_THE_WAY) }}</option>
                                        <option value="2"> {{ booking_status_text(BOOKING_CABY_ARRIVED_ON_PICKUP_POINT) }}</option>
                                        <option value="3"> {{ booking_status_text(BOOKING_CABY_STARTED_JURNEY) }}</option>
                                        <option value="4"> {{ booking_status_text(BOOKING_COMPLETED) }}</option>
                                        <option value="10"> {{ booking_status_text(BOOKING_CANCELLED) }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <label for="start_date">Ride Starts From</label>
                                <input type="text" name="start_date" id="start_date" class="form-control" placeholder="Start Date" max="{{ $today }}">
                            </div>
                            <div class="col-xxl-2 col-sm-4">
                                <label for="end_date">Ride End Date</label>
                                <input type="text" id="end_date" name="end_date" class="form-control search" placeholder="End Date" max="{{ $today }}">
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
                            <table class="table table-nowrap align-middle" id="RidesReportTable">
                                <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Sl No</th>
                                    <th>Booking Code</th>
                                    <th>Amount</th>
                                    <th>Payment Type</th>
                                    <th>Driver Name</th>
                                    <th>Rider Name</th>
                                    <th>Vehicle Type</th>
                                    <th>Status</th>
                                    <th>Booked On</th>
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
            var table = $('#RidesReportTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: false,
                ajax: {
                    url: "{{ route('admin.reports.rides.list') }}",
                    type:'GET',
                    data: function(d) {
                        // Add the external search value to the request
                        d.search.value   = $('#search_value').val();
                        d.status         = $('#idStatus').val();
                        d.start_date     = $("#start_date").val();
                        d.end_date       = $("#end_date").val();
                        d.payment_status = $("#payment_status").val();
                        d.booking_status = $("#booking_status").val();
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, errorMessages) {
                                $("input[name=" + key + "], select[name=" + key + "]").after('<label class="error">' + errorMessages[0] + '</label>');
                            });
                        }
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center' },
                    {
                        data:"booking_code",
                        title: "Booking Code",
                        render: function (data, type, row) {
                            return "<span class='fw-medium link-primary'>"+row.booking_code+"</span>";
                        }, className: 'text-center'
                    },
                    { data: 'total_charge', name: 'total_charge', className: 'text-center' },
                    { data: 'payment_type_text', name:'payment_type', className: 'text-center'},
                    { data: 'driver.name', name:'driver.name', className: 'text-center'},
                    { data: 'user.name', name: "user.name", className: 'text-center'},
                    /*{
                        data: null, // Indicates that this column does not map directly to the data source
                        title: 'Phone',
                        render: function (data, type, row) {
                            return `${row.dial_code} ${row.phone}`;
                        }
                    },*/
                    { data: 'vehicle_type.name', name:"vehicle_type.name", searchable: false, className: 'text-center', orderable: false},
                    { data: 'booking_status_text', name: 'booking_status', searchable: false, orderable: false, className: 'text-center'},
                    { data: 'format_created_at', name: 'created_at', searchable: false, className: 'text-center'},
                ],
                columnDefs: [{
                    targets: 0,
                    searchable: false,
                    orderable: false,
                }],
                order: [[8, 'desc']],
                pageLength: 10
            });

            $('#export-excel').click(function () {
                window.location.href = '{{ route('admin.reports.rides.export.excel') }}?' + $('#RidesReportForm').serialize();
            });

            $('#search_value').on('keyup', function() {
                table.draw();
            });

            $('[name="payment_status"]').change(function () {
                table.ajax.reload();
            });

            $('[name="booking_status"]').change(function () {
                table.ajax.reload();
            });

            $("#RidesReportForm").validate({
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
