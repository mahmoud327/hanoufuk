<!-- Category Modal -->
@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'home'])
    @include('partials.head-css')
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
@endsection


@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('available-times.store') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        @foreach(['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'] as $day)
                                            @php
                                                $workingHour = $workingHours->where('day', $day)->first();
                                            @endphp
                                            <div class="col-md-4">
                                                <label class="form-label">{{ __($day) }}</label>
                                                <input type="time" class="form-control"
                                                name="working_hours[{{ strtolower($day) }}][from]"
                                                value="{{ $workingHour ? $workingHour->from_time : '' }}">

                                            <input type="time" class="form-control mt-1"
                                                name="working_hours[{{ strtolower($day) }}][to]"
                                                value="{{ $workingHour ? $workingHour->to_time : '' }}">
                                                <br>

                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" name="working_hours[{{ strtolower($day) }}][is_closed]"
                                                        value="1" {{ $workingHour && $workingHour->is_closed ? 'checked' : '' }}>
                                                    <label class="form-check-label">@lang('lang.On/Off')</label>
                                                </div>
                                                <br>

                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="modal-footer mt-3">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.Close')</button>
                                        <button type="submit" class="btn btn-primary">@lang('lang.Save')</button>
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
