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

                                <h4 class="mb-4">@lang('lang.Add Course')</h4>

                                <div class="card">
                                    <div class="card-body">
                                        <form method="POST" action="{{ route('short-courses.store') }}"
                                            enctype="multipart/form-data">
                                            @csrf

                                            <div class="form-group mb-3">
                                                <label>@lang('lang.Title (Arabic)')</label>
                                                <input type="text" name="title[ar]" class="form-control" required>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label>@lang('lang.Title (English)')</label>
                                                <input type="text" name="title[en]" class="form-control">
                                            </div>

                                            <div class="form-group mb-3">
                                                <label>@lang('lang.price')</label>
                                                <input type="number" name="price" class="form-control" required>
                                            </div>

                                            <input type="hidden" value="1" name="type">


                                            <div class="form-group mb-3">
                                                <label>@lang('lang.Image')</label>
                                                <input type="file" name="image" class="form-control">
                                            </div>

                                            <button class="btn btn-success">
                                                @lang('lang.Save')
                                            </button>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
