@extends('admin.templates.layout')
@section('content')
    <form id="RateForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $id }}">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Base Fare Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="choices-publish-status-input" class="form-label">Vehicle Type</label>
                                    <select class="form-select" id="vehicle_type_id" name="vehicle_type_id" data-choices data-choices-search-false>
                                        <option value="" selected>Choose Vehicle Type</option>
                                        @foreach($vehicle_types as $type)
                                            <option value="{{ $type->id }}" @if($type->id == $vehicle_type_id) selected @endif >{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="period_name">Period Name</label>
                                    <input type="text" class="form-control no_special_chars" id="period_name" value="{{ $period_name }}" placeholder="Period Name" name="period_name" required>
                                </div>

                            </div>
                        </div>


                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="start_time">Start Time</label>
                                    <input type="text" class="form-control" id="start_time" value="{{ $start_time }}" name="start_time" placeholder="Enter Start Time" required>
                                </div>

                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="end_time">End Time </label>
                                    <input type="text" class="form-control" id="end_time" value="{{ $end_time }}" name="end_time" placeholder="Enter End Time" required>
                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="base_fare">Base Fare</label>
                                    <input type="text" class="form-control decimal-only" id="base_fare"  name="base_fare" value="{{ $base_fare }}" placeholder="Enter Base Fare" required>
                                </div>

                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="waiting_charge">Waiting Charge Per Minute</label>
                                    <input type="text" class="form-control decimal-only" name="waiting_charge_per_min" id="waiting_charge" value="{{ $waiting_charge_per_min }}" placeholder="Enter Waiting Charge Per Minute" required >
                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="commission">Caby Commission (%)</label>
                                    <input type="text" class="form-control decimal-only" id="commission" name="commission" value="{{ $commission }}" placeholder="Enter Commission" required >
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="rta_commission">RTA Charge</label>
                                    <input type="text" class="form-control decimal-only" id="rta_commission" name="rta_commission" value="{{ $rta_commission }}" placeholder="Enter RTA Commission" required >
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-6" style="display:none;">
                                <div class="mb-3">
                                    <label class="form-label" for="hourly_payment">Hourly Payment</label>
                                    <input type="text" class="form-control decimal-only" id="hourly_payment" name="hourly_payment" value="{{ $hourly_payment }}" placeholder="Enter Hourly Payment"  >
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="rate_per_km">Rate Per Kilometer</label>
                                    <input type="text" class="form-control decimal-only" id="rate_per_km" name="rate_per_km" value="{{ $rate_per_km }}" placeholder="Enter Rate Per Kilometer" required >
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="choices-publish-status-input" class="form-label">Status</label>
                                    <select class="form-select" id="choices-publish-status-input" name="status" data-choices data-choices-search-false>
                                        <option value="" >Choose Status</option>
                                        <option value="1" @if($status ==1) selected @endif>Active</option>
                                        <option value="0" @if($status ==0) selected @endif>Inactive</option>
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

            </div>
        </div>
    </form>
@stop

@section('script')
    <script type='text/javascript' src="{{asset('/')}}admin_assets/assets/libs/flatpickr/flatpickr.min.js"></script>
    <script type="text/javascript">
        jQuery(document).ready(function(){

            const startTimePicker = flatpickr("#start_time", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
                onChange: function(selectedDates, dateStr, instance) {
                    // Clear the End Time value when Start Time is changed
                    endTimePicker.clear();
                    endTimePicker.set("minTime", dateStr);
                }
            });

            // Initialize the End Time Picker
            const endTimePicker = flatpickr("#end_time", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true
            });


            $("#RateForm").validate({
                rules: {
                    vehicle_type_id: {
                        required: true,
                    },
                    period_name:{
                        required : true,
                    },
                    start_time:{
                        required : true,
                        timeFormat: true
                    },
                    end_time: {
                        required: true,
                        timeFormat: true
                    },
                    base_fare: {
                        required: true,
                        doublePrecision: true
                    },
                    waiting_charge_per_min: {
                        required: true,
                        doublePrecision: true
                    },
                    commission: {
                        required: true,
                        doublePrecision: true
                    },
                    rta_commission: {
                        required: true,
                        doublePrecision: true
                    },
                    hourly_payment: {
                        required: true,
                        doublePrecision: true
                    },
                    rate_per_km: {
                        required: true,
                        doublePrecision: true
                    },
                    status:{
                        required:true
                    }

                },
                messages: {
                    vehicle_type_id: {
                        required: "Vehicle Type is required."
                    },
                    period_name:{
                        required: "Period Name is required.",
                    },
                    start_time:{
                        required:"Start Time is required.",
                        timeFormat: "Please enter a valid time."
                    },
                    end_time:{
                        required:"End Time is required.",
                        timeFormat: "Please enter a valid time."
                    },
                    base_fare: {
                        required: "Base Fare is required.",
                        doublePrecision: "Please enter a valid number with double precision."
                    },

                    waiting_charge_per_min: {
                        required: "Waiting Charge Per Minute is required.",
                        doublePrecision: "Please enter a valid number with double precision."
                    },
                    commission: {
                        required: "Commission is required.",
                        doublePrecision: "Please enter a valid number with double precision."
                    },
                    rta_commission: {
                        required: "RTA Commission is required.",
                        doublePrecision: "Please enter a valid number with double precision."
                    },
                    hourly_payment: {
                        required: "Hourly Payment is required.",
                        doublePrecision: "Please enter a valid number with double precision."
                    },
                    rate_per_km: {
                        required: "Rate Per Kilometer is required.",
                        doublePrecision: "Please enter a valid number with double precision."
                    },
                    status:{
                        required: "Status is required."
                    }

                },
                errorPlacement: function (error, element) {
                    error.appendTo(element.parent());
                },
                submitHandler: function (form) {

                    // Use FormData to handle file uploads
                    let formData = new FormData(form);
                    $.ajax({
                        url: "{{ route('admin.rates.store') }}", // Change to your route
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
                                        window.location.href = "{{ route('admin.rates') }}";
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

            $.validator.addMethod("timeFormat", function(value, element) {
                // Regex for HH:mm (24-hour format)
                return this.optional(element) || /^([01][0-9]|2[0-3]):([0-5][0-9])$/.test(value);
            }, "Invalid time format. Please use HH:mm.");

            // Custom double precision validation rule
            $.validator.addMethod("doublePrecision", function(value, element) {
                // Regex for a number with optional decimal places (double precision)
                return this.optional(element) || /^-?\d+(\.\d+)?$/.test(value);
            }, "Invalid number. Please use a valid double precision number.");

            @if($id)
                let initialFormData = getFormState();
                $('#submitButton').prop('disabled', true);

                // Function to get the current form state (including file inputs)
                function getFormState() {
                    let formState = {};
                    $('#RateForm')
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
                $('#RateForm').on('input change', function () {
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
