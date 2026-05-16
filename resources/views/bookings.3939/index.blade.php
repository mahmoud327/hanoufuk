@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.Bookings')])
    @include('partials.head-css')
@endsection
@php
    // نجيب الحالات بدون تكرار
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
                <h4 class="mb-4">@lang('lang.Bookings')</h4>

                <div class="row">
                    <ul class="nav nav-tabs mb-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request('status') === null ? 'active' : '' }}"
                                href="{{ route('bookings.index') }}">
                                @lang('lang.All')
                            </a>
                        </li>

                        @foreach ($uniqueStatuses as $statusKey => $statusName)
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
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>@lang('lang.name')</th>
                                        <th>@lang('lang.phone')</th>
                                        <th>@lang('lang.email')</th>
                                        <th>@lang('lang.category')</th>
                                        <th>@lang('lang.Status')</th>
                                        <th>@lang('lang.Actions')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bookings as $booking)
                                        <tr>
                                            <td>{{ $booking->name ?? '—' }}</td>
                                            <td>{{ $booking->phone ?? '—' }}</td>
                                            <td>{{ $booking->email ?? '—' }}</td>
                                            <td>{{ optional($booking->category)->title }}</td>

                                            <td>
                                                <span class="badge badge-{{ $booking->status_badge }}">
                                                    {{ $booking->status_text }}
                                                </span>
                                            </td>

                                            <td class="d-flex gap-1">
                                                <a href="{{ route('bookings.show', $booking->id) }}"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#deleteBookingModal{{ $booking->id }}">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                                @include('bookings.delete_modal', ['booking' => $booking])


                                                {{-- CHANGE STATUS --}}
                                                <form action="{{ route('bookings.change-status', $booking->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <select name="status_name" class="form-control">
                                                        <option value="">@lang('lang.Change Status')</option>

                                                        @foreach ($uniqueStatuses as $statusName)
                                                            <option value="{{ $statusName }}">
                                                                @lang('lang.' . $statusName)
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
