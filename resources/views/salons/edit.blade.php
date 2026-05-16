@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'Edit Salon'])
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
                                <h5 class="card-title">@lang('lang.Edit Salon')</h5>
                                <p class="card-title-desc">Edit the details of the salon.</p>

                                <form enctype="multipart/form-data" id="salonForm" action="{{ route('salons.update', $salon->id) }}"
                                      method="post">
                                    @csrf
                                    @method('PUT')
                                    <div class="col-md-6">
                                        <label for="bannerImage" class="form-label">@lang('lang.Image')</label>
                                        <input type="file" class="form-control" id="bannerImage" name="image" onchange="previewImage(event)" required>
                                        <img id="imagePreview" alt="Banner Image Preview" class="img-thumbnail mt-2" style="display: none;" width="100">
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="salonNameEn"
                                                       placeholder="Salon Name (EN)" name="name_en" value="{{ old('name_en', $salon->name_en) }}" required>
                                                <label for="salonNameEn">@lang('lang.Name (EN)')</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="salonNameAr"
                                                       placeholder="Salon Name (AR)" name="name_ar" value="{{ old('name_ar', $salon->name_ar) }}" required>
                                                <label for="salonNameAr">@lang('lang.Name (AR)')</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="map" style="height: 500px; width: 100%;"></div>

                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="salonAddress" placeholder="Salon Address" name="location" value="{{ old('location', $salon->location) }}" style="height: 100px;" required readonly>
                                        <label for="salonAddress">@lang('lang.Address')</label>
                                    </div>

                                    <div class="mb-3">
                                        <label for="staffs" class="form-label">@lang('lang.Staff')</label>
                                        <select class="form-control" id="staffs" name="staffs[]" multiple>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}" {{ in_array($user->id, $salon->staffPeoples()->pluck('user_id')->toArray()) ? 'selected' : '' }}>
                                                    {{ $user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="category_id" class="form-label">@lang('lang.categories')</label>
                                        <select class="form-control" id="category_id" name="category_id">
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" {{ $category->id == $salon->category_id ? 'selected' : '' }}>
                                                    {{ $category->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="services" class="form-label">@lang('lang.Services')</label>
                                        <select class="form-control" id="services" name="services[]" multiple>
                                            @foreach ($services as $service)
                                                <option value="{{ $service->id }}" {{ in_array($service->id, $salon->services()->pluck('service_id')->toArray()) ? 'selected' : '' }}>
                                                    {{ $service->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="availableTimes" class="form-label">@lang('lang.Available Times')</label>
                                        <div id="availableTimesContainer">
                                            @foreach ($salon->availableTimes as $availableTime)
                                                <div class="row mb-2">
                                                    <div class="col-md-4">
                                                        <select class="form-control" name="availableTimes[{{ $loop->index }}][day]" required>
                                                            <option value="Saturday" {{ $availableTime->day == 'Saturday' ? 'selected' : '' }}>Saturday / السبت</option>
                                                            <option value="Sunday" {{ $availableTime->day == 'Sunday' ? 'selected' : '' }}>Sunday / الأحد</option>
                                                            <option value="Monday" {{ $availableTime->day == 'Monday' ? 'selected' : '' }}>Monday / الإثنين</option>
                                                            <option value="Tuesday" {{ $availableTime->day == 'Tuesday' ? 'selected' : '' }}>Tuesday / الثلاثاء</option>
                                                            <option value="Wednesday" {{ $availableTime->day == 'Wednesday' ? 'selected' : '' }}>Wednesday / الأربعاء</option>
                                                            <option value="Thursday" {{ $availableTime->day == 'Thursday' ? 'selected' : '' }}>Thursday / الخميس</option>
                                                            <option value="Friday" {{ $availableTime->day == 'Friday' ? 'selected' : '' }}>Friday / الجمعة</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="time" class="form-control" name="availableTimes[from_time][]" value="{{ $availableTime->from_time }}" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="time" class="form-control" name="availableTimes[to_time][]" value="{{ $availableTime->to_time }}" required>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <button type="button" class="btn btn-danger" onclick="removeAvailableTime(this)">@lang('lang.Remove')</button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="btn btn-secondary" onclick="addAvailableTime()">@lang('lang.Add Available Time')</button>
                                    </div>

                                    {{-- Dropzone for Image Upload --}}
                                    <div class="dropzone" id="salonImageDropzone">
                                        <div class="dz-message needsclick text-center">
                                            <i class="display-4 text-muted mdi mdi-cloud-upload-outline"></i>
                                            <h4>Drop files here or click to upload</h4>
                                        </div>
                                    </div>

                                    <input type="hidden" id="uploadedImages" name="uploaded_images" value="[]">
                                    <input type="hidden" id="lat" name="latitude" value="{{ old('latitude', $salon->latitude) }}">
                                    <input type="hidden" id="lng" name="longitude" value="{{ old('longitude', $salon->longitude) }}">

                                    <div class="mb-3">
                                        <label for="activeStatus" class="form-label">@lang('lang.Active')</label>
                                        <select class="form-control" id="activeStatus" name="active">
                                            <option value="1" {{ $salon->active ? 'selected' : '' }}>@lang('lang.Yes')</option>
                                            <option value="0" {{ !$salon->active ? 'selected' : '' }}>@lang('lang.No')</option>
                                        </select>
                                    </div>

                                    <div>
                                        <button type="submit" class="btn btn-primary w-md">@lang('lang.Save')</button>
                                        <a href="{{ route('salons.index') }}" class="btn btn-secondary w-md">@lang('lang.Cancel')</a>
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
        // Initialize Select2
        $('#staffs').select2();
        $('#services').select2();
        $('#category_id').select2();

        // Initialize Dropzone
        Dropzone.autoDiscover = false;
        var uploadedImages = [];
        var myDropzone = new Dropzone("#salonImageDropzone", {
            url: "{{ route('salons.uploadImages') }}", // URL to your upload route
            method: "POST",
            maxFilesize: 2, // MB
            addRemoveLinks: true,

            init: function() {
                    let existingImages = @json($salon->getMedia('images')->map->getUrl());

                    existingImages.forEach((imageUrl) => {
                        let mockFile = {
                            name: "Existing Image",
                            size: 12345
                        };
                        this.emit("addedfile", mockFile);
                        this.emit("thumbnail", mockFile, imageUrl);
                        this.emit("complete", mockFile);
                        this.files.push(mockFile);
                    });
                },


            success: function (file, response) {
                // Store the uploaded file name in the uploadedImages array
                uploadedImages.push(response.file_name);
                document.getElementById("uploadedImages").value = JSON.stringify(uploadedImages); // Save the uploaded images
            },
            removedfile: function (file) {
                var index = uploadedImages.indexOf(file.name);
                if (index !== -1) {
                    uploadedImages.splice(index, 1); // Remove the file name from the array
                }
                document.getElementById("uploadedImages").value = JSON.stringify(uploadedImages); // Save the uploaded images
                var _ref;
                return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
            }
        });

        // Image preview function
        function previewImage(event) {
            var imagePreview = document.getElementById('imagePreview');
            imagePreview.src = URL.createObjectURL(event.target.files[0]);
            imagePreview.style.display = 'block';
        }

        // Google Maps
        function initMap() {
            var lat = parseFloat(document.getElementById('lat').value) || 0;
            var lng = parseFloat(document.getElementById('lng').value) || 0;
            var map = new google.maps.Map(document.getElementById('map'), {
                zoom: 15,
                center: { lat: lat, lng: lng }
            });
            var marker = new google.maps.Marker({
                position: { lat: lat, lng: lng },
                map: map,
                draggable: true
            });
            marker.addListener('dragend', function (event) {
                document.getElementById('lat').value = event.latLng.lat();
                document.getElementById('lng').value = event.latLng.lng();
            });
        }

        // Add available time row
        function addAvailableTime() {
            var container = document.getElementById('availableTimesContainer');
            var row = document.createElement('div');
            row.classList.add('row', 'mb-2');
            row.innerHTML = `
                <div class="col-md-4">
                    <select class="form-control" name="availableTimes[day][]" required>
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

        // Remove available time row
        function removeAvailableTime(button) {
            var row = button.closest('.row');
            row.parentNode.removeChild(row);
        }
    </script>

    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDLCsndm5GMLGfYet2GAiVESBo6317z6R4&callback=initMap"></script>
    <style>
        #salonImageDropzone {
        display: flex;
        flex-wrap: wrap; /* لتمكين الصفوف عند امتلاء الصف الأول */
        gap: 10px; /* تباعد بين الصور */
        justify-content: flex-start; /* لمحاذاة الصور في الصف */
    }
    .dropzone {
        border: 1px dashed #007bff;
        padding: 20px;
        border-radius: 10px;
        background: #f9f9f9;
    }



    .dz-filename , .dz-details , .dz-success-mark , .dz-error-mark{
        display: none;
    }
    </style>
    @endpush
