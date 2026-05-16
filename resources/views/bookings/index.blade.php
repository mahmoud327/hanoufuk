@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.Bookings')])
    @include('partials.head-css')

    <style>
        .select-wrapper {
            position: relative;
        }
        .select-wrapper .dots {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: #6c757d;
        }
        
        .dropdown-menu {
    max-height: none !important; /* يسمح للـ dropdown بأن يكون طويل بدون scroll */
    overflow: visible !important; /* يمنع scrollbar */
}
    </style>
@endsection

@php
    // الحالات بدون تكرار
    $uniqueStatuses = collect(config('booking.statuses'))->unique();
@endphp

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-1"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-1"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif


            <h4 class="mb-4">@lang('lang.Bookings')</h4>

            {{-- Filters --}}
                    <form method="GET" class="row g-3 mb-4">
    <div class="col-md-2">
        <label>@lang('lang.Status')</label>
        <select name="status" class="form-control">
            <option value="">@lang('lang.All')</option>
            @foreach ($uniqueStatuses as $key => $name)
                <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                    @lang('lang.' . $name)
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <label>@lang('lang.Category')</label>
        <select name="category_id" class="form-control">
            <option value="">@lang('lang.All')</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <label>@lang('lang.User')</label>
        <select name="user_id" class="form-control">
            <option value="">@lang('lang.All')</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->fullname }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <label>@lang('lang.From Date')</label>
        <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control">
    </div>

    <div class="col-md-2">
        <label>@lang('lang.To Date')</label>
        <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">
    </div>

    <div class="col-md-2 d-flex align-items-end gap-2">
        <button type="submit" class="btn btn-primary w-100">@lang('lang.Filter')</button>
        <a href="{{ route('bookings.index') }}" class="btn btn-secondary w-100">
            @lang('lang.Reset')
        </a>
    </div>
</form>


            <p class="mb-3">@lang('lang.Total Bookings'): {{ $bookingsCount }}</p>

            {{-- Tabs --}}
            <ul class="nav nav-tabs mb-3">
                <li class="nav-item">
                    <a class="nav-link {{ request('status_name') ? '' : 'active' }}"
                       href="{{ route('bookings.index') }}">
                        @lang('lang.All')
                    </a>
                </li>

                @foreach ($uniqueStatuses as $statusName)
                    <li class="nav-item">
                        <a class="nav-link {{ request('status_name') == $statusName ? 'active' : '' }}"
                           href="{{ route('bookings.index', ['status_name' => $statusName]) }}">
                            @lang('lang.' . $statusName)
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                   <th>#</th> {{-- الرقم التسلسلي --}}

                                <th>@lang('lang.name')</th>
                                <th>@lang('lang.phone')</th>
                                <th>@lang('lang.Booking ID')</th>
                                <th>@lang('lang.email')</th>
                                <th>@lang('lang.category')</th>
                                <th>@lang('lang.User')</th>
                                <th>@lang('lang.Status')</th>
                                <th>@lang('lang.booking_date')</th>
                                <th>@lang('lang.Actions')</th>
                            </tr>
                        </thead>

                        <tbody>
                          @foreach ($bookings as $index => $booking)
                            <tr>
                                  <td>{{ ($bookings->currentPage() - 1) * $bookings->perPage() + $index + 1 }}</td>

                                <td>{{ $booking->name ??$booking->user->fullname }}</td>
                       <td dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"
                                class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                            
                                @php
                                    $phone = $booking->phone ?? $booking->user->phone;
                                    $whatsappPhone = preg_replace('/[^0-9]/', '', $phone);
                                    $isRtl = app()->getLocale() == 'ar';
                                @endphp
                            
                                <span class="d-inline-block">
                                    {{ $phone }}
                                </span>
                            
                                <a href="https://wa.me/{{ $whatsappPhone }}"
                                   target="_blank"
                                   title="تواصل عبر واتساب"
                                   class="{{ $isRtl ? 'mr-2' : 'ml-2' }} text-success">
                                    <i class="fab fa-whatsapp fa-lg"></i>
                                </a>
                            
                            </td>

                                <td>{{ $booking->id }}</td>
                                <td>{{ $booking->email }}</td>
                                    <td>
                                        {{ $booking->category_id == 0 || !$booking->category ? 'دورات قصيرة' : optional($booking->category)->title }}
                                    </td>
                                <td>{{ optional($booking->user)->fullname }}</td>

                                {{-- Status Dropdown --}}
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary w-100 d-flex justify-content-between align-items-center"
                                                data-bs-toggle="dropdown">
                                            @lang('lang.' . (config('booking.statuses')[$booking->status] ?? '—'))
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                    
                                        <div class="dropdown-menu w-100">
                                            @foreach (config('booking.statuses') as $statusKey => $statusName)
                                                <form action="{{ route('bookings.change-status', $booking->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <button class="dropdown-item" type="submit" name="status" value="{{ $statusKey }}">
                                                        @lang('lang.' . $statusName)
                                                        @if($booking->status == $statusKey)
                                                            <i class="fas fa-check text-success ms-1"></i>
                                                        @endif
                                                    </button>
                                                </form>
                                            @endforeach
                                        </div>
                                    </div>


                                </td>

                                <td>{{ $booking->created_at->format('Y-m-d') }}</td>

                                {{-- Actions --}}
                                <td class="d-flex gap-1">
                                    <a href="{{ route('bookings.show', $booking->id) }}"
                                       class="btn btn-primary btn-sm d-flex align-items-center justify-content-center">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <button class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteBookingModal{{ $booking->id }}">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>

                                    @include('bookings.delete_modal', ['booking' => $booking])
                                </td>
                            </tr>
                        @endforeach
                        

                        </tbody>
                    </table>
                    
                    

                </div>
                   <div class="mt-3" style="margin-left:10px;margin-right: 15px">
                        {{ $bookings->links() }}
                    </div>
               
            </div>
            

        </div>
    </div>
</div>
@endsection



