@extends('admin.templates.layout')
@section('content')
    <form id="companyForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="id" value="{{ $id }}" id="id">
        <input type="hidden" name="company_id" value="{{ $companyCode }}">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Company Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="product-title-input">ID</label>
                                    <input type="text" class="form-control" id="product-title-input" value="{{ $companyCode }}" placeholder="ID" readonly>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="dial_code" class="form-label w-100">Mobile number</label>
                                    <div class="row">
                                        <div class="col-4">
                                            <select class="form-select" id="dial_code" data-choices data-choices-search-false name="dial_code">
                                                <option value="971" @if($dial_code=="971") selected @endif>+971</option>
                                                <option value="91" @if($dial_code=="91") selected @endif>+91</option>
                                            </select>
                                        </div>
                                        <div class="col-8">
                                            <input type="number" id="phone" name="phone" class="form-control w-100 number-only" placeholder="Enter Mobile number" maxlength="10" required value="{{ $phone  }}"/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="company_name">Company Name</label>
                                    <input type="text" class="form-control no_special_chars" id="company_name" value="{{ $company_name }}" placeholder="Enter Company Name" required name="company_name">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="contact_person">Contact Person</label>
                                    <input type="text" class="form-control" id="contact_person" value="{{ $contact_person }}" placeholder="Enter Contact Person" required name="contact_person">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="email">Email address</label>
                                    <input type="email" class="form-control" id="email" value="{{ $email }}" placeholder="Enter email" required name="email">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper" id="file-upload-wrapper-{{$id}}">
                                    <label for="file-upload" class="form-label">Company Logo (JPEG, JPG or PNG is supported) </label>
                                    <input class="form-control image-preview" id="file-upload-{{$id}}" name="company_logo" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end card -->

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Upload Documents</h5>
                    </div>
                    <div class="card-body">
                        <h5 class="fs-14 mb-1">Company Document</h5>
                        <div class="row border border-dashed border-end-0 border-start-0 border-top-0 mb-3">
                            <div class="col-xl-6">
                                <p class="text-muted">Upload Front View</p>
                                <div class="mb-3 file-upload-wrapper">
                                    <label for="document_front_view" class="form-label">JPEG, JPG, PNG and PDF is supported </label>
                                    <input class="form-control image-doc-preview" id="document_front_view" name="document_front_view" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <p class="text-muted">Upload Back View</p>
                                <div class="mb-3 file-upload-wrapper">
                                    <label for="document_back_view" class="form-label">JPEG, JPG, PNG and PDF is supported </label>
                                    <input class="form-control image-doc-preview" id="document_back_view" name="document_back_view" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="document_number">Document no</label>
                                    <input type="number" class="form-control" id="document_number" value="{{ $document_number }}" placeholder="Enter document number" required name="document_number">

                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="expiry_date">Expiry date</label>
                                    <input type="text" class="form-control expiry" data-provider="flatpickr" data-date-format="d M, Y" placeholder="choose date" required id="expiry_date" name="expiry_date" value="{{ $expiry_date }}" min="{{ $today }}">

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
                        <h5 class="card-title mb-0">Bank Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label" for="account_number">Account Number</label>
                            <input type="number" class="form-control" id="account_number" name="account_number" value="{{ $account_number }}" placeholder="Enter account number" required>

                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="bank_name">Bank Name</label>
                            <input type="text" class="form-control" id="bank_name" name="bank_name" value="{{ $bank_name }}" placeholder="Enter Bank Name" required>
                            <div class="invalid-feedback">Please Enter a product title.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="swift_code">SWIFT Code</label>
                            <input type="text" class="form-control" id="swift_code" name="swift_code" value="{{ $swift_code }}" placeholder="Enter swift" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="iban_code">IBAN</label>
                            <input type="text" class="form-control no_special_chars" id="iban_code" name="iban_code" value="{{ $iban_code }}" placeholder="Enter IBAN" required>

                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Publish</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="choices-publish-status-input" class="form-label">Status</label>

                            <select class="form-select" id="choices-publish-status-input" name="status" data-choices="" data-choices-search-false="">
                                <option value="1" @if($status ==1) selected @endif>Active</option>
                                <option value="0" @if($status ==0) selected @endif>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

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
            flatpickr(".expiry", {
                enableTime: false, // Set to true if you need a time picker
                dateFormat: "Y-m-d", // Customize the format (e.g., YYYY-MM-DD)
                minDate: "today",
            });
            $("#companyForm").validate({
                rules: {
                    company_logo: {
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png"
                    },
                    dial_code:{
                        required : true,
                        digits: true
                    },
                    phone:{
                        required : true,
                        digits:true,
                        maxlength: 10
                    },
                    company_name: {
                        required: true,
                        maxlength: 255
                    },
                    contact_person: {
                        required: true,
                        maxlength: 255
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    document_front_view:{
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png|pdf"
                    },
                    document_back_view:{
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png|pdf"
                    },
                    document_number:{
                        required : true
                    },
                    expiry_date: {
                        required: true,
                        date: true,
                        min:"{{ $today }}"
                    },
                    account_number:{
                        required:true,
                        digits:true
                    },
                    bank_name:{
                        required: true
                    },
                    swift_code:{
                        required: true
                    },
                    iban_code:{
                        required: true
                    },

                    status: {
                        required: true
                    },
                },
                messages: {
                    company_logo: {
                        extension: "Only JPG, JPEG, and PNG files are allowed for the Company Logo/Image.",
                        required: "Company Logo/Image is required."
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
                    company_name: {
                        required: "Company Name is required.",
                        maxlength: "Name cannot exceed 255 characters."
                    },
                    contact_person: {
                        required: "Company Name is required.",
                        maxlength: "Name cannot exceed 255 characters."
                    },

                    email: {
                        required: "Email address is required",
                        email: "Please enter a valid email address."  // Error message for invalid email format
                    },
                    document_front_view: {
                        extension: "Only JPG, JPEG, and PNG files are allowed for the Document front view.",
                        required: "Document front view is required."
                    },
                    document_back_view: {
                        extension: "Only JPG, JPEG, and PNG files are allowed for the Document back view.",
                        required: "Document back view is required."
                    },
                    document_number: {
                        required: "Document Number is required."
                    },
                    expiry_date: {
                        required: "Expiry date is required.",
                        date: "Please enter a valid date.",
                        min:"Please select a date today or in the future."
                    },
                    account_number: {
                        required:  "Account Number is required."
                    },
                    bank_name: {
                        required:  "Bank Name is required."
                    },
                    swift_code:{
                        required: "Swift Code is required."
                    },
                    iban_code:{
                        required: "IBAN is required"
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
                        url: "{{ route('admin.companies.store') }}", // Change to your route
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
                                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">',
                                    // title: "Limousine Companies",
                                    text: response.message,
                                    confirmButtonText: "OK", // Optional: Change the text of the button
                                    customClass: {
                                        confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                    }
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        // Redirect to the next page
                                        window.location.href = "{{ route('admin.companies') }}";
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


        });
        @if(!empty($id))
        document.addEventListener('DOMContentLoaded', function () {
            const existingFile = {
                type: 'image', // Possible values: 'image', 'pdf'
                url: '{{ $company_logo }}' // URL of the existing file
            };

            const previewContainer = $("#file-upload-{{$id}}").closest(".file-upload-wrapper").find(".preview-container");
            WebApp.loadExistingFilePreview(existingFile, previewContainer);



            let fileTypeFrontView       = "";
            let frontViewUrl            = "{{ $document_front_view }}";
            let fileNameFrontView = frontViewUrl.split('/').pop();
            if (fileNameFrontView.includes('.')) {
                fileTypeFrontView =  fileNameFrontView.split('.').pop();
            }
            const existingFileFrontView = {
                type: fileTypeFrontView,
                url: frontViewUrl
            };
            const previewContainerFrontView = $("#document_front_view").closest(".file-upload-wrapper").find(".preview-container");
            WebApp.loadExistingFilePreview(existingFileFrontView, previewContainerFrontView);
            console.log(existingFileFrontView);

            let fileTypeBack                = "";
            let backViewUrl            = "{{ $document_back_view }}";
            let fileNameBack = backViewUrl.split('/').pop();
            if (fileNameBack.includes('.')) {
                fileTypeBack =  fileNameBack.split('.').pop();
            }
            const existingFileBackView = {
                type: fileTypeBack,
                url: backViewUrl
            };

            console.log(existingFileBackView);
            const previewContainerBackView = $("#document_back_view").closest(".file-upload-wrapper").find(".preview-container");
            WebApp.loadExistingFilePreview(existingFileBackView, previewContainerBackView);


            let initialFormData = getFormState();
            $('#submitButton').prop('disabled', true);

            // Function to get the current form state (including file inputs)
            function getFormState() {
                let formState = {};
                $('#companyForm')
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
            $('#companyForm').on('input change', function () {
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
