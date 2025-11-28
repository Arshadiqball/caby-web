@extends('admin.templates.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset("admin_assets/assets/css/jquery.dataTables.min.css") }}">
    <link href="{{ asset('admin_assets/plugins/notification/toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card" id="orderList">
                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">Vehicle Types</h5>
                        </div>
                        <div class="col-sm-auto">
                            <div class="d-flex gap-1 flex-wrap">
                                <a type="button" class="btn btn-primary add-btn" href="{{ route('admin.vehicle_types.create') }}" ><i class="ri-add-line align-bottom me-1"></i>Create New Vehicle Types</a>
                                <!-- <button type="button" class="btn btn-info"><i class="ri-file-download-line align-bottom me-1"></i> Export</button> -->
                                <button class="btn btn-soft-danger" id="remove-actions" onClick="deleteMultiple()"><i class="ri-delete-bin-2-line"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <form>
                        <div class="row g-3">
                            <div class="col-xxl-5 col-sm-6">
                                <div class="search-box">
                                    <input type="text" class="form-control search" placeholder="Search for Vehicle Type, Position or something..." id="search_table">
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
                            <table class="table table-nowrap align-middle" id="vehicleTypesTable">
                                <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Sl No</th>
                                    <th>Capacity</th>
                                    <th>Name</th>
                                    <th>Image</th>
                                    <th>Icon </th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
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
        $(document).ready(function(){
            var table = $('#vehicleTypesTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: false,
                ajax: {
                    url: "{{ route('admin.vehicle_types.list') }}",
                    type:'GET',
                    data: function(d) {
                        d.search.value = $('#search_table').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex',className: 'text-center' },
                    { data: 'position', name: 'position', className: 'text-center' },
                    { data: 'name', name: 'name', className: 'text-center' },
                    { data: 'image', name: 'image', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'map_icon', name: 'map_icon', orderable: false, searchable: false,className: 'text-center' },
                    { data: 'status', name: 'status', orderable: false, className: 'text-center'},
                    { data: 'formatted_created_at', name: 'created_at', searchable: false, className: 'text-center'},
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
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
                table.draw();
            });

            $("body").on("click", ".remove-item-btn", function () {
                let id = $(this).data("id");
                let href = $(this).attr('href');
                Swal.fire({
                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/trash.svg" class="img-fluid">',
                    text: "Do you want to delete vehicle type?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, keep it!',
                    reverseButtons: true,
                    customClass: {
                        confirmButton: 'custom-ok-button-class',
                        cancelButton: 'btn custom-cancel-button-class',
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: href,
                            type: 'delete',
                            dataType: 'json',
                            data: {
                                "_token": "{{ csrf_token() }}",
                            },
                            success: function(response) {
                                if (response.status == "success") {
                                    Swal.fire({
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">',
                                        text: response.message,
                                        confirmButtonText: "OK", // Optional: Change the text of the button
                                        customClass: {
                                            confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                        }
                                    }).then(() => {
                                        // Reload the page after the timer ends
                                        table.draw();
                                    });
                                } else {
                                    Swal.fire({
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                        text: response.message,
                                        confirmButtonText: "OK", // Optional: Change the text of the button
                                        customClass: {
                                            confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                        }
                                    });
                                }
                            },
                            error: function(jqXhr, textStatus, errorMessage) {
                                if (xhr.status === 404 || xhr.status === 500) {
                                    Swal.fire({
                                        text: xhr.responseJSON.message,
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                        confirmButtonText: "OK", // Optional: Change the text of the button
                                        customClass: {
                                            confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                        }
                                    });
                                } else {
                                    Swal.fire({
                                        text: "Something went wrong. Please try again later.",
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                        confirmButtonText: "OK", // Optional: Change the text of the button
                                        customClass: {
                                            confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                        }
                                    });
                                }
                            }
                        });
                    }
                });
            });

            $("body").on("change", ".vehicle-type-status", function () {
                let status = $(this).prop('checked');
                let id     = $(this).data("id");
                var checkbox = $(this);
                setTimeout(function () {
                    Swal.fire({
                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/status.svg" class="img-fluid">',
                        text: "Do you want to change the Status?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, change it!',
                        cancelButtonText: 'No, keep it!',
                        reverseButtons: true,
                        customClass: {
                            confirmButton: 'custom-ok-button-class',
                            cancelButton: 'btn custom-cancel-button-class',
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: "{{ route("admin.vehicle_types.status") }}",
                                type: 'post',
                                dataType: 'json',
                                data: {
                                    "_token" : "{{ csrf_token() }}",
                                    "id"     : id,
                                    "status" : ((status==true)?1:0)
                                },
                                success: function(response) {
                                    if (response.status == "success") {
                                        Swal.fire({
                                            iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">',
                                            text: response.message,
                                            confirmButtonText: "OK", // Optional: Change the text of the button
                                            customClass: {
                                                confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                            }
                                        });
                                    } else {
                                        Swal.fire({
                                            iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                            text: response.message,
                                            confirmButtonText: "OK", // Optional: Change the text of the button
                                            customClass: {
                                                confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                            }
                                        });
                                    }
                                },
                                error: function(jqXhr, textStatus, errorMessage) {
                                    if (xhr.status === 404 || xhr.status === 500) {
                                        Swal.fire({
                                            text: xhr.responseJSON.message,
                                            iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                            confirmButtonText: "OK", // Optional: Change the text of the button
                                            customClass: {
                                                confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                            }
                                        });
                                    } else {
                                        Swal.fire({
                                            text: "Something went wrong. Please try again later.",
                                            iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                            confirmButtonText: "OK", // Optional: Change the text of the button
                                            customClass: {
                                                confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                            }
                                        });
                                    }
                                }
                            });

                        } else {
                            checkbox.prop('checked', !checkbox.prop('checked'));
                        }
                    });
                }, 0);
            });
        });
    </script>
@stop
