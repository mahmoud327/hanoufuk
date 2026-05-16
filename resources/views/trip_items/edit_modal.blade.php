<div class="modal fade" id="itemEditModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">@lang('lang.Edit Trip Item')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('trip_items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">

                    {{-- Category --}}
                 

                    {{-- Title --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>@lang('lang.Title (EN)')</label>
                            <input type="text" name="title_en" class="form-control"
                                value="{{ $item->getTranslation('title', 'en') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>@lang('lang.Title (AR)')</label>
                            <input type="text" name="title_ar" class="form-control"
                                value="{{ $item->getTranslation('title', 'ar') }}" required>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label>@lang('lang.Description (EN)')</label>
                        <textarea name="description_en" class="form-control">{{ $item->getTranslation('description', 'en') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>@lang('lang.Description (AR)')</label>
                        <textarea name="description_ar" class="form-control">{{ $item->getTranslation('description', 'ar') }}</textarea>
                    </div>

                        {{-- Days --}}
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label>@lang('lang.Days Range')</label>
                        <select name="days_range" class="form-control" required>
                            <option value="2-6" {{ $item->days_from == 2 && $item->days_to == 6 ? 'selected' : '' }}>
                                2-6 {{ __('lang.days') }}
                            </option>
                            <option value="7-10" {{ $item->days_from == 7 && $item->days_to == 10 ? 'selected' : '' }}>
                                7-10 {{ __('lang.days') }}
                            </option>
                            <option value="11-15" {{ $item->days_from == 11 && $item->days_to == 15 ? 'selected' : '' }}>
                                11-15 {{ __('lang.days') }}
                            </option>
                            <option value="16-20" {{ $item->days_from == 16 && $item->days_to == 20 ? 'selected' : '' }}>
                                16-20 {{ __('lang.days') }}
                            </option>
                            <option value="21+" {{ $item->days_from >= 21 ? 'selected' : '' }}>
                                21+ {{ __('lang.days') }}
                            </option>
                        </select>
                    </div>
                </div>


                    {{-- Month & Price --}}
                    @php
                        $months = [
                            1 => __('lang.January'),
                            2 => __('lang.February'),
                            3 => __('lang.March'),
                            4 => __('lang.April'),
                            5 => __('lang.May'),
                            6 => __('lang.June'),
                            7 => __('lang.July'),
                            8 => __('lang.August'),
                            9 => __('lang.September'),
                            10 => __('lang.October'),
                            11 => __('lang.November'),
                            12 => __('lang.December'),
                        ];
                    @endphp

                    <div class="mb-3">
                        <label>@lang('lang.Month')</label>
                        <select name="month" class="form-control" required>
                            <option value="">@lang('lang.Select Month')</option>
                            @foreach ($months as $num => $name)
                                <option value="{{ $num }}" {{ $item->month == $num ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>@lang('lang.Price')</label>
                        <input type="number" name="price" class="form-control" value="{{ $item->price }}">
                    </div>

                    <div class="mb-3">
                        <label>@lang('lang.Category')</label>
                        <select name="trip_category_id" class="form-control" required>
                            <option value="">@lang('lang.Select Category')</option> <!-- خيار افتراضي -->
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $item->trip_category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    {{-- Tagline --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>@lang('lang.Tagline (EN)')</label>
                            <input type="text" name="tagline_en" class="form-control"
                                value="{{ $item->getTranslation('tagline', 'en') }}">
                        </div>
                        <div class="col-md-6">
                            <label>@lang('lang.Tagline (AR)')</label>
                            <input type="text" name="tagline_ar" class="form-control"
                                value="{{ $item->getTranslation('tagline', 'ar') }}">
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label>@lang('lang.Status')</label>
                        <select name="status" class="form-control">
                            <option value="1" @if ($item->status) selected @endif>@lang('lang.Active')
                            </option>
                            <option value="0" @if (!$item->status) selected @endif>@lang('lang.Inactive')
                            </option>
                        </select>
                    </div>

                    {{-- Image Upload --}}
                    <div class="mb-3">
                        <label>@lang('lang.Image')</label>
                        <input type="file" name="image" class="form-control" accept="image/*"
                            onchange="previewTripItemImage{{ $item->id }}(event)">
                        <img id="tripItemImagePreview{{ $item->id }}" src="{{ $item->image }}"
                            alt="Image Preview" class="img-fluid mt-2" style="max-height:200px;">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.Close')</button>
                    <button type="submit" class="btn btn-primary">@lang('lang.Update')</button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- Script for Image Preview --}}
<script>
    function previewTripItemImage{{ $item->id }}(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('tripItemImagePreview{{ $item->id }}');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
