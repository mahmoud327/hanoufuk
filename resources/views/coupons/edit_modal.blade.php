<div class="modal fade" id="categoryModal{{$item->id}}" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel">@lang('lang.Edit Service')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('coupons.update', $item->id) }}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf

                    <!-- Title English -->
                    <div class="mb-3">
                        <label for="categoryTitleEn" class="form-label">@lang('lang.Title (English)')</label>
                        <input type="text" class="form-control" id="categoryTitleEn" name="title_en"
                            value="{{ old('title_en', $item->getTranslation('name', 'en')) }}">
                    </div>

                    <!-- Title Arabic -->
                    <div class="mb-3">
                        <label for="categoryTitleAr" class="form-label">@lang('lang.Title (Arabic)')</label>
                        <input type="text" class="form-control" id="categoryTitleAr" name="title_ar"
                            value="{{ old('title_ar', $item->getTranslation('name', 'ar')) }}">
                    </div>

                    <div class="mb-3">
                        <label for="categoryTitleAr" class="form-label">@lang('lang.number of used')</label>
                        <input type="number" class="form-control" value="{{$item->number_of_used }}" name="number_of_used" required>
                    </div>


                    <!-- Description English -->
                    <div class="mb-3">
                        <label for="bannerDescriptionEn" class="form-label">@lang('lang.Description (EN)')</label>
                        <textarea class="form-control" id="bannerDescriptionEn" name="description_en" required>{{ old('description_en', $item->getTranslation('description', 'en')) }}</textarea>
                    </div>

                    <!-- Description Arabic -->
                    <div class="mb-3">
                        <label for="bannerDescriptionAr" class="form-label">@lang('lang.Description (AR)')</label>
                        <textarea class="form-control" id="bannerDescriptionAr" name="description_ar" required>{{ old('description_ar', $item->getTranslation('description', 'ar')) }}</textarea>
                    </div>

                    <!-- Start Date -->
                    <div class="mb-3">
                        <label for="startDate" class="form-label">@lang('lang.Start Date')</label>
                        <input type="date" class="form-control" id="startDate" name="start_date"
                            value="{{ $item->start_date }}" required>
                    </div>

                    @if(!auth()->user()->hasRole('salon') && !auth()->user()->hasRole('service owner'))

                        <div class="mb-3">
                            <label for="services" class="form-label">@lang('lang.Salon')</label>
                            <select class="form-control" id="services" name="salon_id">
                                @foreach ($salons as $salon)
                                    <option value="{{ $salon->id }}">{{ $salon->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <!-- End Date -->
                    <div class="mb-3">
                        <label for="endDate" class="form-label">@lang('lang.End Date')</label>
                        <input type="date" class="form-control" id="endDate" name="end_date"
                            value="{{$item->end_date }}" required>
                    </div>

                    <!-- Image -->
                    <!-- Add image input here if necessary -->

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.Close')</button>
                <button type="submit" class="btn btn-primary">@lang('lang.Save')</button>
            </div>
        </form>
        </div>
    </div>
</div>
