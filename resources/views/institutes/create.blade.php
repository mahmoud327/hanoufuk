@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'Add Institute'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" rel="stylesheet">

@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <form method="POST" action="{{ route('institutes.store') }}" enctype="multipart/form-data">
                    @csrf

                    <h4 class="mb-4">@lang('lang.Add Institute')</h4>

                    {{-- ================= Basic Info ================= --}}
                    <div class="card mb-3">
                        <div class="card-header">@lang('lang.Basic Info')</div>
                        <div class="card-body">
                            
                            <div class="row">
                                        <div class="mt-3">
                                <label>@lang('lang.Main Image')</label>
                                <input type="file" name="main_image" class="form-control">
                            </div>
                            <br>
                                    <br>
                           <br>
                                
                                <div class="col-md-6">
                                    <label>@lang('lang.Name (AR)')</label>
                                    <input type="text" name="name[ar]" class="form-control">
                                </div>
                                
                                <div class="col-md-6">
                                    <label>@lang('lang.Name (EN)')</label>
                                    <input type="text" name="name[en]" class="form-control">
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>@lang('lang.About (AR)')</label>
                                    <textarea name="about[ar]" class="form-control"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label>@lang('lang.About (EN)')</label>
                                    <textarea name="about[en]" class="form-control"></textarea>
                                </div>
                            </div>

                        

                    

                            <div class="card-body mt-3">
                                <label>@lang('lang.Category')</label>
                                <select name="category_id" class="form-control">
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row mt-3">
                                  <div class="col-md-6">
                                     <label>@lang('lang.Country')</label>
                                        <select name="country_id" class="form-control">
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                  <div class="col-md-6">
                                    <label>@lang('lang.City')</label>
                                    <select name="city_id" class="form-control">
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->id }}">{{ $city->name }}</option>
                                        @endforeach
                                    </select>
                                 </div>
                            </div>
                            
                                <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>@lang('lang.About Country (AR)')</label>
                                    <textarea name="about_country[ar]" class="form-control"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label>@lang('lang.About Country (EN)')</label>
                                    <textarea name="about_country[en]" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>


{{-- ================= Study Duration & Start Date ================= --}}
            <div class="card mb-3">
                <div class="card-header">@lang('lang.study_info')</div>
                <div class="card-body">
                    <div class="row">
                        {{-- Study Duration --}}
                       <div class="col-md-6">
    <label>@lang('lang.study_duration_weeks')</label>
    <select name="study_duration" class="form-control" required>
        <option value="">@lang('lang.Select Duration')</option>
        @for ($i = 1; $i <= 15; $i++)
            <option value="{{ $i }}">{{ $i }} @lang('lang.Week')</option>
        @endfor
    </select>
</div>

            
                        {{-- Start Date --}}
                        <div class="col-md-6">
                            <label>@lang('lang.Start Date')</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                    </div>
                </div>
            </div>


                    {{-- ================= Relations ================= --}}
                    
                    
                                        {{-- ================= Pricing ================= --}}
                            <div class="card mb-3">
                                <div class="card-header">@lang('lang.Pricing')</div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>@lang('lang.Price')</label>
                                            <input type="number" step="0.01" name="price" class="form-control" required>
                                        </div>
                            
                                        <div class="col-md-6">
                                            <label>@lang('lang.Offer Price')</label>
                                           <input type="number" step="0.01" name="offer_price" id="offer_price" class="form-control">

                                            <small class="text-muted">
                                                @lang('lang.Leave empty if no discount')
                                            </small>
                                        </div>
                                        
                                        <div class="row mt-3" id="offerDescWrapper" style="display: none;">
                                            <div class="col-md-12">
                                                <label>@lang('lang.Offer Description (AR)')</label>
                                                <textarea name="offer_desc[ar]" class="form-control"></textarea>
                                            </div>
                                        
                                            <div class="col-md-12">
                                                <label>@lang('lang.Offer Description (EN)')</label>
                                                <textarea name="offer_desc[en]" class="form-control"></textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>
    
    
                            </div>


                    <div class="card mb-3">
                        <div class="card-header">@lang('lang.Relations')</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label>@lang('lang.Features')</label>
                                    <select name="features[]" class="form-control select2" multiple>
                                        @foreach ($features as $feature)
                                            <option value="{{ $feature->id }}">{{ $feature->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label>@lang('lang.Accreditations')</label>
                                    <select name="accreditations[]" class="form-control select2" multiple>
                                        @foreach ($accreditations as $acc)
                                            <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>@lang('lang.Housings')</label>
                                    <select name="housings[]" class="form-control select2" multiple>
                                        @foreach ($housings as $housing)
                                            <option value="{{ $housing->id }}">{{ $housing->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                             <div class="col-12">
                                <label class="mb-2">@lang('lang.Courses')</label>
                            
                                <div id="courses-wrapper"></div>
                            
                                <button type="button" class="btn btn-primary mt-2" id="add-course">
                                    + @lang('lang.Add Course')
                                </button>
                            </div>


                                <div class="col-md-6">
                                    <label>@lang('lang.Insurances')</label>
                                    <select name="insurances[]" class="form-control select2" multiple>
                                        @foreach ($insurances as $insurance)
                                            <option value="{{ $insurance->id }}">{{ $insurance->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label>@lang('lang.Airport Pickup')</label>
                                    <select name="pickups[]" class="form-control select2" multiple>
                                        @foreach ($pickups as $pickup)
                                            <option value="{{ $pickup->id }}">{{ $pickup->title }}</option>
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
                                    <i class="display-4 text-muted mdi mdi-cloud-upload-outline mb-2"></i>
                                    <h5 class="text-muted">Drop files here or click to upload</h5>
                                </div>
                            </div>
                            <input type="hidden" id="uploadedImages" name="uploaded_images">
                        </div>
                    </div>

                    <div class="text-right mt-4">
                        <button class="btn btn-success btn-lg">@lang('lang.Save')</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection

{{-- ================= Styles ================= --}}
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

    #salonImageDropzone {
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
{{-- ================= Scripts ================= --}}
@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
<script>
    let courseIndex = 0;

    $('#add-course').on('click', function () {

        let courseHtml = `
            <div class="card mb-3 course-item">
                <div class="card-body">

                    <!-- Titles Row -->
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
                                   class="form-control"
                                   required>
                        </div>
                    </div>

                    <!-- Description Row -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>@lang('lang.Description (AR)')</label>
                            <textarea
                                name="courses[${courseIndex}][description][ar]"
                                class="form-control"
                                rows="3"
                                required></textarea>
                        </div>

                        <div class="col-md-6">
                            <label>@lang('lang.Description (EN)')</label>
                            <textarea
                                name="courses[${courseIndex}][description][en]"
                                class="form-control"
                                rows="3"
                                required></textarea>
                        </div>
                    </div>

                    <!-- Price Row -->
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

        $('#courses-wrapper').append(courseHtml);
        courseIndex++;
    });

    // Remove course
    $(document).on('click', '.remove-course', function () {
        $(this).closest('.course-item').remove();
    });
</script>



    <script>
        // Initialize Select2
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "@lang('lang.Select options')",
                allowClear: true,
                width: '100%'
            });
        });

        // Initialize Dropzone
    </script>

    <script>
        Dropzone.autoDiscover = false;

        let uploadedImages = [];

        $(document).ready(function() {

            const dz = new Dropzone("#salonImageDropzone", {
                url: "{{ route('institutes.gallery.upload') }}",
                paramName: "images",
                uploadMultiple: true,
                parallelUploads: 5,
                maxFilesize: 2,
                acceptedFiles: "image/*",
                addRemoveLinks: true,
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },

                successmultiple: function(files, response) {
                    if (response.paths) {
                        response.paths.forEach(path => {
                            if (!uploadedImages.includes(path)) {
                                uploadedImages.push(path);
                            }
                        });

                        $('#uploadedImages').val(JSON.stringify(uploadedImages));
                    }
                },

                removedfile: function(file) {
                    if (file.upload && file.upload.filename) {
                        uploadedImages = uploadedImages.filter(
                            img => img !== file.upload.filename
                        );
                    }

                    $('#uploadedImages').val(JSON.stringify(uploadedImages));
                    file.previewElement.remove();
                }
            });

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
                // مسح القيم عشان ما تتبعتش
                offerDescWrapper.find('textarea').val('');
            }
        }

        // عند التحميل
        toggleOfferDesc();

        // عند التغيير
        offerPriceInput.on('input', function () {
            toggleOfferDesc();
        });
    });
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
 #salonImageDropzone .dz-message {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
}

        #salonImageDropzone {
            border: 2px dashed #007bff;
            background: #fdfdfd;
            border-radius: 10px;
            padding: 30px 20px;
            text-align: center;
            position: relative;
            min-height: 200px;
            transition: background 0.3s ease;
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

        .#salonImageDropzone .dz-preview .dz-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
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
