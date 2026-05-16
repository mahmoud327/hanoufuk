<!-- Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel">@lang('lang.Add payment methods')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('payment-methods.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="categoryId">

                    <!-- Title (EN) Field -->
                    <div class="mb-3">
                        <label for="categoryTitleEn" class="form-label">@lang('lang.Title (EN)')</label>
                        <input type="text" class="form-control" id="categoryTitleEn" name="title_en">
                    </div>

                    <!-- Title (AR) Field -->
                    <div class="mb-3">
                        <label for="categoryTitleAr" class="form-label">@lang('lang.Title (AR)')</label>
                        <input type="text" class="form-control" id="categoryTitleAr" name="title_ar">
                    </div>

                    <!-- Image Upload Field -->
                    <div class="mb-3">
                        <label for="categoryImage" class="form-label">@lang('lang.Image')</label>
                        <input type="file" class="form-control" id="categoryImage" name="image" onchange="previewImage(event)">
                        <!-- Image preview -->
                        <img id="imagePreview" alt="Category Image Preview" class="img-thumbnail mt-2" style="display: none;" width="100">
                    </div>

                    <!-- Status Toggle Field -->
                    <div class="mb-3">
                        <label for="categoryStatus" class="form-label">@lang('lang.Status')</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="categoryStatus" name="status" value="1">
                            <label class="form-check-label" for="categoryStatus">@lang('lang.Active')</label>
                        </div>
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


