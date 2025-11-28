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
                            <h5 class="card-title mb-0">Reports Drivers</h5>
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
                        <div class="row g-2">
                            <div class="col-xxl-3 col-sm-4">
                                <label for="search_value" class="line-limit-1">Search for ID, Name ...</label>
                                <input type="text" id="search_value" name="search_value" class="form-control search" placeholder="Search for ID, Name ...">
                            </div>
                            <!--end col-->
                            <!--end col-->

                            <div class="col-xxl-3 col-sm-4">
                                <label for="start_date" class="line-limit-1">Joining Date starts From</label>
                                <input type="text" name="start_date" id="start_date" class="form-control" placeholder="Start Date" max="{{ $today }}">
                            </div>
                            <div class="col-xxl-3 col-sm-4">
                                <label for="end_date" class="line-limit-1">Joining Date Ends </label>
                                <input type="text" id="end_date" name="end_date" class="form-control search" placeholder="End Date" max="{{ $today }}">
                            </div>

                            <!--end col-->
                            <div class="col-xxl-3 col-sm-4">
                                <div class="search-box">
                                    <label for="filterButton">&nbsp;</label>
                                    <button type="button" class="btn btn-primary w-100" id="filterButton" name="filterButton"> <i class="ri-equalizer-fill me-1 align-bottom"></i>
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
                            <table class="table table-nowrap align-middle" id="CustomerAccountsTable">
                                <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Sl No</th>
                                    <th>Customer ID</th>
                                    <th>Customer Name</th>
                                    <th>Phone</th>
                                    <th>Gender</th>
                                    <th>Date of Registration</th>
                                    <th>Wallet Amount</th>
                                    <th>Total Amount Spend</th>
                                    <th>Total Rides</th>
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
            var table = $('#CustomerAccountsTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: false, // Disable the default search box
                ajax: {
                    url: "{{ route('admin.accounts.customers.list') }}",
                    type:'GET',
                    data: function(d) {
                        // Add the external search value to the request
                        d.search.value = $('#search_value').val();
                        d.company      = $('#company').val();
                        d.start_date   = $("#start_date").val();
                        d.end_date     = $("#end_date").val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center' },
                    {
                        data:"user_code",
                        render: function (data, type, row) {
                            return "<span class='fw-medium link-primary'>"+row.user_code+"</span>";
                        }
                        , className: 'text-center'
                    },
                    { data: 'name', name: 'name', className: 'text-center' },
                    {
                        // Merged Column
                        data: null, // Indicates that this column does not map directly to the data source
                        render: function (data, type, row) {
                            // Merge 'name' and 'position' into a single string
                            return `${row.dial_code} ${row.phone}`;
                        }, className: 'text-center', orderable:false, searchable: false
                    },
                    { data: 'gender_text', name: 'gender', className: 'text-center' },

                    { data: 'format_created_at', name: 'created_at', searchable: false, className: 'text-center'},

                    { data: 'wallet_amount', name: 'wallet_amount', searchable: false, className: 'text-center', orderable: false},
                    {
                        // Merged Column
                        data: null, // Indicates that this column does not map directly to the data source
                        render: function (data, type, row) {
                            // Merge 'name' and 'position' into a single string
                            return row.total_spend?row.total_spend: '---';
                        }, className: 'text-center', orderable:false, searchable: false
                    },
                    { data:"total_rides", name: "total_rides", orderable: false, searchable: false}



                ],
                columnDefs: [{
                    targets: 0,
                    searchable: false,
                    orderable: false,
                }],
                order: [[5, 'desc']],
                pageLength: 10
            });
            $('#filterButton').click(function () {
                table.ajax.reload();
            });

            $('#search_value').on('keyup', function() {
                // Trigger the search for DataTable using the external input value
                table.draw();
            });

            $("#company").change(function () {
                table.ajax.reload();
            });
            $("#idStatus").change(function () {
                table.ajax.reload();
            });
            $("#idGender").change(function () {
                table.ajax.reload();
            });
        });
    </script>
@stop
