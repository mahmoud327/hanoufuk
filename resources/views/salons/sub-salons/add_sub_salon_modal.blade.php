<!-- Category Modal -->
<div class="modal fade" id="categoryModal{{$id}}" tabindex="-1" aria-labelledby="categoryModalLabel{{$id}}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel{{$id}}">@lang('lang.Add Sub Salon')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('sub-salon.store',$id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="categoryId">
                    <div class="mb-3">
                        <label for="categoryTitleEn" class="form-label">@lang('lang.Title (EN)')</label>
                        <select class="form-control" name="salon_id">
                              @foreach ($parent_salons as $parent_salon)
                                 <option value="{{$parent_salon->id}}">{{$parent_salon->name }}</option>
                             @endforeach
                        </select>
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


