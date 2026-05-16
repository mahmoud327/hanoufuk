@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'Edit Salon'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" rel="stylesheet">
@endsection
<style>
    .day-card {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 15px;
        background-color: #f9f9f9;
        margin-bottom: 20px;
    }

    .day-title {
        font-weight: bold;
        font-size: 16px;
        color: #343a40;
        margin-bottom: 10px;
        border-bottom: 1px solid #ccc;
        padding-bottom: 5px;
    }

    .form-check-label {
        font-weight: 500;
        margin-left: 5px;
    }
</style>

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">


                                <form action="{{ route('salon-services.update', $salonService->id) }}" method="post"
                                    enctype="multipart/form-data">
                                    @method('put')
                                    @csrf
                                    <div class="mb-3">
                                        <label for="services" class="form-label">@lang('lang.Service')</label>
                                        <select class="form-control" id="services" name="service_id">
                                            @foreach ($services as $service)
                                                <option
                                                    {{ $service->id == $salonService->sub_service_id ? 'selected' : '' }}
                                                    value="{{ $service->id }}">{{ $service->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="from_time" class="form-label">@lang('lang.price')</label>
                                            <input type="number" class="form-control" id="from_time" name="price"
                                                value="{{ $salonService->price }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="from_time" class="form-label">@lang('lang.Type')</label>
                                            <input type="text" class="form-control" id="from_time"
                                                value="{{ $salonService->type }}" name="type" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="to_time" class="form-label">@lang('lang.Duraion') @lang('lang.Mintues')
                                            </label>
                                            <input type="text" class="form-control" id="to_time"
                                                value="{{ $salonService->duration }}" name="duration" required>
                                        </div>
                                        <div class="row mb-3">
                                            <label class="form-label">@lang('lang.Service Hours')</label>
                                            @php
                                                use Carbon\Carbon;

                                                $workingHours = auth()->user()->salon->availableTimes ?? collect();

                                                function generateTimeOptions($start, $end, $selected = null)
                                                {
                                                    $start = Carbon::createFromTimeString($start);
                                                    $end = Carbon::createFromTimeString($end);
                                                    $options = [];
                                                    while ($start < $end) {
                                                        $time = $start->format('H:i');
                                                        $options[$time] = $time;
                                                        $start->addMinutes(15);
                                                    }

                                                    // إضافة القيمة المحددة حتى لو خارج الوقت
                                                    if ($selected && !array_key_exists($selected, $options)) {
                                                        $options = [$selected => "$selected "] + $options;
                                                    }

                                                    $html = '';
                                                    foreach ($options as $val => $label) {
                                                        $isSelected = $val === $selected ? 'selected' : '';
                                                        $html .= "<option value=\"$val\" $isSelected>$label</option>";
                                                    }
                                                    return $html;
                                                }
                                            @endphp

                                            @foreach (['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                                @php
                                                    $workingHour = $workingHours->firstWhere('day', $day);
                                                    if (!$workingHour) {
                                                        continue;
                                                    }

                                                    $serviceHours = $salonService->serviceHours->firstWhere(
                                                        'day',
                                                        $day,
                                                    );
                                                        $closures = $serviceHours?->closures ?? collect();

                                                @endphp

                                                <div class="col-md-4">
                                                    <div class="day-card">
                                                        <div class="day-title">{{ __($day) }}</div>

                                                        {{-- وقت بدء الخدمة --}}
                                                        <div class="form-group">
                                                            <label>@lang('lang.Open From')</label>
                                                            <select name="service_hours[{{ strtolower($day) }}][from]"
                                                                class="form-control">
                                                                {!! generateTimeOptions($workingHour->from_time, $workingHour->to_time, optional($serviceHours)->from) !!}
                                                            </select>
                                                        </div>

                                                        {{-- وقت انتهاء الخدمة --}}
                                                        <div class="form-group">
                                                            <label>@lang('lang.Open To')</label>
                                                            <select name="service_hours[{{ strtolower($day) }}][to]"
                                                                class="form-control">
                                                                {!! generateTimeOptions($workingHour->from_time, $workingHour->to_time, optional($serviceHours)->to) !!}
                                                            </select>
                                                        </div>

                                                        {{-- تفعيل / إيقاف اليوم --}}
                                                        <div class="form-check mt-2">
                                                            <input type="checkbox" class="form-check-input"
                                                                name="service_hours[{{ strtolower($day) }}][on_off]"
                                                                value="1"
                                                                {{ optional($serviceHours)->on_off ? 'checked' : '' }}>
                                                            <label class="form-check-label">@lang('lang.On/Off')</label>
                                                        </div>

                                                        <hr>
                                                         <strong>@lang('lang.Stop receiving bookings after')</strong>
                                                        <div class="form-row" id="closed-slots-{{ strtolower($day) }}">
                                                            @foreach ($closures as $index => $closure)
                                                                <div
                                                                    class="form-group col-md-12 d-flex align-items-center mb-2">
                                                                    <select
                                                                        name="service_hours[{{ strtolower($day) }}][closed_slots][{{ $index }}][from]"
                                                                        class="form-control me-2">
                                                                        {!! generateTimeOptions($workingHour->from_time, $workingHour->to_time, $closure->closed_from) !!}
                                                                    </select>

                                                                    <select
                                                                        name="service_hours[{{ strtolower($day) }}][closed_slots][{{ $index }}][to]"
                                                                        class="form-control me-2">
                                                                        {!! generateTimeOptions($workingHour->from_time, $workingHour->to_time, $closure->closed_to) !!}
                                                                    </select>

                                                                    <button type="button"
                                                                        class="btn btn-danger btn-sm remove-slot">🗑️</button>
                                                                </div>
                                                            @endforeach
                                                        </div>

                                                        <button type="button" class="btn btn-sm btn-success mt-2 add-slot"
                                                            data-day="{{ strtolower($day) }}">➕</button>




                                                        {{-- تفعيل/إيقاف الحجز المؤقت --}}

                                                    </div>
                                                </div>
                                            @endforeach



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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('.add-slot').forEach(button => {
                button.addEventListener('click', function() {
                    const day = this.getAttribute('data-day');
                    const container = document.getElementById(`closed-slots-${day}`);
                    const index = container.querySelectorAll('.form-group').length;

                    const template = `
                    <div class="form-group col-md-12 d-flex align-items-center mb-2">
                        <select name="service_hours[${day}][closed_slots][${index}][from]" class="form-control me-2">
                            ${document.querySelector(`select[name="service_hours[${day}][from]"]`).innerHTML}
                        </select>

                        <select name="service_hours[${day}][closed_slots][${index}][to]" class="form-control me-2">
                            ${document.querySelector(`select[name="service_hours[${day}][to]"]`).innerHTML}
                        </select>

                        <button type="button" class="btn btn-danger btn-sm remove-slot">🗑️</button>
                    </div>`;

                    container.insertAdjacentHTML('beforeend', template);
                });
            });

            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-slot')) {
                    e.target.closest('.form-group').remove();
                }
            });
        });
    </script>


    <!-- Optional CSS for better Dropzone styling -->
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
