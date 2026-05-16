@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.Edit Course')])
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="mb-4">@lang('lang.Edit Course')</h4>

                            <form method="POST"
                                  action="{{ route('short-courses.update', $course->id) }}"
                                  enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                {{-- Arabic title --}}
                                <div class="form-group mb-3">
                                    <label>@lang('lang.Title (Arabic)')</label>
                                    <input type="text"
                                           name="title[ar]"
                                           class="form-control"
                                           value="{{ $course->getTranslation('title','ar') }}"
                                           required>
                                </div>

                                {{-- English title --}}
                                <div class="form-group mb-3">
                                    <label>@lang('lang.Title (English)')</label>
                                    <input type="text"
                                           name="title[en]"
                                           class="form-control"
                                           value="{{ $course->getTranslation('title','en') }}">
                                </div>

                                {{-- Price --}}
                                <div class="form-group mb-3">
                                    <label>@lang('lang.price')</label>
                                    <input type="number"
                                           name="price"
                                           class="form-control"
                                           value="{{ $course->price }}" required>
                                </div>

                                {{-- Image preview --}}
                                <div class="form-group mb-3">
                                    <label>@lang('lang.Image')</label><br>

                                    <img id="image-preview"
                                         src="{{ $course->image }}"
                                         class="img-thumbnail mb-2"
                                         style="max-width: 200px;">

                                    <input type="file"
                                           name="image"
                                           class="form-control"
                                           onchange="previewImage(event)">
                                </div>

                                <button class="btn btn-success">
                                    @lang('lang.Save')
                                </button>

                                <a href="{{ route('courses.index') }}"
                                   class="btn btn-secondary">
                                    @lang('lang.Cancel')
                                </a>

                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

{{-- JS preview --}}
@push('scripts')
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            document.getElementById('image-preview').src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endpush
