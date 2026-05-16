<!-- Edit Banner Modal -->
<div class="modal fade" id="bannerEditModal{{ $admin->id }}" tabindex="-1"
    aria-labelledby="bannerEditModalLabel{{ $admin->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bannerEditModalLabel{{ $admin->id }}"> @lang('lang.Add Permision Service Owner')
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('service-owners.store') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" value="{{ $admin->id}}" name="user_id">
                    <div class="mb-3">
                        <label for="bannerTitleEn" class="form-label">@lang('lang.Brands')</label>
                        <select class="form-control" name="brand_id">
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" @if ($admin->brand_id == $brand->id) selected @endif>
                                    {{ $brand->title }}
                                </option>
                            @endforeach


                        </select>
                    </div>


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
