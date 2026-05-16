<div class="modal fade" id="categoryModal{{ $item->id }}" tabindex="-1" aria-labelledby="categoryModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('lang.Edit staff People')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('staff-peoples.update', $item->id) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label class="form-label">@lang('lang.staff People Name')</label>
                        <input type="text" class="form-control" name="name" value="{{ $item->name }}" required>
                    </div>

                    <hr>
                    <!-- الخدمة الرئيسية -->
                    <div class="mb-3">
                        <label for="main_service_edit_{{ $item->id }}" class="form-label">@lang('lang.Service')</label>
                        <select class="form-control main_service_select" id="main_service_edit_{{ $item->id }}"
                            name="main_service_id" required>
                            <option value="">اختر الخدمة</option>
                            @foreach ($categories as $service)
                                <option value="{{ $service->id }}"
                                    {{ $item->service_id == $service->id ? 'selected' : '' }}>
                                    {{ $service->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @php
                        $typesArray = explode(',', $item->types); // تفصل النص إلى مصفوفة
                        $typesArray = array_map('trim', $typesArray); // تشيل الفراغات الزائدة
                        // نجهز المصفوفة كـ JSON objects مع value لكل عنصر، لأن Tagify يتوقع هيكل مشابه
                        $typesJson = json_encode(array_map(fn($val) => ['value' => $val], $typesArray));
                    @endphp

                    <div class="mb-3">
                        <label for="tags" class="form-label">@lang('lang.job')</label>
                        <input id="tags_{{ $item->id }}" name="sub_services" class="form-control tags-input"
                            placeholder="@lang('lang.job')" value='{{ $typesJson }}'>
                    </div>


                    <!-- الخدمات الفرعية -->
                    <!-- wrapper -->



                    <!-- زرار إضافة خدمة فرعية -->

                    <div class="mb-3 mt-3">
                        <label class="form-label">@lang('lang.Image')</label>
                        <input type="file" class="form-control" name="image"
                            onchange="previewImage(event, {{ $item->id }})">
                        <img id="imagePreview{{ $item->id }}" src="{{ $item->image_url }}"
                            class="img-thumbnail mt-2" style="width:100px">
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">@lang('lang.Save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
