<div class="modal fade" id="tripAddModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">@lang('lang.Add Trip')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('trips.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">

                    {{-- Name --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>@lang('lang.Name') (EN)</label>
                            <input type="text" name="name_en" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>@lang('lang.Name') (AR)</label>
                            <input type="text" name="name_ar" class="form-control" required>
                        </div>
                    </div>


                     <div class="mb-3">
                        <label>@lang('lang.Trip Items')</label>
                        <select name="trip_items[]" class="form-control select2" multiple>
                            @foreach ($tripItems as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->title }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">@lang('lang.Select one or more trip items for this trip')</small>
                    </div>


                    {{-- Description --}}
                    <div class="mb-3">
                        <label>@lang('lang.Description (EN)')</label>
                        <textarea name="description_en" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>@lang('lang.Description (AR)')</label>
                        <textarea name="description_ar" class="form-control" rows="3"></textarea>
                    </div>

                    {{-- Image Upload --}}
                    <div class="mb-3">
                        <label>@lang('lang.Image')</label>
                        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewTripImage(event)">
                        <img id="tripImagePreview"  class="img-fluid mt-2" style="max-height:200px;">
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
function previewTripImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('tripImagePreview');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
