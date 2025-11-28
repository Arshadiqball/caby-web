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
                        <div class="row g-3">
                            <div class="col-xxl-4 col-sm-6">
                                <div class="search-box">
                                    <input type="text" id="search_value" name="search_value" class="form-control search" placeholder="Search for driver ID, name or Email...">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-xxl-2 col-sm-6">
                                <div>
                                    <select class="form-control" data-choices data-choices-search-false name="company" id="company">
                                        <option value="all">All Companies</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}">{{ $company->company_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <!--end col-->

                            <div class="col-xxl-2 col-sm-6">
                                <div>
                                    <select class="form-control" data-choices data-choices-search-false name="status" id="idStatus">
                                        <option value="all">All Status</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xxl-2 col-sm-6">
                                <div>
                                    <select class="form-control" data-choices data-choices-search-false name="gender" id="idGender">
                                        <option value="all">All Gender</option>
                                        <option value="1">Male</option>
                                        <option value="2">Female</option>
                                        <option value="3">Unknown</option>
                                    </select>
                                </div>
                            </div>

                            <!--end col-->
                            <div class="col-xxl-2 col-sm-4">
                                <div>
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
                            <table class="table table-nowrap align-middle" id="DriversReportTable">
                                <thead class="text-muted table-light">
                                    <tr class="text-uppercase">
                                        <th>Sl No</th>
                                        <th>Driver ID</th>
                                        <th>Limousine Company</th>
                                        <th>Name</th>
                                        <th>Gender</th>
                                        <th>Email</th>
                                        <th>Phone</th>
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

    <script>
        jQuery(document).ready(function(){
            var table = $('#DriversReportTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: false, // Disable the default search box
                ajax: {
                    url: "{{ route('admin.reports.drivers.list') }}",
                    type:'GET',
                    data: function(d) {
                        // Add the external search value to the request
                        d.search.value = $('#search_value').val();
                        d.company      = $('#company').val();
                        d.vehicle_type = $('#vehicle_type').val();
                        d.gender       = $("#idGender").val();
                        d.status       = $("#idStatus").val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center' },
                    {
                        data:"user_code",
                        title: "Driver ID",
                        render: function (data, type, row) {
                            return "<span class='fw-medium link-primary'>"+row.user_code+"</span>";
                        }
                        , className: 'text-center'
                    },
                    { data: 'driver_company.company_name', name: 'company_id', className: 'text-center' },
                    { data: 'name', name: 'name', className: 'text-center' },
                    { data: 'gender_text', name:'gender', className: 'text-center', orderable: false, searchable: false},
                    { data:"email", name: "email", className: 'text-center'},
                    {
                        // Merged Column
                        data: null, // Indicates that this column does not map directly to the data source
                        title: 'Phone',
                        render: function (data, type, row) {
                            // Merge 'name' and 'position' into a single string
                            return `${row.dial_code} ${row.phone}`;
                        }, className: 'text-center', orderable:false, searchable: false
                    },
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
            $('#filterButton').click(function () {
                table.ajax.reload();
            });

            $('#export-excel').click(function () {
                window.location.href = '{{ route('admin.reports.drivers.export.excel') }}?' + $('#DriverReportForm').serialize();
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
