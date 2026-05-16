@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.Booking Details')])
    @include('partials.head-css')
    <style>
        /* عام */
        .info-card {
            background-color: #f9f9f9;
            border-radius: 12px;
            padding: 15px;
            border-left: 4px solid #0d6efd;
            transition: 0.3s;
        }
        .info-card:hover {
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }
        .section-title {
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        .section-title i {
            color: #0d6efd;
            margin-right: 8px;
        }
        .badge-status {
            font-size: 0.85rem;
            padding: 0.35em 0.65em;
        }
        .extra-section {
            border-left: 4px solid #6c757d;
            padding-left: 10px;
            margin-bottom: 15px;
        }
        .extra-card {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 12px;
            transition: 0.3s;
        }
        .extra-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .extra-card strong {
            font-weight: 600;
        }
        .file-btn {
            font-size: 0.95rem;
        }
    </style>
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            {{-- عنوان الصفحة --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="fa fa-info-circle"></i> @lang('lang.Booking Details')</h4>
                <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">
                    ← @lang('lang.Back')
                </a>
            </div>

            {{-- معلومات الحجز الأساسية --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="section-title"><i class="fa fa-user"></i> @lang('lang.Basic Information')</h5>
                    <div class="row">
                        @php
                            $basicFields = [
                                'Booking ID' => $booking->id,
                                'Category' => optional($booking->Category)->title ?? 'N/A',
                                'Name' => $booking->name ??$booking->user->fullname,
                                'Phone' => $booking->phone ?? $booking->user->phone,
                                'Created At' => $booking->created_at,
                            ];
                        @endphp

                        @foreach($basicFields as $label => $value)
                            <div class="col-md-6 mb-3">
                                <div class="info-card">
                                    <strong>@lang("lang.$label")</strong>
                                    <div>
                                        @if($label === 'Status')
                                            <span class="badge badge-status {{ $booking->status ? 'badge-success' : 'badge-warning' }}">
                                                {{ $value }}
                                            </span>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
            </div>
            

            {{-- البيانات الإضافية --}}
            @php
                $extra = $booking->extra_data['extra_data'] ?? [];
            @endphp
            @if(!empty($extra))
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="section-title"><i class="fa fa-plus-circle"></i> @lang('lang.Extra Booking Details')</h5>

                        <div class="row">
                            @foreach($extra as $key => $value)
                                @if(!is_array($value))
                                    @php
                                        switch ($key) {
                                            case 'country_id':
                                                $label = __('lang.Country');
                                                $displayValue = \App\Models\Country::find($value)->name ?? '-';
                                                break;
                                            case 'city_id':
                                                $label = __('lang.City');
                                                $displayValue = \App\Models\City::find($value)->name ?? '-';
                                                break;
                                            case 'course_id':
                                                $label = __('lang.Course');
                                                $displayValue = \App\Models\Course::find($value)->title ?? '-';
                                                break;
                                            case 'institutes_id':
                                                $label = __('lang.institute');
                                                $displayValue = \App\Models\Institute::find($value)->name ?? '-';
                                                break;
                                            default:
                                                $label = ucfirst(str_replace('_',' ', $key));
                                                $displayValue = $value;
                                        }
                                    @endphp
                                    <div class="col-md-6 mb-3">
                                        <div class="extra-card">
                                            <strong>{{ $label }}</strong><br>
                                            {{ $displayValue }}
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        {{-- الأقسام الفرعية --}}
                        @foreach(['housings' => 'Housing', 'airport_pickups' => 'Airport Pickup', 'insurances' => 'Insurance'] as $field => $title)
                            @if(isset($extra[$field]))
                                <hr>
                                <h6 class="extra-section">@lang("lang.$title")</h6>
                                @foreach($extra[$field] as $item)
                                    <div class="extra-card">
                                        <strong>{{ $item['title'] ?? '-' }}</strong><br>
                                        {{ $item['description'] ?? '-' }}<br>
                                        <strong>@lang('lang.Price'):</strong> {{ $item['price'] ?? '-' }}
                                    </div>
                                @endforeach
                            @endif
                        @endforeach

                        {{-- الإجماليات --}}
                        @if(isset($extra['total']))
                            <hr>
                            <div class="alert alert-success">
                                <strong>@lang('lang.Total'):</strong> {{ $extra['total'] }} <br>
                                <small>
                                    @lang('lang.Courses'): {{ $extra['total_courses'] ?? 0 }} |
                                    @lang('lang.Housing'): {{ $extra['total_housings'] ?? 0 }} |
                                    @lang('lang.Airport'): {{ $extra['total_airport_pickups'] ?? 0 }} |
                                    @lang('lang.Insurance'): {{ $extra['total_insurances'] ?? 0 }}
                                </small>
                            </div>
                        @endif

                        {{-- الملف المرفق --}}
                        @php
                            $fileUrl = $booking->getFirstMediaUrl('booking_file');
                        @endphp
                        @if($fileUrl)
                            <h5 class="section-title"><i class="fa fa-paperclip"></i> @lang('lang.Attached File')</h5>
                            <a href="{{ $fileUrl }}" target="_blank" class="btn btn-outline-primary file-btn mb-3">
                                📎 @lang('lang.View / Download File')
                            </a>
                        @endif

                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
