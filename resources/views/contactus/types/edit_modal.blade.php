<div class="modal fade" id="editTypeModal{{$type->id}}" tabindex="-1" aria-labelledby="editTypeModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editTypeModal">@lang('lang.Edit Type')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('types.update', $type->id) }}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf
                    <input type="hidden" id="categoryId" value="{{ $type->id }}">

                    <!-- Title English -->
                    <div class="mb-3">
                        <label for="categoryTitleEn" class="form-label">@lang('lang.Title (EN)')</label>
                        <input type="text" class="form-control" id="categoryTitleEn" name="title_en"
                            value="{{ old('title.en', $type->getTranslation('title', 'en')) }}">
                    </div>

                    <!-- Title Arabic -->
                    <div class="mb-3">
                        <label for="categoryTitleAr" class="form-label">@lang('lang.Title (AR)')</label>
                        <input type="text" class="form-control" id="categoryTitleAr" name="title_ar"
                            value="{{ old('title.ar', $type->getTranslation('title', 'ar')) }}">
                    </div>

                    <!-- Description English -->



            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.Close')</button>
                <button type="submit" class="btn btn-primary">@lang('lang.Save')</button>
            </div>
        </form>
        </div>
    </div>
</div>
