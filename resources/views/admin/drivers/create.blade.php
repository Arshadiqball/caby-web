@extends('admin.templates.layout')
@section('content')

    <form id="DriverForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="user_code" value="{{ $user_code }}">
        <input type="hidden" name="id" id="id" value="{{ $id }}">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Personal Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="product-title-input">ID</label>
                                    <input type="text" class="form-control" value="{{ $user_code }}" placeholder="ID" readonly>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="company" class="form-label">Company</label>
                                    <select class="form-select" id="company" name="company">
                                        <option value="">Select Company</option>

                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}" @if($company->id==$company_id) selected @endif>{{ $company->company_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="product-title-input">First name</label>
                                    <input type="text" class="form-control no_special_chars" id="first_name" name="first_name" value="{{ $first_name }}" placeholder="Enter first name" required>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="last_name">Last name</label>
                                    <input type="text" class="form-control no_special_chars" name="last_name" id="last_name" value="{{ $last_name }}" placeholder="Enter last name" required>
                                </div>

                            </div>
                        </div>


                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="dial_code" class="form-label w-100">Mobile number</label>
                                    <div class="row">
                                        <div class="col-4">

                                            <select class="form-select" id="dial_code" name="dial_code" data-choices data-choices-search-false>
                                                <option value="971" @if($dial_code=="971") selected @endif>+971</option>
                                                <option value="91" @if($dial_code == "91") selected @endif>+91</option>
                                            </select>
                                        </div>
                                        <div class="col-8">
                                            <input type="number" name="phone" id="phone" class="form-control w-100 number-only" placeholder="Enter Mobile number" required value="{{ $phone }}" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="email">Email address</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ $email }}" placeholder="Enter email address" required>

                                </div>

                            </div>
                        </div>


                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="password">Password</label>
                                    <input type="password" class="form-control" id="password"  placeholder="Password" name="password">

                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                                    <input type="password" class="form-control" id="password_confirmation"  placeholder="Confirm Password" name="password_confirmation">

                                </div>

                            </div>
                        </div>


                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="gender" class="form-label">Gender</label>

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
                                <div class="mb-3 file-upload-wrapper" id="file-upload-wrapper-{{$id}}">
                                    <label for="user_image" class="form-label">Driver Image (JPEG, JPG or PNG is supported) </label>
                                    <input class="form-control image-preview" id="user_image" name="user_image" type="file">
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
                        <h5 class="card-title mb-0">Vehicle Details</h5>
                    </div>
                    <div class="card-body">
                        <h5 class="fs-14 mb-1">Vehicle Photo</h5>
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper" id="file-upload-wrapper-{{$id}}">
                                    <label for="vehicle_front_view" class="form-label">Front View (JPEG, JPG or PNG is supported) </label>
                                    <input class="form-control image-preview" id="vehicle_front_view" name="vehicle_front_view" type="file">
                                    <div class="preview-container">
                                        <!-- <a href="#!" class="delete-icon"><i class="mdi mdi-close"></i></a> -->
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper">
                                    <label for="vehicle_back_view" class="form-label">Back View (JPEG, JPG or PNG is supported) </label>
                                    <input class="form-control image-preview" id="vehicle_back_view" name="vehicle_back_view" type="file">
                                    <div class="preview-container">
                                        <!-- <a href="#!" class="delete-icon"><i class="mdi mdi-close"></i></a> -->
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-xl-4">
                                <div class="mb-3">
                                    <label for="vehicle_type" class="form-label">Vehicle Type </label>

                                    <select class="form-select" id="vehicle_type" name="vehicle_type" data-choices data-choices-search-false>
                                        @foreach($vehicle_types as $vehicleType)
                                            <option value="{{ $vehicleType->id }}" @if($vehicle_type_id==$vehicleType->id) selected @endif>{{ $vehicleType->name }}</option>

                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4">
                                <div class="mb-3">
                                    <label for="make" class="form-label">Make</label>

                                    <select class="form-select" id="vehicle_make" data-choices data-choices-search-false name="vehicle_make">
                                        @foreach($vehicle_makes as $vehicleMake)
                                            <option value="{{ $vehicleMake->id }}" @if($vehicle_make_id==$vehicleMake->id) selected @endif>{{ $vehicleMake->name }}</option>

                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-4">
                                <div class="mb-3">
                                    <label for="choices-publish-status-input" class="form-label">Model</label>

                                    <select class="form-select" id="vehicle_model" name="vehicle_model" data-choices data-choices-search-false>
                                        <option value="">Choose Model</option>
                                        @if(!empty($vehicle_models))
                                            @foreach($vehicle_models as $vehicleModel)
                                                <option value="{{ $vehicleModel->id }}" @if($vehicle_model_id==$vehicleModel->id) selected @endif>{{ $vehicleModel->name }}</option>
                                            @endforeach
                                        @endif

                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Upload Documents</h5>
                    </div>
                    <div class="card-body">
                        <h5 class="fs-14 mb-1">Driving License</h5>
                        <div class="row border border-dashed border-end-0 border-start-0 border-top-0 mb-3">
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper">
                                    <label for="driving_license_front_view" class="form-label">Front View (JPEG, JPG, PNG and PDF is supported) </label>
                                    <input class="form-control image-doc-preview" id="driving_license_front_view" name="driving_license_front_view" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper">
                                    <label for="driving_license_back_view" class="form-label">Back View (JPEG, JPG, PNG and PDF is supported) </label>
                                    <input class="form-control image-doc-preview" id="driving_license_back_view" name="driving_license_back_view" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="driving_license_number">Driving license Number</label>
                                    <input type="text" class="form-control" id="driving_license_number" name="driving_license_number" value="{{ $driving_license_number }}" placeholder="Enter Driving License number" required>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="driving_license_expiry_date">Driving License Expiry Date</label>
                                    <input type="text" class="form-control expiry" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Choose Expiry Date" required name="driving_license_expiry_date" id="driving_license_expiry_date" value="{{ $driving_license_expiry_date }}" min="{{ $today }}">
                                </div>
                            </div>
                        </div>
                        <h5 class="fs-14 mb-1">RTA Permit</h5>
                        <div class="row border border-dashed border-end-0 border-start-0 border-top-0 mb-3">
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper">
                                    <label for="rta_permit_front_view" class="form-label">Front View (JPEG, JPG, PNG and PDF is supported) </label>
                                    <input class="form-control image-doc-preview" id="rta_permit_front_view" name="rta_permit_front_view" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper">
                                    <label for="rta_permit_back_view" class="form-label">Back View (JPEG, JPG, PNG and PDF is supported) </label>
                                    <input class="form-control image-doc-preview" id="rta_permit_back_view" name="rta_permit_back_view" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="rta_permit_number">RTA Permit Number</label>
                                    <input type="text" class="form-control" id="rta_permit_number" name="rta_permit_number" value="{{ $rta_permit_number }}" placeholder="Enter Permit number" required>

                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="rta_permit_expiry_date">RTA Permit Expiry Date</label>
                                    <input type="text" class="form-control expiry" data-provider="flatpickr" data-date-format="d M, Y" placeholder="choose date" required name="rta_permit_expiry_date" id="rta_permit_expiry_date" value="{{ $rta_permit_expiry_date }}" min="{{ $today }}">
                                </div>
                            </div>
                        </div>
                        <h5 class="fs-14 mb-1">Emirates ID</h5>
                        <div class="row border border-dashed border-end-0 border-start-0 border-top-0 mb-3">
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper">
                                    <label for="emirates_id_front_view" class="form-label">Front View (JPEG, JPG, PNG and PDF is supported) </label>
                                    <input class="form-control image-doc-preview" id="emirates_id_front_view" name="emirates_id_front_view" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper">
                                    <label for="emirates_id_back_view" class="form-label">Back View (JPEG, JPG, PNG and PDF is supported) </label>
                                    <input class="form-control image-doc-preview" id="emirates_id_back_view" name="emirates_id_back_view" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="product-title-input">Emirates ID Number</label>
                                    <input type="number" class="form-control" id="emirates_id_number" name="emirates_id_number" value="{{ $emirates_id_number }}" placeholder="Enter Emirates ID number" required>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="emirates_id_expiry_date">Emirates ID Expiry Date</label>
                                    <input type="text" class="form-control expiry" id="emirates_id_expiry_date" name="emirates_id_expiry_date" data-provider="flatpickr" data-date-format="d M, Y" placeholder="choose expiry date" required value="{{ $emirates_id_expiry_date }}" min="{{ $today }}">
                                </div>
                            </div>
                        </div>
                        <h5 class="fs-14 mb-1">Car Ownership Certificate</h5>
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper">
                                    <label for="ownership_certifcate_front_view" class="form-label">Front View (JPEG, JPG, PNG and PDF is supported) </label>
                                    <input class="form-control image-doc-preview" id="ownership_certifcate_front_view" name="ownership_certifcate_front_view" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3 file-upload-wrapper">
                                    <label for="ownership_certifcate_back_view" class="form-label">Back View (JPEG, JPG, PNG and PDF is supported) </label>
                                    <input class="form-control image-doc-preview" id="ownership_certifcate_back_view" name="ownership_certifcate_back_view" type="file">
                                    <div class="preview-container">
                                        <!-- Preview or "View File" button will appear here -->
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="ownership_certifcate_number">Ownership Certificate Number</label>
                                    <input type="number" class="form-control" id="ownership_certifcate_number" name="ownership_certifcate_number" value="{{ $ownership_certifcate_number }}" placeholder="Enter Ownership Certificate number" required>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="ownership_certifcate_expiry_date">Ownership Certificate Expiry Date</label>
                                    <input id="ownership_certifcate_expiry_date" name="ownership_certifcate_expiry_date" value="{{ $ownership_certifcate_expiry_date }}" type="text" class="form-control flatpickr-input expiry" data-provider="flatpickr" data-date-format="d M, Y" placeholder="choose date" required min="{{ $today }}">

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
                        <h5 class="card-title mb-0">Publish</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="choices-publish-status-input" class="form-label">Status</label>
                            <select class="form-select" id="choices-publish-status-input" name="status">
                                <option value="1" @if($status==1) selected @endif>Active</option>
                                <option value="0" @if($status==0) selected @endif>Inactive</option>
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
        @include('admin.templates.modals.preview')
    </form>
@stop


@section('script')
    <script type='text/javascript' src="{{asset('/')}}admin_assets/assets/libs/flatpickr/flatpickr.min.js"></script>
    <script type="text/javascript">

        jQuery(document).ready(function(){
            flatpickr("#dob", {
                enableTime: false, // Set to true if you need a time picker
                dateFormat: "Y-m-d", // Customize the format (e.g., YYYY-MM-DD)
                maxDate: "today",
            });

            flatpickr(".expiry", {
                enableTime: false, // Set to true if you need a time picker
                dateFormat: "Y-m-d", // Customize the format (e.g., YYYY-MM-DD)
                minDate: "today",
            });

            let driverId = "{{ $id }}";
            $("#DriverForm").validate({
                rules: {
                    user_image: {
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
                    vehicle_front_view: {
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png"
                    },
                    vehicle_back_view: {
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png"
                    },
                    vehicle_type:{
                        required: true,
                    },
                    vehicle_make:{
                        required: true,
                    },
                    vehicle_model:{
                        required: true,
                    },
                    driving_license_front_view: {
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png|pdf"
                    },
                    driving_license_back_view: {
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png|pdf"
                    },
                    driving_license_number:{
                        required : true
                    },
                    driving_license_expiry_date: {
                        required: true,
                        date: true,
                        futureOrToday: true,
                    },

                    rta_permit_front_view: {
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png|pdf"
                    },
                    rta_permit_back_view: {
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png|pdf"
                    },
                    rta_permit_number:{
                        required : true
                    },
                    rta_permit_expiry_date: {
                        required: true,
                        date: true,
                        futureOrToday: true,
                    },

                    emirates_id_front_view: {
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png|pdf"
                    },
                    emirates_id_back_view: {
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png|pdf"
                    },
                    emirates_id_number:{
                        required : true
                    },
                    emirates_id_expiry_date: {
                        required: true,
                        date: true,
                        futureOrToday: true,
                    },

                    ownership_certifcate_front_view: {
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png|pdf"
                    },
                    ownership_certifcate_back_view: {
                        required: (($("#id").val()!= "")?false:true),
                        extension: "jpg|jpeg|png|pdf"
                    },
                    ownership_certifcate_number:{
                        required : true
                    },
                    ownership_certifcate_expiry_date: {
                        required: true,
                        date: true,
                        futureOrToday: true,
                    },

                    status: {
                        required: true
                    },
                },
                messages: {
                    user_image: {
                        extension: "Only JPG, JPEG, and PNG files are allowed for the Driver Image.",
                        required: "Driver Image is required."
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

                    vehicle_front_view: {
                        required: "Vehicle front view image is required",
                        extension: "Only JPG, JPEG, and PNG files are allowed for the Vehicle front view."
                    },
                    vehicle_back_view: {
                        required: "Vehicle back view image is required",
                        extension: "Only JPG, JPEG, and PNG files are allowed for the Vehicle back view."
                    },
                    vehicle_type:{
                        required: "Vehicle type is required.",
                    },
                    vehicle_make:{
                        required: "Vehicle make is required.",
                    },
                    vehicle_model:{
                        required: "Vehicle model is required",
                    },

                    driving_license_front_view: {
                        required: "Driving License front view is required",
                        extension: "Only PDF, JPG, JPEG, and PNG files are allowed for the Driving License front view."
                    },
                    driving_license_back_view: {
                        required: "Driving License back view is required",
                        extension: "Only PDF, JPG, JPEG, and PNG files are allowed for the Driving License back view."
                    },
                    driving_license_number:{
                        required : "Driving License Number is required.",
                    },
                    driving_license_expiry_date: {
                        required: "Driving License Expiry Date is required.",
                        date: "Please enter a valid date.",
                        futureOrToday: "The expiry date must be today or a future date.",
                        min:"The driving license expiry date must be today or future date."
                    },

                    rta_permit_front_view: {
                        required: "RTA Permit front view is required",
                        extension: "Only PDF, JPG, JPEG, and PNG files are allowed for the RTA Permit front view."
                    },
                    rta_permit_back_view: {
                        required: "RTA Permit back view is required",
                        extension: "Only PDF, JPG, JPEG, and PNG files are allowed for the RTA Permit back view."
                    },
                    rta_permit_number:{
                        required : "RTA Permit NUmber is required",
                    },
                    rta_permit_expiry_date: {
                        required: "RTA Permit Expiry Date is required.",
                        date: "Please enter a valid date.",
                        futureOrToday: "The expiry date must be today or a future date.",
                        min:"The RTA permit expiry date must be today or future date."
                    },

                    emirates_id_front_view: {
                        required: "Emirates ID front view is required",
                        extension: "Only PDF, JPG, JPEG, and PNG files are allowed for the Emirates ID front view."
                    },
                    emirates_id_back_view: {
                        required: "Emirates ID back view is required",
                        extension: "Only PDF, JPG, JPEG, and PNG files are allowed for the Emirates ID back view."
                    },
                    emirates_id_number:{
                        required : "Emirates ID Number is required",
                    },
                    emirates_id_expiry_date: {
                        required: "Emirates ID Expiry Date is required",
                        date: "Please enter a valid date.",
                        futureOrToday: "The Emirates ID expiry date must be today or a future date.",
                        min:"The Emirates ID expiry date must be today or future date."
                    },

                    ownership_certifcate_front_view: {
                        required: "Ownership Certificate front view is required",
                        extension: "Only PDF, JPG, JPEG, and PNG files are allowed for the Ownership certificate front view."
                    },
                    ownership_certifcate_back_view: {
                        required: "Ownership Certificate back view is required",
                        extension: "Only PDF, JPG, JPEG, and PNG files are allowed for the Ownership certificate back view."
                    },
                    ownership_certifcate_number:{
                        required : "Ownership Certificate number is required",
                    },
                    ownership_certifcate_expiry_date: {
                        required: "Ownership Certificate expiry date is required",
                        date: "Please enter a valid date.",
                        futureOrToday: "The Ownership expiry date must be today or a future date.",
                        min:"The Ownership expiry date must be today or future date."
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
                        url: "{{ route('admin.drivers.store') }}", // Change to your route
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
                                    // title: "New Driver Created Successfully",
                                    text: response.message,
                                    confirmButtonText: "OK", // Optional: Change the text of the button
                                    customClass: {
                                        confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                    }
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        // Redirect to the next page
                                        window.location.href = "{{ route('admin.drivers') }}";
                                    }
                                });

                            } else {
                                Swal.fire({
                                    // title: "Drivers",
                                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                    text: response.message,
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

            $("body").on("change", "#vehicle_make", function () {
                let id = $(this).val();
                if(id!="") {
                    $.ajax({
                        url: "{{ route('admin.drivers.vehicle_models') }}", // Change to your route
                        type: "POST",
                        dataType:"json",
                        data:{
                            "make_id":id
                        },
                        beforeSend: function (xhr) {
                            xhr.setRequestHeader('X-CSRF-Token', $('meta[name="csrf-token"]').attr('content'));
                        },
                        success: function (response) {
                            if(response.status == "success") {
                                $("#vehicle_model").html(response.data);
                            }
                        }
                    });
                }
            });




            $.validator.addMethod("pastDate", function (value, element) {
                let inputDate = new Date(value);
                let today = new Date();
                return this.optional(element) || inputDate < today; // Date must be in the past
            }, "Date of Birth must be in the past.");

            $.validator.addMethod("futureOrToday", function (value, element) {
                let inputDate = new Date(value);
                let today = new Date();
                today.setHours(0, 0, 0, 0); // Reset time for comparison
                return this.optional(element) || inputDate >= today; // Date must be today or in the future
            }, "The expiry date must be today or a future date.");

        });


        @if(!empty($id))
            document.addEventListener('DOMContentLoaded', function () {
                let imageUrl            = "{{ $user_image }}";
                const existingFile = {
                    type : WebApp.getFileExtensionFromUrl(imageUrl),
                    url  : imageUrl
                };
                const previewContainer = $("#user_image").closest(".file-upload-wrapper").find(".preview-container");
                WebApp.loadExistingFilePreview(existingFile, previewContainer);


                let vehicleFrontViewUrl  = "{{ $vehicle_front_view }}";
                const existingFrontImage = {
                    type : WebApp.getFileExtensionFromUrl(vehicleFrontViewUrl),
                    url  : vehicleFrontViewUrl
                };
                const previewContainerFrontImage = $("#vehicle_front_view").closest(".file-upload-wrapper").find(".preview-container");
                WebApp.loadExistingFilePreview(existingFrontImage, previewContainerFrontImage);


                let vehicleBackViewUrl  = "{{ $vehicle_back_view }}";
                const existingBackImage = {
                    type : WebApp.getFileExtensionFromUrl(vehicleBackViewUrl),
                    url  : vehicleBackViewUrl
                };
                const previewContainerBackImage = $("#vehicle_back_view").closest(".file-upload-wrapper").find(".preview-container");
                WebApp.loadExistingFilePreview(existingBackImage, previewContainerBackImage);

                /** Driving License ***/
                let LicenseFrontViewUrl  = "{{ $driving_license_front_view }}";
                const LicenseFrontView = {
                    type : WebApp.getFileExtensionFromUrl(LicenseFrontViewUrl),
                    url  : LicenseFrontViewUrl
                };
                const licenseFrontViewPreview = $("#driving_license_front_view").closest(".file-upload-wrapper").find(".preview-container");
                WebApp.loadExistingFilePreview(LicenseFrontView, licenseFrontViewPreview);

                let licenseBackViewUrl  = "{{ $driving_license_back_view }}";
                const LicenseBackView = {
                    type : WebApp.getFileExtensionFromUrl(licenseBackViewUrl),
                    url  : licenseBackViewUrl
                };

                const licenseBackViewPreview = $("#driving_license_back_view").closest(".file-upload-wrapper").find(".preview-container");
                WebApp.loadExistingFilePreview(LicenseBackView, licenseBackViewPreview);
                /** Driving License End here ***/

                /** RTA Permit starts here ***/
                let RTAFrontViewUrl  = "{{ $rta_permit_front_view }}";
                const RTAFrontView = {
                    type : WebApp.getFileExtensionFromUrl(RTAFrontViewUrl),
                    url  : RTAFrontViewUrl
                };
                const RTAFrontViewPreview = $("#rta_permit_front_view").closest(".file-upload-wrapper").find(".preview-container");
                WebApp.loadExistingFilePreview(RTAFrontView, RTAFrontViewPreview);

                let RTABackViewUrl  = "{{ $rta_permit_back_view }}";
                const RTABackView = {
                    type : WebApp.getFileExtensionFromUrl(RTABackViewUrl),
                    url  : RTABackViewUrl
                };

                const RTABackViewPreview = $("#rta_permit_back_view").closest(".file-upload-wrapper").find(".preview-container");
                WebApp.loadExistingFilePreview(RTABackView, RTABackViewPreview);
                /** RTA Permit End here ***/

                /** Emirates ID starts here ***/
                let EmiratesFrontViewUrl  = "{{ $emirates_id_front_view }}";
                const EmiratesFrontView = {
                    type : WebApp.getFileExtensionFromUrl(EmiratesFrontViewUrl),
                    url  : EmiratesFrontViewUrl
                };
                const EmiratesFrontViewPreview = $("#emirates_id_front_view").closest(".file-upload-wrapper").find(".preview-container");
                WebApp.loadExistingFilePreview(EmiratesFrontView, EmiratesFrontViewPreview);

                let EmiratesBackViewUrl  = "{{ $emirates_id_back_view }}";
                const EmiratesBackView = {
                    type : WebApp.getFileExtensionFromUrl(EmiratesBackViewUrl),
                    url  : EmiratesBackViewUrl
                };

                const EmiratesBackViewPreview = $("#emirates_id_back_view").closest(".file-upload-wrapper").find(".preview-container");
                WebApp.loadExistingFilePreview(EmiratesBackView, EmiratesBackViewPreview);
                /** Emirates ID End here ***/

                /** Car Ownership ID starts here ***/
                let CarOwnershipFrontViewUrl  = "{{ $ownership_certifcate_front_view }}";
                const CarOwnershipFrontView = {
                    type : WebApp.getFileExtensionFromUrl(CarOwnershipFrontViewUrl),
                    url  : CarOwnershipFrontViewUrl
                };

                console.log(CarOwnershipFrontView);
                const CarOwnershipFrontViewPreview = $("#ownership_certifcate_front_view").closest(".file-upload-wrapper").find(".preview-container");
                WebApp.loadExistingFilePreview(CarOwnershipFrontView, CarOwnershipFrontViewPreview);

                let CarOwnershipBackViewUrl  = "{{ $ownership_certifcate_back_view }}";
                const CarOwnershipBackView = {
                    type : WebApp.getFileExtensionFromUrl(CarOwnershipBackViewUrl),
                    url  : CarOwnershipBackViewUrl
                };

                const CarOwnershipBackViewPreview = $("#ownership_certifcate_back_view").closest(".file-upload-wrapper").find(".preview-container");
                WebApp.loadExistingFilePreview(CarOwnershipBackView, CarOwnershipBackViewPreview);
                /** Car Ownership End here ***/
                let initialFormData = getFormState();
                $('#submitButton').prop('disabled', true);

                // Function to get the current form state (including file inputs)
                function getFormState() {
                    let formState = {};
                    $('#DriverForm')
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
                $('#DriverForm').on('input change', function () {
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
