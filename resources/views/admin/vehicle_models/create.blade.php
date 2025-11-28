@extends('admin.templates.layout')
@section('content')
    <form id="vehicleModelForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        @csrf

                        <input type="hidden" name="id" value="{{ $id }}">

                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="make" class="form-label">Vehicle Make</label>
                                    <select class="form-select" data-trigger id="make" required name="make">
                                        <option value="">Select a Make</option>
                                        @foreach($makes as $make)
                                            <option value="{{ $make->id }}" {{ $make->id==$make_id ? 'selected':'' }}>{{ $make->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="vehicle-name-field" class="form-label">Vehicle Model</label>
                                    <input type="text" id="vehicle-name-field" name="name" class="form-control" placeholder="Enter Vehicle Model" required value="{{ old('name', $name) }}" />
                                </div>

                            </div>
                        </div>


                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="status-field" class="form-label">Status</label>
                                    <select class="form-select" data-trigger id="status-field" required name="status">
                                        <option value="1" {{ old('status', $status)==1 ? 'selected':'' }}>Active</option>
                                        <option value="0" {{ old('status', $status)==0 ? 'selected':'' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <button type="button" class="btn btn-dark w-sm" onclick="history.back()">Back</button>
                            <button type="submit" class="btn btn-primary w-sm" id="submitButton">Submit</button>
                        </div>

                    </div>
                </div>
                <!-- end card -->

            </div>
            <!-- end col -->

            <div class="col-lg-4">

            </div>
            <!-- end col -->
        </div>
        <!-- end row -->

    </form>
@stop

@section('script')
<script>
    jQuery(document).ready(function(){
        $("#vehicleModelForm").validate({
            rules: {
                name: { required: true, maxlength: 255 },
                make: { required: true },
                status: { required: true }
            },
            messages: {
                make: {
                    required: "Vehicle Make is required."
                },
                name: {
                    required: "Name is required.",
                    maxlength: "Name cannot exceed 255 characters."
                },
                image: {
                    extension: "Only JPG, JPEG, and PNG files are allowed for the image.",
                    required: "Image is required."
                },
                map_icon: {
                    extension: "Only JPG, JPEG, and PNG files are allowed for the map icon.",
                    required: "Map Icon is required."
                },
                status: {
                    required: "Please select the status."
                }
            },
            errorPlacement: function (error, element) {
                error.appendTo(element.parent());
            },
            submitHandler: function (form) {

                // Use FormData to handle file uploads
                let formData = new FormData(form);
                $.ajax({
                    url: "{{ route('admin.vehicle_models.store') }}", // Change to your route
                    type: "POST",
                    data: formData,
                    processData: false, // Required for file upload
                    contentType: false,
                    beforeSend: function (xhr) {
                        // Set the CSRF token in the AJAX request header
                        xhr.setRequestHeader('X-CSRF-Token', $('meta[name="csrf-token"]').attr('content'));
                    },
                    success: function (response) {
                        if(response.status == "success") {
                            Swal.fire({
                                text: response.message,
                                iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">',
                                confirmButtonText: "OK", // Optional: Change the text of the button
                                customClass: {
                                    confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Redirect to the next page
                                    window.location.href = "{{ route('admin.vehicle_models') }}";
                                }
                            });
                        } else {
                            Swal.fire({
                                text: response.message,
                                iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                confirmButtonText: "OK", // Optional: Change the text of the button
                                customClass: {
                                    confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                }
                            });
                        }

                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, errorMessages) {
                                $("input[name=" + key + "], select[name=" + key + "]").after('<label class="error">' + errorMessages[0] + '</label>');
                            });
                        } else if(xhr.status == 500){
                            Swal.fire({
                                text:  xhr.responseJSON.message,
                                iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                confirmButtonText: "OK", // Optional: Change the text of the button
                                customClass: {
                                    confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                }

                            });
                        } else {
                            Swal.fire({
                                text: "Something went wrong. Please try later",
                                iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                confirmButtonText: "OK", // Optional: Change the text of the button
                                customClass: {
                                    confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                }
                            });
                        }
                    }
                });
                return false; // Prevent the default form submission
            }
        });

        @if($id)
        let initialFormData = getFormState();
        $('#submitButton').prop('disabled', true);

        // Function to get the current form state (including file inputs)
        function getFormState() {
            let formState = {};
            $('#vehicleModelForm')
                .find('input, select')
                .each(function () {
                    if (this.type === 'file') {
                        formState[this.name] = this.files.length > 0 ? this.files[0].name : null;
                    } else {
                        formState[this.name] = $(this).val();
                    }
                });
            return formState;
        }

        // Compare two objects to check if form data has changed
        function isFormChanged(initial, current) {
            return JSON.stringify(initial) !== JSON.stringify(current);
        }

        // Monitor form changes
        $('#vehicleModelForm').on('input change', function () {
            let currentFormData = getFormState();
            if (isFormChanged(initialFormData, currentFormData)) {
                $('#submitButton').prop('disabled', false);
            } else {
                $('#submitButton').prop('disabled', true);
            }
        });
        @endif

    });
</script>
@stop
