@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'Add Salon'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" rel="stylesheet">
@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">@lang('lang.Add Salon')</h5>
                                <p class="card-title-desc">Enter the details of the new salon.</p>

                                <form enctype="multipart/form-data" id="salonForm" action="{{ route('salons.store') }}"
                                    method="post">
                                    @csrf
                                    <div class="col-md-6">
                                        <label for="bannerImage" class="form-label">@lang('lang.Image')</label>
                                        <input type="file" class="form-control" id="bannerImage" name="image"
                                            onchange="previewImage(event)" required>
                                        <img id="imagePreview" alt="Banner Image Preview" class="img-thumbnail mt-2"
                                            style="display: none;" width="100">
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="salonNameEn"
                                                    placeholder="Salon Name (EN)" name="name_en" required>
                                                <label for="salonNameEn">@lang('lang.Name (EN)')</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="salonNameAr"
                                                    placeholder="Salon Name (AR)" name="name_ar" required>
                                                <label for="salonNameAr">@lang('lang.Name (AR)')</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="map" style="height: 500px; width: 100%;"></div>

                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="salonAddress"
                                            placeholder="Salon Address" name="location" style="height: 100px;" required
                                            readonly>
                                        <label for="salonAddress">@lang('lang.Address')</label>
                                    </div>


                                    <div class="mb-3">
                                        <label for="services" class="form-label">@lang('lang.Staff')</label>
                                        <select class="form-control" id="services" name="staffs[]" multiple>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="services" class="form-label">@lang('lang.Salon')</label>
                                        <select class="form-control" id="services" name="parent_id">
                                            @foreach ($salons as $salon)
                                                <option value="{{ $salon->id }}">{{ $salon->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="services" class="form-label">@lang('lang.User')</label>
                                        <select class="form-control" id="services" name="user_id" multiple>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>


                                    <div class="mb-3">
                                        <label for="services" class="form-label">@lang('lang.categories')</label>
                                        <select class="form-control" id="services" name="category_id">
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>



                                    <div class="mb-3">
                                        <label for="serviceTimes" class="form-label">@lang('lang.Service Times')</label>
                                        <div id="serviceTimesContainer"></div>
                                        <button type="button" class="btn btn-secondary"
                                            onclick="addServiceTime()">@lang('lang.Add Service')</button>
                                    </div>
                                    <div class="mb-3">
                                        <label for="availableTimes" class="form-label">@lang('lang.Available Times')</label>
                                        <div id="availableTimesContainer"></div>
                                        <button type="button" class="btn btn-secondary"
                                            onclick="addAvailableTime()">@lang('lang.Add Available Time')</button>
                                    </div>

                                    {{-- Dropzone for Image Upload --}}
                                    <div class="dropzone" id="salonImageDropzone">
                                        <div class="dz-message needsclick text-center">
                                            <i class="display-4 text-muted mdi mdi-cloud-upload-outline"></i>
                                            <h4>Drop files here or click to upload</h4>
                                        </div>
                                    </div>

                                    <input type="hidden" id="uploadedImages" name="uploaded_images" value="[]">
                                    <input type="hidden" id="lat" name="latitude" value="">
                                    <input type="hidden" id="lng" name="longitude" value="">

                                    <div class="mb-3">
                                        <label for="activeStatus" class="form-label">@lang('lang.Active')</label>
                                        <select class="form-control" id="activeStatus" name="active">
                                            <option value="1">@lang('lang.Yes')</option>
                                            <option value="0">@lang('lang.No')</option>
                                        </select>
                                    </div>


                                    <div>
                                        <button type="submit" class="btn btn-primary w-md">@lang('lang.Save')</button>
                                        <a href="{{ route('salons.index') }}"
                                            class="btn btn-secondary w-md">@lang('lang.Cancel')</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        let map, marker, geocoder;

        function initMap() {
            // تحديد موقع الخريطة
            var location = {
                lat: 24.7136,
                lng: 46.6753
            }; // موقع الرياض، السعودية

            // إنشاء الخريطة
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 10,
                center: location
            });

            // إنشاء Geocoder
            geocoder = new google.maps.Geocoder();

            // إضافة علامة (Marker)
            marker = new google.maps.Marker({
                position: location,
                map: map,
                draggable: true // Enable marker dragging
            });

            // Update latitude and longitude and address when marker is dragged
            google.maps.event.addListener(marker, 'dragend', function(event) {
                document.getElementById('lat').value = event.latLng.lat();
                document.getElementById('lng').value = event.latLng.lng();
                updateAddress(event.latLng);
            });

            // Set lat/lng and address when the map is clicked
            google.maps.event.addListener(map, 'click', function(event) {
                marker.setPosition(event.latLng);
                document.getElementById('lat').value = event.latLng.lat();
                document.getElementById('lng').value = event.latLng.lng();
                updateAddress(event.latLng);
            });
        }

        // Function to update the address based on latitude and longitude
        function updateAddress(latLng) {
            geocoder.geocode({
                'location': latLng
            }, function(results, status) {
                if (status === 'OK') {
                    if (results[0]) {
                        document.getElementById('salonAddress').value = results[0]
                        .formatted_address; // Set the address in the input field
                    } else {
                        window.alert('No results found');
                    }
                } else {
                    window.alert('Geocoder failed due to: ' + status);
                }
            });
        }
    </script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDDikvw36767K97f7MpxrpHYw6vqaJ9emg&callback=initMap"></script>
    <script>
        function previewImage(event, bannerId = null) {
            var reader = new FileReader();
            reader.onload = function() {
                var outputId = bannerId ? 'imagePreview' + bannerId : 'imagePreview';
                var output = document.getElementById(outputId);
                output.src = reader.result;
                output.style.display = 'block'; // Show the image when file is selected
            }
            reader.readAsDataURL(event.target.files[0]);
        }
        let uploadedImagePaths = []; // لتخزين مسارات الصور
        const salonImageDropzone = new Dropzone("#salonImageDropzone", {
            url: "{{ route('salons.uploadImages') }}",
            paramName: "images",
            maxFilesize: 2, // Max file size in MB
            acceptedFiles: "image/*",
            uploadMultiple: true,
            addRemoveLinks: true,
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            init: function() {
                this.on("success", function(file, response) {
                    // حفظ مسارات الصور المرفوعة في المصفوفة
                    uploadedImagePaths = uploadedImagePaths.concat(response.paths);
                    // تحديث الحقل المخفي داخل الفورم لإرسال المسارات
                    document.getElementById('uploadedImages').value = JSON.stringify(
                    uploadedImagePaths);
                });

                this.on("error", function(file, errorMessage) {
                    console.error("Upload error:", errorMessage);
                });

                this.on("removedfile", function(file) {
                    // إزالة مسار الصورة المحذوفة من المصفوفة
                    const index = uploadedImagePaths.indexOf(file.name);
                    if (index !== -1) {
                        uploadedImagePaths.splice(index, 1);
                    }
                    document.getElementById('uploadedImages').value = JSON.stringify(
                    uploadedImagePaths);
                });
            }
        });
    </script>

    <script>
        function addAvailableTime() {
            const container = document.getElementById('availableTimesContainer');

            const row = document.createElement('div');
            row.className = 'row mb-2';

            row.innerHTML = `
            <div class="col-md-4">
                <select class="form-control" name="availableTimes[day][]" required>
                    <option value="">@lang('lang.Select Day')</option>
                    <option value="Saturday">Saturday / السبت</option>
                    <option value="Sunday">Sunday / الأحد</option>
                    <option value="Monday">Monday / الإثنين</option>
                    <option value="Tuesday">Tuesday / الثلاثاء</option>
                    <option value="Wednesday">Wednesday / الأربعاء</option>
                    <option value="Thursday">Thursday / الخميس</option>
                    <option value="Friday">Friday / الجمعة</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="time" class="form-control" name="availableTimes[from_time][]" required>
            </div>
            <div class="col-md-4">
                <input type="time" class="form-control" name="availableTimes[to_time][]" required>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-danger" onclick="removeAvailableTime(this)">@lang('lang.Remove')</button>
            </div>
        `;

            container.appendChild(row);
        }

        function removeAvailableTime(button) {
            button.closest('.row').remove();
        }
    </script>

    <script>
        function addServiceTime() {
            const container = document.getElementById('serviceTimesContainer');

            const row = document.createElement('div');
            row.className = 'row mb-2';

            // Use PHP to generate the service options dynamically
            const serviceOptions = `
            <option value="">@extends('layouts.app')</option>
            @foreach ($services as $service)
                <option value="{{ $service->id }}">{{ $service->name }}</option>
            @endforeach
        `;

            row.innerHTML = `
            <div class="col-md-4">
                <select class="form-control" name="serviceDetails[service][]" required>
                    ${serviceOptions}
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control" name="serviceDetails[price][]" placeholder="@lang('lang.Add Salon')" required>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control" name="serviceDetails[duration][]" placeholder="@lang('lang.Image')" required>
            </div>
            <div class="col-md-2">
                <input type="time" class="form-control" name="serviceDetails[time][]" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger" onclick="removeServiceTime(this)">@lang('lang.Name (EN)')</button>
            </div>
        `;

            container.appendChild(row);
        }

        function removeServiceTime(button) {
            button.closest('.row').remove();
        }
    </script>


    <style>
        #salonImageDropzone {
            display: flex;
            flex-wrap: wrap;
            /* لتمكين الصفوف عند امتلاء الصف الأول */
            gap: 10px;
            /* تباعد بين الصور */
            justify-content: flex-start;
            /* لمحاذاة الصور في الصف */
        }

        .dropzone {
            border: 1px dashed #007bff;
            padding: 20px;
            border-radius: 10px;
            background: #f9f9f9;
        }



        .dz-filename,
        .dz-details,
        .dz-success-mark,
        .dz-error-mark {
            display: none;
        }
    </style>
@endpush
