<!-- Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel">@lang('lang.Add Coupon')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('coupons.store') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <!-- Title EN -->
                    <div class="mb-3">
                        <label for="categoryTitleEn" class="form-label">@lang('lang.Title (EN)')</label>
                        <input type="text" class="form-control" id="categoryTitleEn" name="title_en" required>
                    </div>

                    <!-- Title AR -->
                    <div class="mb-3">
                        <label for="categoryTitleAr" class="form-label">@lang('lang.Title (AR)')</label>
                        <input type="text" class="form-control" id="categoryTitleAr" name="title_ar" required>
                    </div>
                    <div class="mb-3">
                        <label for="categoryTitleAr" class="form-label">@lang('lang.number of used')</label>
                        <input type="number" class="form-control" id="categoryTitleAr" name="number_of_used" required>
                    </div>

                    <!-- Description EN -->
                    <div class="mb-3">
                        <label for="bannerDescriptionEn" class="form-label">@lang('lang.Description (EN)')</label>
                        <textarea class="form-control" id="bannerDescriptionEn" name="description_en" required></textarea>
                    </div>

                    <!-- Description AR -->
                    <div class="mb-3">
                        <label for="bannerDescriptionAr" class="form-label">@lang('lang.Description (AR)')</label>
                        <textarea class="form-control" id="bannerDescriptionAr" name="description_ar" required></textarea>
                    </div>

                    <!-- Discount Type -->
                    <div class="mb-3">
                        <label for="discountType" class="form-label">@lang('lang.Discount Type')</label>
                        <select class="form-control" id="discountType" name="discount_type" required>
                            <option value="percentage">@lang('lang.Percentage')</option>
                            <option value="fixed">@lang('lang.Fixed')</option>
                        </select>
                    </div>

                    <!-- Discount Value -->
                    <div class="mb-3">
                        <label for="discountValue" class="form-label">@lang('lang.Discount Value')</label>
                        <input type="number" class="form-control" id="discountValue" name="discount" required step="0.01">
                    </div>

                    <!-- Start Date -->
                    <div class="mb-3">
                        <label for="startDate" class="form-label">@lang('lang.Start Date')</label>
                        <input type="date" class="form-control" id="startDate" name="start_date" required>
                    </div>

                    @if(!auth()->user()->hasRole('salon') && !auth()->user()->hasRole('service owner'))

                        <div class="mb-3">
                            <label for="services" class="form-label">@lang('lang.Salons')</label>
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
                        <input type="date" class="form-control" id="endDate" name="end_date" required>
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
