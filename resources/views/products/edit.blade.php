@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'Edit Product'])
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
                                <h5 class="card-title">@lang('lang.Edit Product')</h5>
                                <p class="card-title-desc">.</p>
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#basicInfo" role="tab">
                                            @lang('lang.Basic Info')
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#prices" role="tab">
                                            @lang('lang.Prices')
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#images" role="tab">
                                            @lang('lang.Images')
                                        </a>
                                    </li>
                                </ul>

                                <form enctype="multipart/form-data" id="productEditForm"
                                    action="{{ route('products.update', $product->id) }}" method="post">
                                    @csrf
                                    @method('PUT')

                                    <div class="tab-content pt-3">
                                        <!-- Basic Info Tab -->
                                        <div class="tab-pane active" id="basicInfo" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label for="bannerImage" class="form-label">@lang('lang.Image')</label>
                                                    <input type="file" class="form-control" id="bannerImage"
                                                        name="image" onchange="previewImage(event)">
                                                    <img id="imagePreview" alt="Main Image Preview"
                                                        class="img-thumbnail mt-2" src="{{ $product->main_image }}"
                                                        style="{{ $product->main_image ? '' : 'display: none;' }}"
                                                        width="100">
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="name_en"
                                                            placeholder="Product Name (EN)" name="name_en"
                                                            value="{{ $product->getTranslation('name', 'en') }}" required>
                                                        <label for="name_en">@lang('lang.Name (EN)')</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="name_ar"
                                                            placeholder="Product Name (AR)" name="name_ar"
                                                            value="{{ $product->getTranslation('name', 'ar') }}" required>
                                                        <label for="name_ar">@lang('lang.Name (AR)')</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-floating mb-3">
                                                        <textarea class="form-control" id="description_en" placeholder="Product Description (EN)" name="description_en"
                                                            rows="4" required>{{ $product->getTranslation('description', 'en') }}</textarea>
                                                        <label for="description_en">@lang('lang.Description (EN)')</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-floating mb-3">
                                                        <textarea class="form-control" id="description_ar" placeholder="Product Description (AR)" name="description_ar"
                                                            rows="4" required>{{ $product->getTranslation('description', 'ar') }}</textarea>
                                                        <label for="description_ar">@lang('lang.Description (AR)')</label>
                                                    </div>
                                                </div>

                                                {{-- <div class="col-md-6">
                                                    <label for="category" class="form-label">@lang('lang.Category')</label>
                                                    <select class="form-control" id="category" name="category_id" required>
                                                        @foreach ($categories as $category)
                                                            <option value="{{ $category->id }}"
                                                                {{ $category->id == $product->category_id ? 'selected' : '' }}>
                                                                {{ $category->title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div> --}}
                                                <div class="col-md-6">
                                                    <label for="brand" class="form-label">@lang('lang.Brand')</label>
                                                    <select class="form-control" id="brand" name="brand_id" required>

                                                        @if (auth()->user()->hasRole('service owner'))
                                                           <option value="{{auth()->user()->brand_id }}">{{ optional(auth()->user()->brand)->title }}</option>
                                                        @else
                                                         @foreach ($brands as $brand)
                                                             <option value="{{ $brand->id }}"   {{ $brand->id == $product->brand_id ? 'selected' : '' }}>{{ $brand->title }}</option>
                                                         @endforeach

                                                        @endif

                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Prices Tab -->
                                        <div class="tab-pane" id="prices" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label for="quantity" class="form-label">@lang('lang.Quantity')</label>
                                                    <input type="number" class="form-control" id="quantity"
                                                        placeholder="Quantity" name="qty"
                                                        value="{{ $product->qty }}" required>
                                                </div>
                                                {{-- <div class="col-md-6">
                                                    <label for="oldPrice" class="form-label">@lang('lang.Old Price')</label>
                                                    <input type="number" class="form-control" id="oldPrice"
                                                        placeholder="Old Price" name="old_price"
                                                        value="{{ $product->old_price }}" required>
                                                </div> --}}
                                                <div class="col-md-6">
                                                    <label for="price" class="form-label">@lang('lang.Price')</label>
                                                    <input type="number" class="form-control" id="price"
                                                        placeholder="Price" name="price" value="{{ $product->price }}"
                                                        required>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Images Tab -->
                                        <div class="tab-pane" id="images" role="tabpanel">
                                            <div class="form-group">
                                                <label for="salonImages">@lang('lang.Upload Images')</label>
                                                <div class="dropzone" id="salonImageDropzone">
                                                    <div class="dz-message needsclick text-center">
                                                        <i class="display-4 text-muted mdi mdi-cloud-upload-outline"></i>
                                                        <h4>Drop files here or click to upload</h4>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" id="uploadedImages" name="uploaded_images"
                                                value="[]">
                                            <div id="uploadedImagesPreview" class="mt-4">


                                            </div>
                                        </div>

                                        <!-- Submit and Cancel buttons -->
                                        <div class="mt-4">
                                            <button type="submit"
                                                class="btn btn-primary w-md">@lang('lang.Save')</button>
                                            <a href="{{ route('products.index') }}"
                                                class="btn btn-secondary w-md">@lang('lang.Cancel')</a>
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
@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        let uploadedImagePaths = JSON.parse(document.getElementById('uploadedImages').value) ||
        []; // Initialize with existing uploaded images

        const salonImageDropzone = new Dropzone("#salonImageDropzone", {
            url: "{{ route('products.uploadImages') }}",
            paramName: "images",
            maxFilesize: 2, // Max file size in MB
            acceptedFiles: "image/*",
            uploadMultiple: true,
            addRemoveLinks: true,
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            init: function() {

                uploadedImagePaths.forEach(function(path) {

                    const mockFile = {
                        name: path.split('/').pop(),
                        size: 1234,
                        url: path
                    };
                    this.emit("addedfile", mockFile);
                    this.emit("thumbnail", mockFile, path);
                    this.emit("complete", mockFile);
                });

                this.on("success", function(file, response) {

                    response.paths.forEach(function(newPath) {
                        if (!uploadedImagePaths.includes(newPath)) {
                            uploadedImagePaths.push(newPath);
                        }
                    });


                    document.getElementById('uploadedImages').value = JSON.stringify(
                        uploadedImagePaths);
                });

                this.on("error", function(file, errorMessage) {
                    console.error("Upload failed:", errorMessage);
                });
            }
        });
    </script>

    <!-- Optional CSS for better Dropzone styling -->
    <style>
        .dz-success-mark,
        .dz-error-mark {
            display: none;
        }

        .dropzone {
            border: 2px dashed #007bff;
            padding: 20px;
            border-radius: 10px;
            background: #f9f9f9;
        }

        #salonImageDropzone {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        #salonImageDropzone .dz-preview {
            width: 100px;
            height: 100px;
            margin: 10px;
        }

        #salonImageDropzone .dz-preview .dz-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
        }

        .dz-details {
            display: none;
        }
    </style>
@endpush
