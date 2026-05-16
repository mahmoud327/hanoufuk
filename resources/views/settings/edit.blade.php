@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.settings')])
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            @php
                $isRtl = app()->getLocale() == 'ar';
            @endphp

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body"
                             dir="{{ $isRtl ? 'rtl' : 'ltr' }}"
                             class="{{ $isRtl ? 'text-right' : 'text-left' }}">

                            <form method="POST" action="{{ route('settings.update') }}">
                                @csrf
                                @method('PUT')

                                {{-- ================= Social Links ================= --}}
                                <h4 class="mb-3">{{ __('lang.social_links') }}</h4>

                                {{-- Facebook --}}
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>{{ __('lang.facebook') }} ({{ __('lang.arabic') }})</label>
                                        <input type="text"
                                               class="form-control"
                                               dir="rtl"
                                               name="settings[facebook_link][ar]"
                                               value="{{ $settings['facebook_link']->getTranslation('value','ar') }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label>{{ __('lang.facebook') }} ({{ __('lang.english') }})</label>
                                        <input type="text"
                                               class="form-control"
                                               dir="ltr"
                                               name="settings[facebook_link][en]"
                                               value="{{ $settings['facebook_link']->getTranslation('value','en') }}">
                                    </div>
                                </div>

                                <hr>

                                {{-- Instagram --}}
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>{{ __('lang.instagram') }} ({{ __('lang.arabic') }})</label>
                                        <input type="text"
                                               class="form-control"
                                               dir="rtl"
                                               name="settings[instagram_link][ar]"
                                               value="{{ $settings['instagram_link']->getTranslation('value','ar') }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label>{{ __('lang.instagram') }} ({{ __('lang.english') }})</label>
                                        <input type="text"
                                               class="form-control"
                                               dir="ltr"
                                               name="settings[instagram_link][en]"
                                               value="{{ $settings['instagram_link']->getTranslation('value','en') }}">
                                    </div>
                                </div>

                                <hr>

                                {{-- WhatsApp --}}
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>{{ __('lang.whatsapp') }} ({{ __('lang.arabic') }})</label>
                                        <input type="text"
                                               class="form-control"
                                               dir="rtl"
                                               name="settings[whatsapp_number][ar]"
                                               value="{{ $settings['whatsapp_number']->getTranslation('value','ar') }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label>{{ __('lang.whatsapp') }} ({{ __('lang.english') }})</label>
                                        <input type="text"
                                               class="form-control"
                                               dir="ltr"
                                               name="settings[whatsapp_number][en]"
                                               value="{{ $settings['whatsapp_number']->getTranslation('value','en') }}">
                                    </div>
                                </div>

                                {{-- ================= Pages Content ================= --}}
                                <hr>
                                <h4 class="mb-3">{{ __('lang.pages_content') }}</h4>

                                {{-- Terms --}}
                                <div class="form-group">
                                    <label>{{ __('lang.terms') }} ({{ __('lang.arabic') }})</label>
                                    <textarea class="form-control"
                                              dir="rtl"
                                              rows="5"
                                              name="settings[terms][ar]">{{ $settings['terms']->getTranslation('value','ar') }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>{{ __('lang.terms') }} ({{ __('lang.english') }})</label>
                                    <textarea class="form-control"
                                              dir="ltr"
                                              rows="5"
                                              name="settings[terms][en]">{{ $settings['terms']->getTranslation('value','en') }}</textarea>
                                </div>

                                <hr>

                                {{-- About Us --}}
                                <div class="form-group">
                                    <label>{{ __('lang.about_us') }} ({{ __('lang.arabic') }})</label>
                                    <textarea class="form-control"
                                              dir="rtl"
                                              rows="5"
                                              name="settings[about_us][ar]">{{ $settings['about_us']->getTranslation('value','ar') }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>{{ __('lang.about_us') }} ({{ __('lang.english') }})</label>
                                    <textarea class="form-control"
                                              dir="ltr"
                                              rows="5"
                                              name="settings[about_us][en]">{{ $settings['about_us']->getTranslation('value','en') }}</textarea>
                                </div>

                                <hr>

                                {{-- Privacy --}}
                                <div class="form-group">
                                    <label>{{ __('lang.privacy') }} ({{ __('lang.arabic') }})</label>
                                    <textarea class="form-control"
                                              dir="rtl"
                                              rows="5"
                                              name="settings[privacy][ar]">{{ $settings['privacy']->getTranslation('value','ar') }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>{{ __('lang.privacy') }} ({{ __('lang.english') }})</label>
                                    <textarea class="form-control"
                                              dir="ltr"
                                              rows="5"
                                              name="settings[privacy][en]">{{ $settings['privacy']->getTranslation('value','en') }}</textarea>
                                </div>

                                {{-- Submit --}}
                                <button type="submit" class="btn btn-success mt-3">
                                    {{ __('lang.save') }}
                                </button>

                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @include('partials.footer')
</div>
@endsection
