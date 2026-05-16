<div class="modal fade" id="housingEditModal{{ $housing->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">@lang('lang.Edit Housing')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('housings.update', $housing->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">

                    {{-- Titles --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>@lang('lang.Title') (EN)</label>
                            <input type="text" name="title_en" class="form-control"
                                value="{{ $housing->getTranslation('title', 'en') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>@lang('lang.Title') (AR)</label>
                            <input type="text" name="title_ar" class="form-control"
                                value="{{ $housing->getTranslation('title', 'ar') }}" required>
                        </div>
                    </div>

                    {{-- Descriptions --}}
                    <div class="mb-3">
                        <label>@lang('lang.Description (EN)')</label>
                        <textarea name="description_en" class="form-control" rows="3">{{ $housing->getTranslation('description', 'en') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>@lang('lang.Description (AR)')</label>
                        <textarea name="description_ar" class="form-control" rows="3">{{ $housing->getTranslation('description', 'ar') }}</textarea>
                    </div>

                    {{-- Features (tags input) --}}
                    <div class="mb-3">
                        <label>@lang('lang.Features')</label>
                      <input
                                type="text"
                                name="features"
                                class="form-control features-input"
                                value='@json(
                                    collect($housing->features)->map(fn($f) => ["value" => $f])
                                )'
                            >


                    </div>
                    {{-- Price & Duration --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>@lang('lang.Price')</label>
                            <input type="number" name="price" class="form-control" value="{{ $housing->price }}"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label>@lang('lang.Duration (Weeks)')</label>
                            <input type="number" name="duration_weeks" class="form-control"
                                value="{{ $housing->duration_weeks }}" required>
                        </div>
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
