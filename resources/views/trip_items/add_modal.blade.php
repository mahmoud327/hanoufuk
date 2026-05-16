<div class="modal fade" id="itemAddModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">@lang('lang.Add Trip Item')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('trip_items.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">

                    {{-- Title --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>@lang('lang.Title (EN)')</label>
                            <input type="text" name="title_en" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>@lang('lang.Title (AR)')</label>
                            <input type="text" name="title_ar" class="form-control" required>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label>@lang('lang.Description (EN)')</label>
                        <textarea name="description_en" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>@lang('lang.Description (AR)')</label>
                        <textarea name="description_ar" class="form-control"></textarea>
                    </div>

                    {{-- Category --}}
                    <div class="mb-3">
                        <label>@lang('lang.Category')</label>
                        <select name="trip_category_id" class="form-control" required>
                            <option value="">@lang('lang.Select Category')</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

      {{-- Days --}}
            <div class="row mb-3">
                <div class="col-md-12">
                    <label>@lang('lang.Days Range')</label>
                    <select name="days_range" class="form-control" required>
                        <option value="2-6">2-6 {{ __('lang.days') }}</option>
                        <option value="7-10">7-10 {{ __('lang.days') }}</option>
                        <option value="11-15">11-15 {{ __('lang.days') }}</option>
                        <option value="16-20">16-20 {{ __('lang.days') }}</option>
                        <option value="21+">21+ {{ __('lang.days') }}</option>
                    </select>
                </div>
            </div>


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
                                <option value="{{ $num }}">
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>@lang('lang.Price')</label>
                        <input type="number" name="price" class="form-control">
                    </div>

                    {{-- Tagline --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>@lang('lang.Tagline (EN)')</label>
                            <input type="text" name="tagline_en" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>@lang('lang.Tagline (AR)')</label>
                            <input type="text" name="tagline_ar" class="form-control">
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label>@lang('lang.Status')</label>
                        <select name="status" class="form-control">
                            <option value="1">@lang('lang.Active')</option>
                            <option value="0">@lang('lang.Inactive')</option>
                        </select>
                    </div>

                    {{-- Image Upload --}}
                    <div class="mb-3">
                        <label>@lang('lang.Image')</label>
                        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewTripItemImage(event)">
                        <img id="tripItemImagePreview" class="img-fluid mt-2" style="max-height:200px;">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.Close')</button>
                    <button type="submit" class="btn btn-primary">@lang('lang.Save')</button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- Script for Image Preview --}}
<script>
function previewTripItemImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('tripItemImagePreview');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
