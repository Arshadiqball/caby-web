@extends('admin.templates.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset("admin_assets/assets/css/jquery.dataTables.min.css") }}">
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card" id="orderList">
                {{--<div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">Customer Complaints</h5>
                        </div>

                    </div>
                </div>--}}
                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <form>
                        <div class="row g-3">
                            <div class="col-xxl-5 col-sm-6">
                                <div class="search-box">
                                    <input type="text" class="form-control search" placeholder="Search for Trip ID or something..." id="search_table">
                                    <i class="ri-search-line search-icon"></i>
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
                            <table class="table table-nowrap align-middle" id="CustomerComplaintsTable">
                                <thead class="text-muted table-light">
                                    <tr class="text-uppercase">
                                        <th>Sl No</th>
                                        <th>Trip ID</th>
                                        <th>Customer Name</th>
                                        <th>Driver Name</th>
                                        <th>Ride Info</th>
                                        <th>Status</th>
                                        <th>Date</th>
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
            var table = $('#CustomerComplaintsTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: false, // Disable the default search box
                ajax: {
                    url: "{{ route('admin.complaints.customer.list') }}",
                    type:'GET',
                    data: function(d) {
                        // Add the external search value to the request
                        d.search.value = $('#search_table').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center' },
                    {
                        data:"booking.booking_code",
                        render: function (data, type, row) {
                            return "<span class='fw-medium link-primary'>"+row.booking.booking_code+"</span>";
                        },className: 'text-center'
                    },
                    { data: 'complainant.name', name: 'complainant_name', orderable: false, searchable: false, className: 'text-center' },
                    {
                        data: null,
                        className: 'text-center',
                        render: function (data, type, row) {
                            return (row.booking.driver?row.booking.driver.name:'N/A');
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        // Merged Column
                        data: null, // Indicates that this column does not map directly to the data source
                        title: 'Ride Info',
                        render: function (data, type, row) {
                            // Merge 'name' and 'position' into a single string
                            return'<div>'+row.booking.dropoff_location_name+' <br><span class="text-muted">'+ row.booking.format_created_at +'</span><br><span class="text-muted">'+(row.booking.driver?row.booking.driver.driver_details.vehicle_type.name:'N/A')+' - ' +(row.booking.driver?row.booking.driver.driver_details.vehicle_make.name:'N/A') + ' ' + (row.booking.driver?row.booking.driver.driver_details.vehicle_model.name:'N/A')+'</span></div>';
                        },
                        className: 'text-center',
                        orderable: false,
                        searchable: false
                    },
                    { data:'status.name', 'name':'status_id', className: 'text-center', orderable: false, searchable: false},
                    { data: 'format_created_at', name: 'created_at', searchable: false, className: 'text-center'},
                ],
                columnDefs: [{
                    targets: 0,
                    searchable: false,
                    orderable: false,
                }],
                order: [[6, 'desc']],
                pageLength: 10
            });
            $('#search_table').on('keyup', function() {
                // Trigger the search for DataTable using the external input value
                table.draw();
            });
        });
    </script>
@stop
