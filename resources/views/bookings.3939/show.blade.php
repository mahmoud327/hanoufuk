@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.Booking Details')])
    @include('partials.head-css')
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">@lang('lang.Booking Details')</h4>
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
                    ← @lang('lang.Back')
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">

                    {{-- BASIC INFO --}}
                    <h5 class="mb-3 text-primary">@lang('lang.Basic Information')</h5>
                    <table class="table table-bordered mb-4">
                        <tr>
                            <th width="30%">@lang('lang.Booking ID')</th>
                            <td>{{ $booking->id }}</td>
                        </tr>
                        <tr>
                            <th>@lang('lang.Category')</th>
                            <td>{{ $booking->category_id ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>@lang('lang.Name')</th>
                            <td>{{ $booking->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>@lang('lang.Phone')</th>
                            <td>{{ $booking->phone ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>@lang('lang.Email')</th>
                            <td>{{ $booking->email ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>@lang('lang.Status')</th>
                            <td>
                                <span class="badge {{ $booking->status ? 'badge-success' : 'badge-warning' }}">
                                    {{ $booking->status ? __('lang.Active') : __('lang.Pending') }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>@lang('lang.Created At')</th>
                            <td>{{ $booking->created_at }}</td>
                        </tr>
                    </table>

                    {{-- EXTRA DATA --}}
                    <h5 class="mb-3 text-primary">@lang('lang.Extra Booking Details')</h5>

                    @php
                        $extra = $booking->extra_data['extra_data'] ?? [];
                    @endphp

                    @if(!empty($extra))

                        {{-- GENERAL EXTRA DATA --}}
                        <div class="row">
                            @foreach($extra as $key => $value)
                                @if(!is_array($value))
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3 bg-light">
                                            <strong class="text-muted d-block mb-1">
                                                {{ ucfirst(str_replace('_',' ', $key)) }}
                                            </strong>
                                            <span>{{ $value }}</span>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        {{-- COURSES --}}
                        @if(isset($extra['courses']))
                            <hr>
                            <h6 class="text-secondary mb-3">@lang('lang.Courses')</h6>

                            @foreach($extra['courses'] as $course)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="mb-2">{{ $course['title'] ?? '-' }}</h6>
                                        <div class="row">
                                            <div class="col-md-4"><strong>Price:</strong> {{ $course['price'] ?? '-' }}</div>
                                            <div class="col-md-4"><strong>Duration:</strong> {{ $course['duration_weeks'] ?? '-' }} weeks</div>
                                            <div class="col-md-4"><strong>Description:</strong> {{ $course['description'] ?? '-' }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        {{-- HOUSINGS --}}
                        @if(isset($extra['housings']))
                            <hr>
                            <h6 class="text-secondary mb-3">@lang('lang.Housing')</h6>

                            @foreach($extra['housings'] as $housing)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6>{{ $housing['title'] ?? '-' }}</h6>
                                        <p class="mb-1">{{ $housing['description'] ?? '-' }}</p>
                                        <strong>Price:</strong> {{ $housing['price'] ?? '-' }}
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        {{-- AIRPORT PICKUPS --}}
                        @if(isset($extra['airport_pickups']))
                            <hr>
                            <h6 class="text-secondary mb-3">@lang('lang.Airport Pickup')</h6>

                            @foreach($extra['airport_pickups'] as $pickup)
                                <div class="border rounded p-3 mb-2">
                                    <strong>{{ $pickup['title'] ?? '-' }}</strong><br>
                                    {{ $pickup['description'] ?? '-' }}<br>
                                    <strong>Price:</strong> {{ $pickup['price'] ?? '-' }}
                                </div>
                            @endforeach
                        @endif

                        {{-- INSURANCES --}}
                        @if(isset($extra['insurances']))
                            <hr>
                            <h6 class="text-secondary mb-3">@lang('lang.Insurance')</h6>

                            @foreach($extra['insurances'] as $insurance)
                                <div class="border rounded p-3 mb-2">
                                    <strong>{{ $insurance['title'] ?? '-' }}</strong><br>
                                    {{ $insurance['description'] ?? '-' }}<br>
                                    <strong>Price:</strong> {{ $insurance['price'] ?? '-' }}
                                </div>
                            @endforeach
                        @endif

                        {{-- TOTALS --}}
                        @if(isset($extra['total']))
                            <hr>
                            <div class="alert alert-success">
                                <strong>Total:</strong> {{ $extra['total'] }} <br>
                                <small>
                                    Courses: {{ $extra['total_courses'] ?? 0 }} |
                                    Housing: {{ $extra['total_housings'] ?? 0 }} |
                                    Airport: {{ $extra['total_airport_pickups'] ?? 0 }} |
                                    Insurance: {{ $extra['total_insurances'] ?? 0 }}
                                </small>
                            </div>
                        @endif

                    @else
                        <div class="alert alert-warning">
                            @lang('lang.No extra booking data found')
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
