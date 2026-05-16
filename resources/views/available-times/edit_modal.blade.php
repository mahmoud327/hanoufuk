<div class="modal fade" id="categoryModal{{$item->id}}" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel">@lang('lang.Edit available time')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('available-times.update', $item->id) }}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf

                    <!-- Day Selector -->
                    <div class="col-md-12 mb-3">
                        <label for="day-{{$item->id}}" class="form-label">@lang('lang.Select Day')</label>
                        <select class="form-control" id="day-{{$item->id}}" name="day" required>
                            <option value="" disabled>@lang('lang.Select Day')</option>
                            <option value="Saturday" {{ $item->day == 'Saturday' ? 'selected' : '' }}>Saturday / السبت</option>
                            <option value="Sunday" {{ $item->day == 'Sunday' ? 'selected' : '' }}>Sunday / الأحد</option>
                            <option value="Monday" {{ $item->day == 'Monday' ? 'selected' : '' }}>Monday / الإثنين</option>
                            <option value="Tuesday" {{ $item->day == 'Tuesday' ? 'selected' : '' }}>Tuesday / الثلاثاء</option>
                            <option value="Wednesday" {{ $item->day == 'Wednesday' ? 'selected' : '' }}>Wednesday / الأربعاء</option>
                            <option value="Thursday" {{ $item->day == 'Thursday' ? 'selected' : '' }}>Thursday / الخميس</option>
                            <option value="Friday" {{ $item->day == 'Friday' ? 'selected' : '' }}>Friday / الجمعة</option>
                        </select>
                    </div>

                    <!-- From Time -->
                    <div class="col-md-12 mb-3">
                        <label for="from_time-{{$item->id}}" class="form-label">@lang('lang.From Time')</label>
                        <input type="time" class="form-control" id="from_time-{{$item->id}}" name="from_time" value="{{ $item->from_time }}" required>
                    </div>

                    <!-- To Time -->
                    <div class="col-md-12 mb-3">
                        <label for="to_time-{{$item->id}}" class="form-label">@lang('lang.To Time')</label>
                        <input type="time" class="form-control" id="to_time-{{$item->id}}" name="to_time" value="{{ $item->to_time }}" required>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.Close')</button>
                        <button type="submit" class="btn btn-primary">@lang('lang.Save')</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
