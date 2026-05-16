@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.Edit Institute')])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" rel="stylesheet">
@endsection

<?php
$images = DB::table('media')->where('model_type', \App\Models\Institute::class)->where('model_id', $institute->id)->where('collection_name', 'galary')->pluck('file_name')->toArray();
?>

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <form method="POST" action="{{ route('institutes.update', $institute->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <h4 class="mb-4">@lang('lang.Edit Institute')</h4>

                    {{-- ================= Basic Info ================= --}}
                    <div class="card mb-3">
                        <div class="card-header">@lang('lang.Basic Info')</div>
                        <div class="card-body">
                            
                           <div class="mt-3">
                                <label>@lang('lang.Main Image')</label>
                                <input type="file" name="main_image" id="main_image_input" class="form-control">
                                <div class="mt-2">
                                    <img id="main_image_preview"
                                        src="{{  $institute->getFirstMediaUrl('main_image') }}"
                                        class="img-thumbnail" width="150"
                                        style="{{  $institute->getFirstMediaUrl('main_image')  ? '' : 'display:none;' }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label>@lang('lang.Name (AR)')</label>
                                    <input type="text" name="name[ar]" class="form-control"
                                        value="{{ $institute->getTranslation('name', 'ar') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label>@lang('lang.Name (EN)')</label>
                                    <input type="text" name="name[en]" class="form-control"
                                        value="{{ $institute->getTranslation('name', 'en') }}" required>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>@lang('lang.About (AR)')</label>
                                    <textarea name="about[ar]" class="form-control">{{ $institute->getTranslation('about', 'ar') }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label>@lang('lang.About (EN)')</label>
                                    <textarea name="about[en]" class="form-control">{{ $institute->getTranslation('about', 'en') }}</textarea>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>@lang('lang.About Country (AR)')</label>
                                    <textarea name="about_country[ar]" class="form-control">{{ $institute->getTranslation('about_country', 'ar') }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label>@lang('lang.About Country (EN)')</label>
                                    <textarea name="about_country[en]" class="form-control">{{ $institute->getTranslation('about_country', 'en') }}</textarea>
                                </div>
                            </div>
                            
                            
                            <div class="row mt-3">
                                  <div class="col-md-6">
                                     <label>@lang('lang.Country')</label>
                                        <select name="country_id" class="form-control">
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}" 
                                                    {{ $country->id == $institute->country_id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                  <div class="col-md-6">
                                    <label>@lang('lang.City')</label>
                                    <select name="city_id" class="form-control">
                                        @foreach ($cities as $city)
                                            <option    {{ $city->id == $institute->city_id ? 'selected' : '' }}  value="{{ $city->id }}">{{ $city->name }}</option>
                                        @endforeach
                                    </select>
                                 </div>
                            </div>
                            
                        </div>
                    </div>
                    
                    <div class="row mt-3">
    <div class="col-md-6">
    <label>@lang('lang.study_duration_weeks')</label>
        <select name="study_duration" class="form-control" required>
            <option value="">@lang('lang.Select Duration')</option>
            @for ($i = 1; $i <= 15; $i++)
                <option value="{{ $i }}" 
                    {{ $institute->study_duration == $i ? 'selected' : '' }}>
                    {{ $i }} @lang('lang.Week')
                </option>
            @endfor
        </select>
    </div>

    <div class="col-md-6">
        <label>@lang('lang.Start Date')</label>
        <input type="date" name="start_date" class="form-control"
               value="{{$institute->start_date  }}">
    </div>
</div>


                {{-- ================= Pricing ================= --}}
                <div class="card mb-3">
                    <div class="card-header">@lang('lang.Pricing')</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label>@lang('lang.Price')</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    name="price"
                                    class="form-control"
                                    value="{{ old('price', $institute->price) }}"
                                    required
                                >
                            </div>
                
                            <div class="col-md-6">
                                <label>@lang('lang.Offer Price')</label>
                             <input type="number"
                               step="0.01"
                               name="offer_price"
                               id="offer_price"
                               class="form-control"
                               value="{{ old('offer_price', $institute->offer_price) }}">

                                >
                                <small class="text-muted">
                                    @lang('lang.Leave empty if no discount')
                                </small>
                            </div>
                            <div class="row mt-3"
                                 id="offerDescWrapper"
                                 style="{{ $institute->offer_price ? '' : 'display:none;' }}">
                            
                                <div class="col-md-12">
                                    <label>@lang('lang.Offer Description (AR)')</label>
                                    <textarea name="offer_desc[ar]" class="form-control">
                            {{ old('offer_desc.ar', $institute->getTranslation('offer_desc','ar')) }}
                                    </textarea>
                                </div>
                            
                                <div class="col-md-12">
                                    <label>@lang('lang.Offer Description (EN)')</label>
                                    <textarea name="offer_desc[en]" class="form-control">
                            {{ old('offer_desc.en', $institute->getTranslation('offer_desc','en')) }}
                                    </textarea>
                                </div>
                            
                            </div>

                        </div>
                    </div>
                </div>

                    {{-- ================= Relations ================= --}}
                    <div class="card mb-3">
                        <div class="card-header">@lang('lang.Relations')</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label>@lang('lang.Category')</label>
                                    <select name="category_id" class="form-control select2">
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ $institute->category_id == $category->id ? 'selected' : '' }}>
                                                {{ $category->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>@lang('lang.Country')</label>
                                    <select name="country_id" class="form-control select2">
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"
                                                {{ $institute->country_id == $country->id ? 'selected' : '' }}>
                                                {{ $country->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>@lang('lang.Features')</label>
                                    <select name="features[]" class="form-control select2" multiple>
                                        @foreach ($features as $feature)
                                            <option value="{{ $feature->id }}"
                                                {{ in_array($feature->id, $institute->features->pluck('id')->toArray()) ? 'selected' : '' }}>
                                                {{ $feature->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>@lang('lang.Accreditations')</label>
                                    <select name="accreditations[]" class="form-control select2" multiple>
                                        @foreach ($accreditations as $acc)
                                            <option value="{{ $acc->id }}"
                                                {{ in_array($acc->id, $institute->accreditations->pluck('id')->toArray()) ? 'selected' : '' }}>
                                                {{ $acc->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>@lang('lang.Housings')</label>
                                    <select name="housings[]" class="form-control select2" multiple>
                                        @foreach ($housings as $housing)
                                            <option value="{{ $housing->id }}"
                                                {{ in_array($housing->id, $institute->housings->pluck('id')->toArray()) ? 'selected' : '' }}>
                                                {{ $housing->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                        <div class="col-12">
    <label class="mb-2">@lang('lang.Courses')</label>

    <div id="courses-wrapper">

   @foreach($institute->courses as $index => $course)
    <div class="card mb-3 course-item">
        <div class="card-body">

            {{-- Titles --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>@lang('lang.Title (AR)')</label>
                    <input type="text"
                           name="courses[{{ $index }}][title][ar]"
                           value="{{ $course->getTranslation('title','ar') }}"
                           class="form-control"
                           required>
                </div>

                <div class="col-md-6">
                    <label>@lang('lang.Title (EN)')</label>
                    <input type="text"
                           name="courses[{{ $index }}][title][en]"
                           value="{{ $course->getTranslation('title','en') }}"
                           class="form-control">
                </div>
            </div>

            {{-- Description --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>@lang('lang.Description (AR)')</label>
                    <textarea name="courses[{{ $index }}][description][ar]"
                              class="form-control"
                              rows="3"
                              required>{{ $course->getTranslation('description','ar') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label>@lang('lang.Description (EN)')</label>
                    <textarea name="courses[{{ $index }}][description][en]"
                              class="form-control"
                              rows="3">{{ $course->getTranslation('description','en') }}</textarea>
                </div>
            </div>

            {{-- Price --}}
            <div class="row">
                <div class="col-md-6">
                    <label>@lang('lang.Price')</label>
                    <input type="number"
                           step="0.01"
                           name="courses[{{ $index }}][price]"
                           value="{{ $course->price }}"
                           class="form-control"
                           required>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="button"
                            class="btn btn-danger remove-course">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>
@endforeach


    </div>

    <button type="button" class="btn btn-primary mt-2" id="add-course">
        + @lang('lang.Add Course')
    </button>
</div>


                                <div class="col-md-6">
                                    <label>@lang('lang.Insurances')</label>
                                    <select name="insurances[]" class="form-control select2" multiple>
                                        @foreach ($insurances as $insurance)
                                            <option value="{{ $insurance->id }}"
                                                {{ in_array($insurance->id, $institute->insurances->pluck('id')->toArray()) ? 'selected' : '' }}>
                                                {{ $insurance->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>@lang('lang.Airport Pickup')</label>
                                    <select name="pickups[]" class="form-control select2" multiple>
                                        @foreach ($pickups as $pickup)
                                            <option value="{{ $pickup->id }}"
                                                {{ in_array($pickup->id, $institute->airportPickups->pluck('id')->toArray()) ? 'selected' : '' }}>
                                                {{ $pickup->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ================= Gallery ================= --}}
                    <div class="card mb-3">
                        <div class="card-header">@lang('lang.Gallery')</div>
                        <div class="card-body">
                            <div id="salonImageDropzone">
                                <div class="dz-message needsclick text-center">
                                    <i class="display-4 text-muted mdi mdi-cloud-upload-outline"></i>
                                    <h5>@lang('lang.Drop files here or click to upload')</h5>
                                </div>
                            </div>
                            <input type="hidden" id="uploadedImages" name="uploaded_images"
                                value="{{ json_encode($images ?? []) }}">
                        </div>
                    </div>

                    <div class="text-right mt-4">
                        <button class="btn btn-success btn-lg">@lang('lang.Save')</button>
                        <a href="{{ route('institutes.index') }}" class="btn btn-secondary btn-lg">@lang('lang.Cancel')</a>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
<script>
  let courseIndex = {{ $institute->courses->count() }};

$('#add-course').on('click', function () {

    let html = `
        <div class="card mb-3 course-item">
            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>@lang('lang.Title (AR)')</label>
                        <input type="text"
                               name="courses[${courseIndex}][title][ar]"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label>@lang('lang.Title (EN)')</label>
                        <input type="text"
                               name="courses[${courseIndex}][title][en]"
                               class="form-control">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>@lang('lang.Description (AR)')</label>
                        <textarea name="courses[${courseIndex}][description][ar]"
                                  class="form-control"
                                  rows="3"
                                  required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label>@lang('lang.Description (EN)')</label>
                        <textarea name="courses[${courseIndex}][description][en]"
                                  class="form-control"
                                  rows="3"></textarea>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label>@lang('lang.Price')</label>
                        <input type="number"
                               step="0.01"
                               name="courses[${courseIndex}][price]"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button"
                                class="btn btn-danger remove-course">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    `;

    $('#courses-wrapper').append(html);
    courseIndex++;
});

$(document).on('click', '.remove-course', function () {
    $(this).closest('.course-item').remove();
});

  </script>

    <script>
        Dropzone.autoDiscover = false;
        let uploadedImages = @json($images ?? []);
        let institute_id = {{ $institute->id ?? 0 }}; // لو معهد موجود يبقى رقمه، لو لأ يبقى 0

        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "@lang('lang.Select options')",
                allowClear: true
            });

            const dz = new Dropzone("#salonImageDropzone", {
                url: "{{ route('institutes.gallery.upload') }}",
                paramName: "images",
                maxFilesize: 2,
                acceptedFiles: "image/*",
                uploadMultiple: true,
                parallelUploads: 5,
                addRemoveLinks: true,
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                init: function() {
                    let myDropzone = this;

                    // Load existing images
                    uploadedImages.forEach(function(img) {
                        let mockFile = {
                            name: img,
                            size: 12345
                        };
                        myDropzone.emit("addedfile", mockFile);
                        myDropzone.emit("thumbnail", mockFile, "/storage/galary/" + img);
                        myDropzone.emit("complete", mockFile);
                    });

                    // Handle success
                    this.on("success", function(file, response) {
                        if (response.paths) {
                            response.paths.forEach(path => {
                                if (!uploadedImages.includes(path)) uploadedImages.push(
                                    path);
                            });
                            $('#uploadedImages').val(JSON.stringify(uploadedImages));
                        }
                    });

                    // Handle remove
                    this.on("removedfile", function(file) {
                        let fileName = file.upload ? file.upload.filename : file.name;
                        uploadedImages = uploadedImages.filter(img => img !== fileName);
                        $('#uploadedImages').val(JSON.stringify(uploadedImages));

                        // Delete image from server
                        $.ajax({
                            url: "{{ route('institutes.gallery.delete') }}",
                            method: "POST",
                            data: {
                                file_name: fileName,
                                _token: "{{ csrf_token() }}",
                                institute_id: institute_id,

                            },
                            success: function(res) {
                                console.log("Deleted:", res);
                            },
                            error: function(err) {
                                console.error("Delete failed:", err);
                            }
                        });
                    });
                }
            });
        });
    </script>

    <script>
        document.getElementById('main_image_input').addEventListener('change', function(e) {
            const [file] = this.files;
            if (file) {
                const preview = document.getElementById('main_image_preview');
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block'; // لو كان مخفي
            }
        });
    </script>
    
    <script>
$(document).ready(function () {
    const offerPriceInput = $('#offer_price');
    const offerDescWrapper = $('#offerDescWrapper');

    function toggleOfferDesc() {
        if (offerPriceInput.val() && offerPriceInput.val() > 0) {
            offerDescWrapper.slideDown();
        } else {
            offerDescWrapper.slideUp();
            offerDescWrapper.find('textarea').val('');
        }
    }

    toggleOfferDesc();
    offerPriceInput.on('input', toggleOfferDesc);
});
</script>


    <style>
    
 #salonImageDropzone .dz-message {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
}
        #salonImageDropzone {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: flex-start;
            border: 2px dashed #007bff;
            background: #fdfdfd;
            border-radius: 10px;
            padding: 30px 20px;
            text-align: center;
            min-height: 200px;
        }

        #salonImageDropzone:hover {
            background: #f1f1f1;
        }

        #salonImageDropzone .dz-message {
            font-weight: 500;
            color: #6c757d;
        }

        #salonImageDropzone .dz-preview {
            display: inline-block;
            margin: 10px;
            position: relative;
        }

        #salonImageDropzone .dz-preview .dz-image {
            width: 120px;
            height: 120px;
            overflow: hidden;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        #salonImageDropzone .dz-preview .dz-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .dz-remove {
            font-size: 1.2em;
            color: #dc3545 !important;
            text-decoration: none !important;
            background: none !important;
            border: none !important;
        }

        .dz-remove:hover {
            color: #c82333 !important;
            transform: scale(1.1);
        }

        .dz-success-mark,
        .dz-error-mark,
        .dz-details {
            display: none !important;
        }
    </style>
@endpush
