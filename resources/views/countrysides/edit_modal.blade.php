<div class="modal fade" id="countrysideEditModal{{ $countryside->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">@lang('lang.Edit Countryside')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('countrysides.update', $countryside->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label>@lang('lang.Name (EN)')</label>
                        <input type="text" name="name_en" value="{{ $countryside->getTranslation('name','en') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>@lang('lang.Name (AR)')</label>
                        <input type="text" name="name_ar" value="{{ $countryside->getTranslation('name','ar') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>@lang('lang.Category')</label>
                        <select name="category_id" class="form-control" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $category->id == $countryside->category_id ? 'selected' : '' }}>
                                    {{ $category->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>@lang('lang.Image')</label>
                        <input type="file" name="image" class="form-control">
                        @if($countryside->getFirstMediaUrl('countryside_image'))
                            <img src="{{ $countryside->getFirstMediaUrl('countryside_image') }}" style="height:50px" class="mt-2">
                        @endif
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
