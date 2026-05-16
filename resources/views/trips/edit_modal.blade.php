<div class="modal fade" id="tripEditModal{{ $trip->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">@lang('lang.Edit Trip')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('trips.update', $trip->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">

                    {{-- Name --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>@lang('lang.Name') (EN)</label>
                            <input type="text" name="name_en" class="form-control" value="{{ $trip->getTranslation('name','en') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>@lang('lang.Name') (AR)</label>
                            <input type="text" name="name_ar" class="form-control" value="{{ $trip->getTranslation('name','ar') }}" required>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label>@lang('lang.Description (EN)')</label>
                        <textarea name="description_en" class="form-control" rows="3">{{ $trip->getTranslation('description','en') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>@lang('lang.Description (AR)')</label>
                        <textarea name="description_ar" class="form-control" rows="3">{{ $trip->getTranslation('description','ar') }}</textarea>
                    </div>
                    
                     <div class="mb-3">
                        <label>@lang('lang.Trip Items')</label>
<select name="trip_items[]" class="form-control select2" multiple>
    @foreach ($tripItems as $item)
        <option value="{{ $item->id }}"
            {{ isset($trip) && $trip->tripItems->pluck('id')->contains($item->id) ? 'selected' : '' }}>
            {{ $item->title }}
        </option>
    @endforeach
</select>
                        <small class="text-muted">@lang('lang.Select one or more trip items for this trip')</small>
                    </div>
                    

                    {{-- Country --}}
                    <div class="mb-3">
                        <label>@lang('lang.Country')</label>
                        <input type="text" name="country" class="form-control" value="{{ $trip->country }}">
                    </div>

                    {{-- Image Upload --}}
                    <div class="mb-3">
                        <label>@lang('lang.Image')</label>
                        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewTripImage{{ $trip->id }}(event)">
                        <img id="tripImagePreview{{ $trip->id }}" src="{{ $trip->image }}" alt="Image Preview" class="img-fluid mt-2" style="max-height:200px;">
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
function previewTripImage{{ $trip->id }}(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('tripImagePreview{{ $trip->id }}');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
