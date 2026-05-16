@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'Profile Update'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" rel="stylesheet">
    @include('partials.head-css')
@endsection


@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">@lang('lang.Update Profile')</h5>
                                <p class="card-title-desc">@lang('lang.Edit your personal information')</p>

                                <form enctype="multipart/form-data" id="profileForm" action="{{ route('update-profile') }}"
                                    method="post">
                                    @csrf


                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingFirstnameInput"
                                                    placeholder="Enter Your Name" name="name"
                                                    value="{{ auth()->user()->name ?? '' }}" required>
                                                <label for="floatingFirstnameInput">@lang('lang.name')</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="email" class="form-control" id="floatingEmailInput"
                                                    placeholder="Enter Email address" name="email"
                                                    value="{{ auth()->user()->phone }}" required>
                                                <label for="floatingEmailInput">@lang('lang.phone')</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="password" class="form-control" id="floatingPasswordInput"
                                                    placeholder="Enter Password" name="password">
                                                <label for="floatingPasswordInput">@lang('lang.New Password (leave blank if not changing)')</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <button type="submit" class="btn btn-primary w-md">@lang('lang.Update Profile')</button>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


@endpush
