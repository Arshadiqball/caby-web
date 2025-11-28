@extends('admin.templates.layout')
@section('content')
    <form id="vehicleTypeForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        @csrf

                        <input type="hidden" name="id" value="{{ $id }}" id="id">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="vehicle-name-field" class="form-label">Vehicle Type</label>
                                    <input type="text" id="vehicle-name-field" name="name" class="form-control" placeholder="Enter Vehicle Type" required value="{{ old('name', $name) }}" />
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="position-field" class="form-label">Capacity</label>
                                    <input type="number" id="position-field" name="position" class="form-control number-only" placeholder="Enter Capacity" value="{{ old('position', $position) }}" />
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
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper" id="file-upload-wrapper-{{$id}}">
                                    <label for="file-upload" class="form-label">Vehicle Image (JPEG, JPG or PNG is supported) </label>
                                    <input class="form-control image-preview" id="file-upload-{{$id}}" name="image" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>
                        </div>




                        <div class="row">

                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper">
                                    <label for="map-image-input">Vehicle Map Icon (JPEG, JPG or PNG is supported)</label>
                                    <input class="form-control image-preview" id="map-image-input" name="map_icon" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <button type="button" class="btn btn-dark w-sm" onclick="history.back()">Back</button>
                            <button type="submit" class="btn btn-primary w-sm" id="submitButton">Submit</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>
    @include('admin.templates.modals.preview')
@stop

@section('script')
<script type="text/javascript">

    jQuery(document).ready(function(){




        var elementValue = $('#id').val();
        $("#vehicleTypeForm").validate({
            rules: {
                position: { required: false, digits: true },
                name: { required: true, maxlength: 255 },
                image: { required: (($("#id").val()!= "")?false:true),extension: "jpg|jpeg|png" },
                map_icon: { required: (($("#id").val()!= "")?false:true), extension: "jpg|jpeg|png" },
                status: { required: true }
            },
            messages: {
                position: {
                    required: "Capacity is required.",
                    digits: "Please enter a valid number."
                },
                name: {
                    required: "Name is required.",
                    maxlength: "Name cannot exceed 255 characters."
                },
                image: {
                    extension: "Only JPG, JPEG, and PNG files are allowed for the image.",
                    required: "Vehicle Image is required."
                },
                map_icon: {
                    extension: "Only JPG, JPEG, and PNG files are allowed for the map icon.",
                    required: "Vehicle Map Icon is required."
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
                    url: "{{ route('admin.vehicle_types.store') }}", // Change to your route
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
                                // title: "New Vehicle Type Created Successfully",
                                iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">',
                                text: response.message,
                                confirmButtonText: "OK", // Optional: Change the text of the button
                                customClass: {
                                    confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Redirect to the next page
                                    window.location.href = "{{ route('admin.vehicle_types') }}";
                                }
                            });
                        } else {
                            Swal.fire({
                                // title: "Vehicle Type",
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
                        } else if(xhr.status === 500){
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

        $("#vehicle-image-input").change(function(event) {
            let file = event.target.files[0];
            if (file && /image\/(jpeg|png|jpg)/.test(file.type)) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    $("#vehicle-img").attr("src", e.target.result).show();
                };
                reader.readAsDataURL(file);
            } else {
                $("#vehicle-img").attr("src", "{{ asset('admin_assets/assets/img/placeholder.jpg') }}").show();
            }
        });

        $("#map-image-input").change(function(event) {
            let file = event.target.files[0];
            if (file && /image\/(jpeg|png|jpg)/.test(file.type)) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    $("#map-img").attr("src", e.target.result).show();
                };
                reader.readAsDataURL(file);
            } else {
                $("#map-img").attr("src", "{{ asset('admin_assets/assets/img/placeholder.jpg') }}").show();
            }
        });

    });
    @if(!empty($id))
    document.addEventListener('DOMContentLoaded', function () {
        const existingFile = {
            type: 'image', // Possible values: 'image', 'pdf'
            url: '{{ $image }}' // URL of the existing file
        };

        const fileUploadInput = $('.image-preview');
        const previewContainer = $("#file-upload-{{$id}}").closest(".file-upload-wrapper").find(".preview-container");
        WebApp.loadExistingFilePreview(existingFile, previewContainer);
        const existingFileMap = {
            type: 'image', // Possible values: 'image', 'pdf'
            url: '{{ $map_icon }}' // URL of the existing file
        };
        const previewContainerMap = $("#map-image-input").closest(".file-upload-wrapper").find(".preview-container");
        WebApp.loadExistingFilePreview(existingFileMap, previewContainerMap);

        let initialFormData = getFormState();
        $('#submitButton').prop('disabled', true);

        // Function to get the current form state (including file inputs)
        function getFormState() {
            let formState = {};
            $('#vehicleTypeForm')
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
        $('#vehicleTypeForm').on('input change', function () {
            let currentFormData = getFormState();
            if (isFormChanged(initialFormData, currentFormData)) {
                $('#submitButton').prop('disabled', false);
            } else {
                $('#submitButton').prop('disabled', true);
            }
        });
    });
    @endif
</script>
@stop
