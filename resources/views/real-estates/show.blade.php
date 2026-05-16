@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.view_real_estate')])
    @include('partials.head-css')
    <!-- Add Magnific Popup CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
   <style>
        /* تحسينات المعرض */
        .gallery-container {
            margin: 20px 0;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .gallery-item {
            width: 100%;
            height: 150px; /* ارتفاع ثابت للعناصر */
            overflow: hidden;
            border-radius: 8px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* يحافظ على تناسق الصورة بدون تشويه */
            transition: transform 0.5s;
        }

        /* حجم الصورة المصغرة */
        .thumbnail-img {
            max-width: 100%;
            max-height: 150px;
            width: auto;
            height: auto;
        }

        /* حجم الصورة في البوب أب */
        .mfp-img {
            max-width: 80%;
            max-height: 80vh;
        }
    </style>
@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">{{ __('lang.view_real_estate_details') }}</h5>
                                <p class="card-title-desc">{{ __('lang.details_description') }}</p>

                                <!-- معرض الصور -->


                                <form>
                                    @csrf
                                    <ul class="nav nav-tabs mb-3" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#basicInfo" role="tab" aria-selected="true">
                                                @lang('lang.Basic Info')
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#videos" role="tab" aria-selected="false">
                                                @lang('lang.Videos')
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#prices" role="tab" aria-selected="false">
                                                @lang('lang.Contact Info')
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#images" role="tab" aria-selected="false">
                                                @lang('lang.Images')
                                            </a>
                                        </li>
                                    </ul>

                                    <div class="tab-content pt-3">
                                         <div class="gallery-container">
                                            <h5 class="gallery-title">@lang('lang.Images')</h5>
                                                  @if($real_estate->getMedia('images')->count() > 0)
                                                    <div class="gallery" style="display: flex; flex-wrap: wrap; gap: 10px;">
                                                        @foreach($real_estate->getMedia('images') as $media)
                                                            <div class="gallery-item">
                                                                <a href="{{ $media->getFullUrl() }}" class="image-popup">
                                                                    <img src="{{ $media->getFullUrl() }}" alt="Property image" style="width: 100px; height: 100px;">
                                                                </a>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="alert alert-info">@lang('lang.No images available')</div>
                                                @endif

                                        </div>
                                        <br>
                                        <br>
                                        <!-- Basic Info Tab -->
                                        <div class="tab-pane active" id="basicInfo" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label for="realEstateNameEn" class="form-label">@lang('lang.Name EN')</label>
                                                    <input type="text" class="form-control" id="realEstateNameEn"
                                                        placeholder="Property Name (EN)" name="name_en"
                                                        value="{{ old('name_en', $real_estate->getTranslation('title', 'en')) }}"
                                                        disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="realEstateNameAr" class="form-label">@lang('lang.Name AR')</label>
                                                    <input type="text" class="form-control" id="realEstateNameAr"
                                                        placeholder="اسم العقار" name="name_ar"
                                                        value="{{ old('name_ar', $real_estate->getTranslation('title', 'ar')) }}"
                                                        disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="type" class="form-label">@lang('lang.Type')</label>
                                                    <select class="form-control" id="type" name="type" disabled>
                                                        <option value="rent" {{ $real_estate->type == 'rent' ? 'selected' : '' }}>
                                                            @lang('lang.Rent')</option>
                                                        <option value="sale" {{ $real_estate->type == 'sale' ? 'selected' : '' }}>
                                                            @lang('lang.Sale')</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="price" class="form-label">@lang('lang.Price')</label>
                                                    <input type="number" class="form-control" id="price"
                                                        placeholder="Price" name="price"
                                                        value="{{ old('price', $real_estate->price) }}" disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="phone" class="form-label">@lang('lang.Phone')</label>
                                                    <input type="text" class="form-control" id="phone"
                                                        placeholder="Contact Phone" name="phone"
                                                        value="{{ old('phone', $real_estate->phone) }}" disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="numberOfRooms" class="form-label">@lang('lang.Number of Rooms')</label>
                                                    <input type="number" class="form-control" id="numberOfRooms"
                                                        placeholder="Number of Rooms" name="number_of_rooms"
                                                        value="{{ old('number_of_rooms', $real_estate->number_of_rooms) }}" disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bathrooms" class="form-label">@lang('lang.Bathrooms')</label>
                                                    <input type="number" class="form-control" id="bathrooms"
                                                        placeholder="Number of Bathrooms" name="number_of_bathrooms"
                                                        value="{{ old('bathrooms', $real_estate->number_of_bathrooms) }}"
                                                        disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="landArea" class="form-label">@lang('lang.Land Area')</label>
                                                    <input type="number" class="form-control" id="landArea"
                                                        placeholder="Land Area (sq ft)" name="area"
                                                        value="{{ old('land_area', $real_estate->area) }}" disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="city" class="form-label">@lang('lang.City')</label>
                                                    <select class="form-control" id="city" name="city_id" disabled>
                                                        <option>{{ optional($real_estate->city)->name }}</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="area" class="form-label">@lang('lang.Area')</label>
                                                    <select class="form-control" id="area" name="area_id" disabled>
                                                        <option>{{ optional($real_estate->area)->name }}</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="category" class="form-label">@lang('lang.Category')</label>
                                                    <select class="form-control" id="category" name="category_id" disabled>
                                                        <option>{{ optional($real_estate->category)->name }}</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="descriptionEn" class="form-label">@lang('lang.Description EN')</label>
                                                <textarea class="form-control" id="descriptionEn" name="description_en" disabled>{{ old('description_en', $real_estate->getTranslation('description', 'en')) }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label for="descriptionAr" class="form-label">@lang('lang.Description AR')</label>
                                                <textarea class="form-control" id="descriptionAr" name="description_ar" disabled>{{ old('description_ar', $real_estate->getTranslation('description', 'ar')) }}</textarea>
                                            </div>
                                        </div>

                                        <!-- Videos Tab -->
                                        <div class="tab-pane" id="videos" role="tabpanel">
                                            <div class="form-group">
                                                <label for="videoLinks">@lang('lang.Upload Videos Links')</label>
                                                <div id="videoLinksContainer">
                                                    @if($real_estate->videos && count($real_estate->videos) > 0)
                                                        @foreach($real_estate->videos as $video)
                                                        <div class="video-link-group mb-2">
                                                            <input type="text" class="form-control"
                                                                placeholder="Enter video link" name="videos[]"
                                                                value="{{ $video }}" disabled>
                                                        </div>
                                                        @endforeach
                                                    @else
                                                        <div class="alert alert-info">@lang('lang.No videos available')</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Contact Info Tab -->
                                        <div class="tab-pane" id="prices" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label for="whatsup" class="form-label">@lang('lang.WhatsApp')</label>
                                                    <input type="text" class="form-control" id="whatsup"
                                                        placeholder="WhatsApp Number" name="whatsup"
                                                        value="{{ $real_estate->whatsup }}" disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="email" class="form-label">@lang('lang.Email')</label>
                                                    <input type="email" class="form-control" id="email"
                                                        placeholder="Email" name="email"
                                                        value="{{ $real_estate->email }}" disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="marketerName" class="form-label">@lang('lang.Marketer Name')</label>
                                                    <input type="text" class="form-control" id="marketerName"
                                                        placeholder="Marketer Name" name="marketer_name"
                                                        value="{{ $real_estate->advertiser_name }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Images Tab -->
                                        <div class="tab-pane" id="images" role="tabpanel">
                                            <div class="form-group">
                                                <label for="realEstateImages">@lang('lang.Uploaded Images')</label>
                                                @if($real_estate->getMedia('images')->count() > 0)
                                                    <div class="alert alert-info">
                                                        @lang('lang.Images are displayed in the gallery above')
                                                    </div>
                                                @else
                                                    <div class="alert alert-info">@lang('lang.No images available')</div>
                                                @endif
                                            </div>
                                        </div>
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

@section('scripts')
    <!-- jQuery first -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Then Magnific Popup -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize Magnific Popup with Arabic support if needed
            $('.image-popup').magnificPopup({
                type: 'image',
                gallery: {
                    enabled: true,
                    tPrev: '@lang('lang.Previous')', // السابق
                    tNext: '@lang('lang.Next')', // التالي
                    tCounter: '@lang('lang.Image %curr% of %total%')' // الصورة %curr% من %total%
                },
                image: {
                    titleSrc: function(item) {
                        return item.el.attr('title');
                    }
                },
                callbacks: {
                    open: function() {
                        // إصلاحات للغة العربية إذا لزم الأمر
                        if($('html').attr('dir') === 'rtl') {
                            $('.mfp-arrow-left').addClass('mfp-arrow-right').removeClass('mfp-arrow-left');
                            $('.mfp-arrow-right').addClass('mfp-arrow-left').removeClass('mfp-arrow-right');
                        }
                    }
                }
            });

            // Disable all form elements
            $('form :input').prop('disabled', true);

            // Log jQuery version for debugging
            if (typeof jQuery == 'undefined') {
                console.error('jQuery is not loaded!');
            } else {
                console.log('jQuery version:', jQuery.fn.jquery);
                console.log('Magnific Popup initialized successfully');
            }
        });
    </script>
@endsection
