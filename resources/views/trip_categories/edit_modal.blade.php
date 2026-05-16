<div class="modal fade" id="categoryEditModal{{ $category->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">@lang('lang.Edit Category')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('trip_categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">



                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>@lang('lang.Title') (EN)</label>
                            <input type="text" name="title_en" class="form-control" value="{{ $category->getTranslation('name','en') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>@lang('lang.Title') (AR)</label>
                            <input type="text" name="title_ar" class="form-control" value="{{ $category->getTranslation('name','ar') }}" required>
                        </div>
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
