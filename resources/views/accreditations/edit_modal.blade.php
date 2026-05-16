<div class="modal fade" id="accreditationEditModal{{ $accreditation->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">@lang('lang.Edit Accreditation')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('accreditations.update', $accreditation->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label>@lang('lang.Name (EN)')</label>
                        <input type="text" name="name_en" class="form-control" value="{{ $accreditation->getTranslation('name','en') }}" required>
                    </div>
                    <div class="mb-3">
                        <label>@lang('lang.Name (AR)')</label>
                        <input type="text" name="name_ar" class="form-control" value="{{ $accreditation->getTranslation('name','ar') }}" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.Close')</button>
                    <button type="submit" class="btn btn-success">@lang('lang.Update')</button>
                </div>
            </form>

        </div>
    </div>
</div>
