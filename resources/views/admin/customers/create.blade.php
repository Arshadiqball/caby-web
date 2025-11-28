@extends('admin.templates.layout')
@section('content')
    <form id="customerForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="user_code" value="{{ $user_code }}">
        <input type="hidden" name="id" value="{{ $id }}" id="id">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="product-title-input">ID</label>
                                    <input type="text" class="form-control" value="{{ $user_code }}" placeholder="ID" readonly>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="dial_code" class="form-label w-100">Mobile number</label>
                                    <div class="row">
                                        <div class="col-4">
                                            <select class="form-select" id="dial_code" name="dial_code"data-choices data-choices-search-false>
                                                <option value="971" @if($dial_code=="971") selected @endif>+971</option>
                                                <option value="91" @if($dial_code == "91") selected @endif>+91</option>
                                            </select>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" id="phone" name="phone" class="form-control w-100 number-only" placeholder="Enter Mobile number" required value="{{ $phone }}" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="first_name">First name</label>
                                    <input type="text" class="form-control no_special_chars" id="first_name" name="first_name"  placeholder="Enter First Name" required value="{{ $first_name }}">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="last_name">Last name</label>
                                    <input type="text" class="form-control no_special_chars" id="last_name" name="last_name"  placeholder="Enter Last Name" required value="{{ $last_name }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="gender">Gender</label>
                                    <select class="form-select" id="gender" data-choices data-choices-search-false name="gender">
                                        <option value="1" @if($gender==1) selected @endif>Male</option>
                                        <option value="2" @if($gender==2) selected @endif>Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="dob">Date of Birth</label>
                                    <input type="text" data-provider="flatpickr" data-date-format="d M, Y" class="form-control flatpickr-input" id="dob" name="dob" value="{{ $dob }}" placeholder="Date of Birth" required max="{{ $today }}">
                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="email">Email address</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required value="{{ $email }}">

                                </div>

                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="password">Password</label>
                                    <input type="password" class="form-control" id="password"  placeholder="Password" name="password">

                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                                    <input type="password" class="form-control" id="password_confirmation"  placeholder="Confirm Password" name="password_confirmation">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper" id="file-upload-wrapper-{{$id}}">
                                    <label for="file-upload" class="form-label">Customer Image (JPEG, JPG or PNG is supported) </label>
                                    <input class="form-control image-preview" id="file-upload-{{$id}}" name="user_image" type="file">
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

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="choices-publish-status-input" class="form-label">Status</label>

                            <select name="status" class="form-select" id="choices-publish-status-input" data-choices data-choices-search-false>
                                <option value="1" @if($status ==1) selected @endif>Active</option>
                                <option value="0" @if($status ==2 ) selected @endif>Inactive</option>
                            </select>
                        </div>


                    </div>
                    <!-- end card body -->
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
    <script type='text/javascript' src="{{asset('/')}}admin_assets/assets/libs/flatpickr/flatpickr.min.js"></script>
    <script>
        jQuery(document).ready(function(){
            flatpickr("#dob", {
                enableTime: false, // Set to true if you need a time picker
                dateFormat: "Y-m-d", // Customize the format (e.g., YYYY-MM-DD)
                maxDate: "today",
            });

            $("#customerForm").validate({
                rules: {
                    user_image: {
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png"
                    },
                    dial_code:{
                        required : true,
                        digits:true
                    },
                    phone:{
                        required : true,
                        digits:true,
                        maxlength: 10
                    },
                    first_name: {
                        required: true,
                        maxlength: 255
                    },
                    last_name: {
                        required: true,
                        maxlength: 255
                    },

                    email: {
                        required: true,
                        email: true
                    },
                    password: {
                        required: (($("#id").val()!= "")?false:true),
                        minlength: 8,
                    },
                    password_confirmation: {
                        required: (($("#id").val()!= "")?false:true),
                        equalTo: "#password", // Must match the password field
                    },
                    dob: {
                        required: true,
                        date: true,
                        pastDate: true,
                    },
                    gender:{
                        required : true
                    },

                    status: {
                        required: true
                    },
                },
                messages: {
                    user_image: {
                        extension: "Only JPG, JPEG, and PNG files are allowed for the Customer Image.",
                        required: "Customer Image is required."
                    },
                    dial_code:{
                        required: "Dial Code is required",
                        pattern: "Dial code must start with a '+' followed by numbers."
                    },
                    phone:{
                        required:"Mobile Number is required",
                        digits:"Mobile number should be number format",
                        maxlength: "Mobile Number cannot exceed 10 characters."
                    },
                    first_name: {
                        required: "First Name is required.",
                        maxlength: "First Name cannot exceed 255 characters."
                    },
                    last_name: {
                        required: "Last Name is required.",
                        maxlength: "Last Name cannot exceed 255 characters."
                    },

                    email: {
                        required: "Email address is required",
                        email: "Please enter a valid email address."  // Error message for invalid email format
                    },

                    password: {
                        required: "Password is required",
                        minlength: "Password must be at least 8 characters long",
                    },
                    password_confirmation: {
                        required: "Please confirm your password",
                        equalTo: "Passwords do not match",
                    },
                    dob: {
                        required: "Date of birth is required.",
                        date: "Please enter a valid date.",
                        pastDate: "Date of Birth must be a past date.",
                        max: "Date of Birth must be a past date.",
                    },

                    gender: {
                        required:  "Gender is required."
                    },
                    status: {
                        required: "Please select the status."
                    },
                },
                errorPlacement: function (error, element) {
                    error.appendTo(element.parent());
                },
                submitHandler: function (form) {

                    // Use FormData to handle file uploads
                    let formData = new FormData(form);
                    $.ajax({
                        url: "{{ route('admin.customers.store') }}", // Change to your route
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
                                        window.location.href = "{{ route('admin.customers') }}";
                                    }
                                });
                            }else {
                                Swal.fire({
                                    text: response.message,
                                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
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
                                    customClass: {
                                        confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                    }

                                });
                            } else {
                                Swal.fire({
                                    text: "Something went wrong. Please try later",
                                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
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


            $("body").on("change", "#user_image", function (event) {
                let file = event.target.files[0];
                if (file && /image\/(jpeg|png|jpg)/.test(file.type)) {
                    let reader = new FileReader();
                    reader.onload = function (e) {
                        $("#user_image_preview").attr("src", e.target.result).show();
                    };
                    reader.readAsDataURL(file);
                } else {
                    $("#user_image_preview").attr("src", "{{ asset('admin_assets/assets/img/placeholder.jpg') }}").show();
                }
            });

            $.validator.addMethod("pastDate", function (value, element) {
                let inputDate = new Date(value);
                let today = new Date();
                return this.optional(element) || inputDate < today; // Date must be in the past
            }, "Date of Birth must be in the past.");
        });
        @if(!empty($id))
        document.addEventListener('DOMContentLoaded', function () {
            const existingFile = {
                type: 'image', // Possible values: 'image', 'pdf'
                url: '{{ $user_image }}' // URL of the existing file
            };

            const fileUploadInput = $('.image-preview');
            const previewContainer = $("#file-upload-{{$id}}").closest(".file-upload-wrapper").find(".preview-container");
            WebApp.loadExistingFilePreview(existingFile, previewContainer);

            let initialFormData = getFormState();
            $('#submitButton').prop('disabled', true);

            // Function to get the current form state (including file inputs)
            function getFormState() {
                let formState = {};
                $('#customerForm')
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
            $('#customerForm').on('input change', function () {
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
