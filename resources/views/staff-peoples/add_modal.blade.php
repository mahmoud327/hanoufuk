<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('lang.Add staff People Name')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('staff-peoples.store') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">@lang('lang.staff People Name')</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <hr>

                    <div class="mb-3">
                        <label for="main_service" class="form-label">@lang('lang.Service')</label>
                        <select class="form-control" id="main_service" name="main_service_id" required>
                            <option value="">اختر الخدمة</option>
                            @foreach ($categories as $service)
                                <option value="{{ $service->id }}">{{ $service->name }}</option>
                            @endforeach
                        </select>
                    </div>
{{--
                    <div class="col-md-4">
                        <label>@lang('lang.Type')</label>
                        <input type="text" class="form-control" name="sub_services[0][add_tags]">
                    </div> --}}

                    <div class="mb-3">
                        <label for="tags" class="form-label">@lang('lang.job')</label>
                        <input id="tags" name="sub_services"  class="form-control tags-input" placeholder=@lang('lang.job')>
                    </div>


                    <div class="mb-3 mt-3">
                        <label class="form-label">@lang('lang.Image')</label>
                        <input type="file" class="form-control" name="image" onchange="previewImage(event)">
                        <img id="imagePreview" style="display:none;width:100px" class="img-thumbnail mt-2">
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">@lang('lang.Save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
