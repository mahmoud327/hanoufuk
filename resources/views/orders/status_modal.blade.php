<!-- Delete Category Modal -->
<div class="modal fade" id="changeStatus{{$order->id}}" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteCategoryModalLabel">تغير الحاله</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('orders.update-status',$order->id) }}" method="post">
                @csrf

                <div class="modal-body">
                    <!-- Select للحالة -->
                        <label for="status" class="form-label">الحالة</label>

                        <select class="form-control" name="status">
                        <option value="0"
                            {{ $order->status == 0 ? 'selected' : '' }}>جاري التنفيذ
                        </option>
                        <option value="1"
                            {{ $order->status == 1 ? 'selected' : '' }}>تم التنفيذ
                        </option>
                        <option value="2"
                            {{ $order->status == 2 ? 'selected' : '' }}>ملغى</option>
                        <option value="3"
                            {{ $order->status == 3 ? 'selected' : '' }}>تم الشحن
                        </option>
                        <option value="4"
                            {{ $order->status == 4 ? 'selected' : '' }}>تم الاستلام
                        </option>
                    </select>

                    <!-- DatePicker لتحديد التاريخ -->
                    <div class="mb-3">
                        <label for="status_date" class="form-label">التاريخ</label>
                        <input type="datetime-local" class="form-control" id="date" name="date" value="{{ $order->date }}">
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
