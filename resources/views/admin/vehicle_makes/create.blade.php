@extends('admin.templates.layout')
@section('content')
    <form id="vehicleMakeForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        @csrf

                        <input type="hidden" name="id" value="{{ $id }}" id="id">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="vehicle-name-field" class="form-label">Vehicle Make</label>
                                    <input type="text" id="vehicle-name-field" name="name" class="form-control" placeholder="Enter Vehicle Make" required value="{{ old('name', $name) }}" />
                                </div>
                            </div>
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


                        <div class="row">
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
                        <div class="d-flex justify-content-between mb-3">
                            <button type="button" class="btn btn-dark w-sm" onclick="history.back()">Back</button>
                            <button type="submit" class="btn btn-primary w-sm" id="submitButton">Submit</button>
                        </div>
                    </div>

                </div>

                <!-- end card -->

            </div>
            <!-- end col -->
        </div>
        <!-- end row -->

    </form>
    @include('admin.templates.modals.preview')
@stop

@section('script')
<script>
    jQuery(document).ready(function(){
        $("#vehicleMakeForm").validate({
            rules: {
                name: { required: true, maxlength: 255 },
                image: { required: (($("#id").val()!= "")?false:true),extension: "jpg|jpeg|png" },
                status: { required: true }
            },
            messages: {
                name: {
                    required: "Name is required.",
                    maxlength: "Name cannot exceed 255 characters."
                },
                image: {
                    extension: "Only JPG, JPEG, and PNG files are allowed for the image.",
                    required: "Image is required."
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
                    url: "{{ route('admin.vehicle_makes.store') }}", // Change to your route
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
                                    window.location.href = "{{ route('admin.vehicle_makes') }}";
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
                        }else if(xhr.status == 500){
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


        let initialFormData = getFormState();
        $('#submitButton').prop('disabled', true);

        // Function to get the current form state (including file inputs)
        function getFormState() {
            let formState = {};
            $('#vehicleMakeForm')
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
        $('#vehicleMakeForm').on('input change', function () {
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
