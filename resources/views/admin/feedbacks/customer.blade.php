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
                            <h5 class="card-title mb-0">Customer Feedbacks</h5>
                        </div>

                    </div>
                </div>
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
                            <table class="table table-nowrap align-middle" id="CustomerFeedbackTable">
                                <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Sl No</th>
                                    <th>Trip ID</th>
                                    <th>Status</th>
                                    <th>Customer Name</th>
                                    <th>Overall rating</th>
                                    <th>Driver Name</th>
                                    <th>Driver Rating</th>
                                    <th>Recommend Rating</th>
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
            var table = $('#CustomerFeedbackTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: false, // Disable the default search box
                ajax: {
                    url: "{{ route('admin.feedbacks.customer.list') }}",
                    type:'GET',
                    data: function(d) {
                        // Add the external search value to the request
                        d.search.value = $('#search_table').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center' },
                    {
                        data:"booking_code",
                        render: function (data, type, row) {
                            return "<span class='fw-medium link-primary'>"+row.booking_code+"</span>";
                        },
                        className: 'text-center'
                    },
                    { data: 'booking_status_text', name: 'booking_status', className: 'text-center', searchable: false, orderable: false },
                    { data: 'user.name', name: 'user_id', orderable: false, searchable: false, className: 'text-center' },
                    {
                        // Merged Column
                        data: null, // Indicates that this column does not map directly to the data source
                        title: 'Overall Rating',
                        render: function (data, type, row) {
                            // Merge 'name' and 'position' into a single string
                            return `<span><i class=" ri-star-fill"></i></span> ${row.overall_rating}`;
                        }, className: 'text-center', orderable: false
                    },
                    { data:"driver.name", name:"driver_id", className: 'text-center', orderable: false},
                    {
                        // Merged Column
                        data: null, // Indicates that this column does not map directly to the data source
                        title: 'Driver Rating',
                        render: function (data, type, row) {
                            // Merge 'name' and 'position' into a single string
                            return `<span><i class=" ri-star-fill"></i></span> ${row.driver_rating}`;
                        }, className: 'text-center', orderable: false
                    },
                    {
                        // Merged Column
                        data: null, // Indicates that this column does not map directly to the data source
                        title: 'Recommended Rating',
                        render: function (data, type, row) {
                            // Merge 'name' and 'position' into a single string
                            return `<span><i class=" ri-star-fill"></i></span> ${row.refer_friend_rating}`;
                        }, className: 'text-center', orderable: false
                    },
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
            $('#search_table').on('keyup', function() {
                // Trigger the search for DataTable using the external input value
                table.draw();
            });
        });
    </script>
@stop
