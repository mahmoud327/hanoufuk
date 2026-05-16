<!-- Add Banner Modal -->
<div class="modal fade" id="bannerAddModal" tabindex="-1" aria-labelledby="bannerAddModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bannerAddModalLabel">@lang('lang.add_country')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('countries.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="bannerTitleEn" class="form-label">@lang('lang.Name (EN)')</label>
                        <input type="text" class="form-control" id="bannerTitleEn" name="name_en" required>
                    </div>
                    <div class="mb-3">
                        <label for="bannerTitleAr" class="form-label">@lang('lang.Name (AR)')</label>
                        <input type="text" class="form-control" id="bannerTitleAr" name="name_ar" required>
                    </div>

                    <label class="mt-2">{{ __('lang.image') }}</label>
                    <input type="file" name="image" id="imageEnInput" class="form-control" accept="image/*" required>
                    <img id="imageEnPreview" style="display:none; width:120px; margin-top:10px; border-radius:5px;">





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
