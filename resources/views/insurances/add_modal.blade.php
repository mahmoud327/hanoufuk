<div class="modal fade" id="insuranceAddModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">@lang('lang.Add Insurance')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('insurances.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>@lang('lang.Title') (EN)</label>
                            <input type="text" name="title_en" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>@lang('lang.Title') (AR)</label>
                            <input type="text" name="title_ar" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label>@lang('lang.Description') (EN)</label>
                            <textarea name="description_en" class="form-control"></textarea>
                        </div>
                        <div class="col-md-12">
                            <label>@lang('lang.Description') (AR)</label>
                            <textarea name="description_ar" class="form-control"></textarea>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>@lang('lang.Price')</label>
                        <input type="number" name="price" class="form-control" required>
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
