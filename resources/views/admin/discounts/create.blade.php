@extends('admin.templates.layout')
@section('content')
    <form id="DiscountForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $id }}">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Discount Details</h5>
                    </div>
                    <div class="card-body">
                        <input type="hidden" id="id-field" />
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" id="title" name="title" class="form-control no_special_chars" placeholder="Enter Title" required value="{{ $title }}" />
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="vehicle-type-field" class="form-label">Vehicle Type</label>
                                    <select class="form-select" data-trigger name="vehicle_type" id="vehicle-type-field" required >
                                        <option value="" disabled @if(empty($vehicle_type_id)) selected @endif>Select Vehicle Type</option>
                                        @foreach($vehicle_types as  $vehicleType)
                                            <option value="{{ $vehicleType->id }}" @if($vehicleType->id==$vehicle_type_id) selected @endif> {{ $vehicleType->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="discount-type-field" class="form-label">Discount Type</label>
                                    <select class="form-select" data-trigger name="discount_type" id="discount-type-field" required >
                                        <option value="" disabled @if(empty($discount_type_id)) selected @endif>Select Discount Type</option>
                                        @foreach($discount_types as  $discountType)
                                            <option value="{{ $discountType->id }}" @if($discountType->id==$discount_type_id) selected @endif> {{ $discountType->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="value-field" class="form-label">Value</label>
                                    <input type="text" id="value-field" class="form-control decimal-only" placeholder="Enter Value" name="value" value="{{ $value }}" required />
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlTextarea5" class="form-label">Description</label>
                            <textarea class="form-control" id="exampleFormControlTextarea5" name="description" rows="3">{{ $description }}</textarea>
                        </div>




                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start-date" class="form-label">Start Date</label>
                                    <input type="text" id="start_date" class="form-control" data-provider="flatpickr"  data-date-format="d M, Y" data-enable-time required placeholder="Select date" name="start_date" value="{{ $start_date }}" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end-date" class="form-label">End Date</label>
                                    <input type="text" id="end_date" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-enable-time required placeholder="Select end date" name="end_date" value="{{ $end_date }}" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="limit-field" class="form-label">Limit</label>
                                    <input type="number" id="limit-field" class="form-control number-only" placeholder="Enter Limit" required name="limit" value="{{ $limit }}"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="per_person" class="form-label">Per Person</label>
                                    <input type="number" id="per_person" class="form-control number-only" placeholder="Enter Per Person" name="per_person" value="{{ $per_person }}" required />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="daily-limit" class="form-label">Daily Limit</label>
                                    <input type="number" id="daily-limit" name="daily_limit" value="{{ $daily_limit }}" class="form-control number-only" placeholder="Enter Daily Limit" required />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="coupon_code" class="form-label">Coupon Code</label>
                                    <input type="text" id="coupon_code" name="coupon_code" value="{{ $coupon_code }}" class="form-control" placeholder="Enter Coupon Code" required />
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

                            <select class="form-select" id="choices-publish-status-input" name="status" data-choices data-choices-search-false required>
                                <option value="" disabled @if(empty($status)) selected @endif>Select Status</option>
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

    </form>
@stop
@section('script')
    <script type='text/javascript' src="{{asset('/')}}admin_assets/assets/libs/flatpickr/flatpickr.min.js"></script>
    <script type='text/javascript' language="javasript">
    $(document).ready(function () {
        const startDatePicker = flatpickr("#start_date", {
            enableTime: false, // Set to true if you need a time picker
            dateFormat: "Y-m-d", // Customize the format (e.g., YYYY-MM-DD)
            minDate: "today",
            onChange: function(selectedDates, dateStr) {
                // Set the minimum date for the End Date picker
                endDatePicker.set('minDate', dateStr);
                document.getElementById("end_date").value = "";
            }
        });

        const endDatePicker = flatpickr("#end_date", {
            enableTime: false, // Set to true if you need a time picker
            dateFormat: "Y-m-d", // Customize the format (e.g., YYYY-MM-DD)
            minDate: "today"
        });

        $("#DiscountForm").validate({
        rules: {
            title: {
                required: true,
                maxlength: 255
            },
            vehicle_type: {
                required: true
            },
            discount_type: {
                required: true
            },
            description: {
                maxlength: 1000 // Optional: Limit description length
            },
            value: {
                required: true,
                doublePrecision: true
            },
            start_date: {
                required: true,
                date: true
            },
            end_date: {
                required: true,
                date: true,
                greaterThan: "#start_date"
            },
            limit: {
                required: true,
                digits: true
            },
            per_person: {
                required: true,
                digits: true
            },
            daily_limit: {
                required: true,
                digits: true
            },
            coupon_code: {
                required: true,
                maxlength: 255
            },
            status: {
                required: true
            }
        },
        messages: {
            title: {
                required: "Please enter the title.",
                maxlength: "The title cannot exceed 255 characters."
            },
            vehicle_type: {
                required: "Please select a vehicle type."
            },
            discount_type: {
                required: "Please select a discount type."
            },
            value: {
                required: "Please enter the value.",
                number: "The value must be a number.",
                doublePrecision: "Please enter a valid number with or without double precision."
            },
            start_date: {
                required: "Please select a start date.",
                date: "Please enter a valid date."
            },
            end_date: {
                required: "Please select an end date.",
                date: "Please enter a valid date.",
                greaterThan: "End date must be after or equal to the start date."
            },
            limit: {
                required: "Please enter the limit.",
                digits: "Limit must be an integer."
            },
            per_person: {
                required: "Please enter the per person limit.",
                digits: "The per person limit must be an integer."
            },
            daily_limit: {
                required: "Please enter the daily limit.",
                digits: "The daily limit must be an integer."
            },
            coupon_code: {
                required: "Please enter a coupon code."
            },
            status: {
                required: "Please select the status."
            }
        },
        errorPlacement: function (error, element) {
            error.appendTo(element.parent());
        },
        submitHandler: function (form) {

            let formData = new FormData(form);
            $.ajax({
                url: "{{ route('admin.discounts.store') }}", // Change to your route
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
                                window.location.href = "{{ route('admin.discounts') }}";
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
                    }  else if(xhr.status == 500){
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
            return false;
        }
        });

        // Custom validator for date comparison
        $.validator.addMethod("greaterThan", function (value, element, param) {
            let startDate = $(param).val();
            return Date.parse(value) >= Date.parse(startDate);
        },"End date must be after or equal to the start date.");
        $.validator.addMethod("doublePrecision", function(value, element) {
            // Regex for a number with optional decimal places (double precision)
            return this.optional(element) || /^-?\d+(\.\d+)?$/.test(value);
        }, "Invalid number. Please use a valid double precision number.");

        $("#discount-type-field").change(function () {
            const otherValue = $(this).val();
            const valueField = $("#value-field");

            if (otherValue === "{{ $free_ride->id }}") {
                // Disable validation and clear the field
                valueField.rules("remove", "required");
                valueField.rules("remove", "doublePrecision");
                valueField.val("").prop("disabled", true);
            } else {
                // Enable validation and reset the field
                valueField.rules("add", {
                  required: true,
                  doublePrecision:true
                });
                valueField.prop("disabled", false);
            }
        });

        @if($free_ride->id == $discount_type_id)
            const valueField = $("#value-field");
            valueField.rules("remove", "required");
            valueField.rules("remove", "doublePrecision");
            valueField.val("").prop("disabled", true);
        @endif

        @if($id)
            let initialFormData = getFormState();
            $('#submitButton').prop('disabled', true);

            // Function to get the current form state (including file inputs)
            function getFormState() {
                let formState = {};
                $('#DiscountForm')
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
            $('#DiscountForm').on('input change', function () {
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
