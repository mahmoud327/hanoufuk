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


                                <form action="{{ route('salon-services.store') }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="services" class="form-label">@lang('lang.Service')</label>
                                        <select class="form-control" id="services" name="service_id">
                                            @foreach ($services as $services)
                                                <option value="{{ $services->id }}">{{ $services->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="from_time" class="form-label">@lang('lang.price')</label>
                                            <input type="number" class="form-control" id="from_time" name="price"
                                                required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="from_time" class="form-label">@lang('lang.Type')</label>
                                            <input type="text" class="form-control" id="from_time" name="type"
                                                required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="to_time" class="form-label">@lang('lang.Duraion') @lang('lang.Mintues')
                                            </label>
                                            <input type="text" class="form-control" id="to_time" name="duration"
                                                required>
                                        </div>
                                        <div class="row mb-3">
                                            <label class="form-label">@lang('lang.Service Hours')</label>

                                            @php
                                                $workingHours = auth()->user()->salon->availableTimes ?? collect();
                                            @endphp

                                            @if ($workingHours->isEmpty())
                                                <div class="alert alert-warning" role="alert">
                                                    🚨 يرجى إضافة مواعيد العمل للصالون أولًا قبل إدخال أي خدمات.
                                                </div>
                                            @else
                                                @foreach (['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                                    @php
                                                        $workingHour = $workingHours->firstWhere('day', $day); // جلب بيانات اليوم المحدد
                                                    @endphp
                                                    <div class="col-md-4">
                                                        <label class="form-label">{{ __($day) }}</label>

                                                        <!-- إدخال وقت بداية الخدمة -->
                                                        <input type="time" class="form-control"
                                                            name="service_hours[{{ strtolower($day) }}][from]"
                                                            value="{{ optional($workingHour)->from_time ?? '' }}"
                                                            min="{{ optional($workingHour)->from_time ?? '00:00' }}"
                                                            max="{{ optional($workingHour)->to_time ?? '23:59' }}">

                                                        <!-- إدخال وقت نهاية الخدمة -->
                                                        <input type="time" class="form-control mt-1"
                                                            name="service_hours[{{ strtolower($day) }}][to]"
                                                            value="{{ optional($workingHour)->to_time ?? '' }}"
                                                            min="{{ optional($workingHour)->from_time ?? '00:00' }}"
                                                            max="{{ optional($workingHour)->to_time ?? '23:59' }}">

                                                        <br>

                                                        <!-- زر تشغيل/إيقاف الخدمة -->
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input"
                                                                name="service_hours[{{ strtolower($day) }}][on_off]"
                                                                value="1"
                                                                {{ optional($workingHour)->is_closed ? 'checked' : '' }}>
                                                            <label class="form-check-label">@lang('lang.On/Off')</label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif



                                            {{-- @foreach (['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                                <div class="col-md-4">
                                                    <label class="form-label">{{ __($day) }}</label>
                                                    <input type="time" class="form-control" name="service_hours[{{ strtolower($day) }}][from]" placeholder="From">
                                                    <input type="time" class="form-control mt-1" name="service_hours[{{ strtolower($day) }}][to]" placeholder="To">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" name="service_hours[{{ strtolower($day) }}][on_off]" value="1">
                                                        <label class="form-check-label">@lang('lang.On/Off')</label>
                                                    </div>
                                                </div>
                                            @endforeach --}}
                                        </div>


                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">@lang('lang.Close')</button>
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

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <style>
        .dz-details {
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
        }

        #salonImageDropzone .dz-preview .dz-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
@endpush
