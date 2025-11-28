@extends('admin.templates.layout')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card" id="orderList">
                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            {{--<h5 class="card-title mb-0">Fare Map</h5>--}}
                            <div class="mb-3">
                                <label for="latitude-field" class="form-label">Search for a location</label>
                                <input type="text" id="searchBox" name="searchBox" class="form-control" placeholder="Search for a location">
                            </div>
                        </div>
                        {{--<div class="col-sm-auto">
                            <div class="d-flex gap-1 flex-wrap">
                                <button type="button" class="btn btn-success add-btn" data-bs-toggle="modal" id="create-btn" data-bs-target="#showModal"><i class="ri-add-line align-bottom me-1"></i>Add New Fare</button>
                                <!-- <button type="button" class="btn btn-info"><i class="ri-file-download-line align-bottom me-1"></i> Export</button> -->
                                <button class="btn btn-soft-danger" id="remove-actions" onClick="deleteMultiple()"><i class="ri-delete-bin-2-line"></i></button>
                            </div>
                        </div>--}}
                    </div>
                </div>
                <div class="card-body pt-0 mt-4">
                    <div>
                        <div id="gmaps-markers" class="gmaps full-screen-view"></div>
                    </div>
                    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-light p-3">
                                    <h5 class="modal-title" id="exampleModalLabel">&nbsp;</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="close-modal"></button>
                                </div>
                                <form class="tablelist-form needs-validation" id="SuggestionForm" autocomplete="off" novalidate>
                                    <div class="modal-body">
                                        <input type="hidden" id="id" name="id" value="{{ $id }}" />

                                        <div class="mb-3">
                                            <label for="type-field" class="form-label" >Suggestion Type</label>
                                            <select class="form-control" data-trigger name="type" id="type-field" required />
                                            <option value="">Select Type</option>
                                            <option value="{{ MALS_CODE }}" @if($type== MALS_CODE) selected @endif>Malls</option>
                                            <option value="{{ ATTRACTION_CODE }}" @if($type== ATTRACTION_CODE) selected @endif>Attractions</option>
                                            <option value="{{ BUSINESS_CODE }}" @if($type== BUSINESS_CODE) selected @endif>Business Centers</option>
                                            <option value="{{ MEDICAL_CODE }}" @if($type== MEDICAL_CODE) selected @endif>Hospitals</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="title-field" class="form-label">Title</label>
                                            <input type="text" id="title-field" name="title" class="form-control no_special_chars" required value="{{ $title }}" placeholder="Enter the Suggestion Title"/>
                                        </div>

                                        <div class="mb-3">
                                            <label for="latitude-field" class="form-label">Latitude</label>
                                            <input type="text" id="latitude-field" name="latitude" class="form-control" readonly required value="{{ $latitude }}"/>
                                        </div>

                                        <div class="mb-3">
                                            <label for="longitude-field" class="form-label">Longitude</label>
                                            <input type="text" id="longitude-field" name="longitude" class="form-control" readonly required value="{{ $longitude }}"/>
                                        </div>

                                        <div class="mb-3">
                                            <label for="status-field" class="form-label" >Status</label>
                                            <select class="form-control" data-trigger name="status" id="status-field" required />
                                            <option value="1" @if($status== 1) selected @endif> Active</option>
                                            <option value="0" @if($status== 0) selected @endif>Inactive</option>
                                            </select>
                                        </div>


                                    </div>
                                    <div class="modal-footer">
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="button" class="btn btn-dark m-3" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary" id="add-btn"> {{ ((!empty($id)) ? 'Update' : 'Save') }}</button>
                                            <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
        <!--end col-->
    </div>
@stop
@section('script')
    <script>
        jQuery(document).ready(function(){
            function initMap() {
alert("init");
            }
                var initialPosition = { lat: 25.276987, lng: 55.296249 };
            @if(!empty($id))
                var initialPosition = { lat: {{ $latitude }}, lng: {{ $longitude }} };
            @endif

            map = new google.maps.Map(document.getElementById("gmaps-markers"), {
                zoom: 15,
                center: initialPosition,
            });
            let markerSet = {

                map: map,
                draggable: true,
            };
            @if(!empty($id))
               markerSet.position= initialPosition;
            @endif
            marker = new google.maps.Marker(markerSet);

            const searchBox = new google.maps.places.SearchBox(document.getElementById('searchBox'));

            // Bias the search box results towards current map viewport
            map.addListener('bounds_changed', () => {
                searchBox.setBounds(map.getBounds());
            });

            searchBox.addListener('places_changed', () => {
                const places = searchBox.getPlaces();

                if (places.length === 0) {
                    return;
                }

                // Get the first place's location
                const place = places[0];
                if (!place.geometry || !place.geometry.location) {
                    console.error("Returned place contains no geometry");
                    return;
                }

                // Move marker to the searched location
                marker.setPosition(place.geometry.location);
                map.setCenter(place.geometry.location);
                map.setZoom(15); // Optional: Zoom in for a closer view
                const position = marker.getPosition();

                updateLatLng(position);
            });

            // Update lat/lng fields when marker is dragged
            marker.addListener("dragend", function () {
                updateLatLng(marker.getPosition());
            });
            marker.addListener('click', () => {
                const position = marker.getPosition();
                const latitude = position.lat();
                const longitude = position.lng();
                updateLatLng(position);
            });


            // Update lat/lng fields when map is clicked
            map.addListener("click", function (event) {
                const clickedPosition = event.latLng;
                marker.setPosition(clickedPosition);
                updateLatLng(clickedPosition);

                // Show the modal

            });
            function updateLatLng(position) {
                $("#latitude-field").val(position.lat());
                $("#longitude-field").val(position.lng());
                $("#showModal").modal("show");
            }

            $("#SuggestionForm").validate({
                rules: {
                    type: {
                        required: true,
                    },
                    title:{
                        required : true,
                    },
                    latitude:{
                        required : true,
                        doublePrecision: true
                    },
                    longitude: {
                        required: true,
                        doublePrecision: true
                    }

                },
                messages: {
                    type: {
                        required: "Suggestion Type is required."
                    },
                    title:{
                        required: "Title is required.",
                    },
                    latitude:{
                        required:"Latitude is required.",
                        doublePrecision: "Latitude is in incorrect format."
                    },
                    longitude:{
                        required:"Longitude is required.",
                        doublePrecision: "LOngitude is in incorrect format."
                    },
                },
                errorPlacement: function (error, element) {
                    error.appendTo(element.parent());
                },
                submitHandler: function (form) {

                    // Use FormData to handle file uploads
                    let formData = new FormData(form);
                    $.ajax({
                        url: "{{ route('admin.location_suggestions.store') }}", // Change to your route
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
                                        window.location.href = "{{ route('admin.location_suggestions') }}";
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

            $.validator.addMethod("doublePrecision", function(value, element) {
                // Regex for a number with optional decimal places (double precision)
                return this.optional(element) || /^-?\d+(\.\d+)?$/.test(value);
            }, "Invalid number. Please use a valid double precision number.");


            @if($id)
            let initialFormData = getFormState();
            $('#add-btn').prop('disabled', true);

            // Function to get the current form state (including file inputs)
            function getFormState() {
                let formState = {};
                $('#SuggestionForm')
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
            $('#SuggestionForm').on('input change', function () {
                let currentFormData = getFormState();
                if (isFormChanged(initialFormData, currentFormData)) {
                    $('#add-btn').prop('disabled', false);
                } else {
                    $('#add-btn').prop('disabled', true);
                }
            });
            @endif
        });
    </script>
@stop
