@extends('layouts.app')


@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">@lang('lang.orders')</h4>
                                <div class="table-responsive">
                                    <table id="datatable" class="table table-bordered"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>@lang('lang.Order ID')</th>
                                                <th>@lang('lang.Status')</th>
                                                <th>@lang('lang.customer name')</th>
                                                <th>@lang('lang.Order Total')</th>
                                                <th>@lang('lang.Subtotal')</th>
                                                <th>@lang('lang.Created At')</th>

                                                <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($orders as $order)
                                                <tr id="order-{{ $order->id }}">
                                                    <td>{{ $order->id }}</td>
                                                    <td>
                                                        <select class="form-control status-dropdown"
                                                            data-order-id="{{ $order->id }}">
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
                                                    </td>
                                                    <td>
                                                        {{ optional($order->user)->name }}
                                                    </td>
                                                  
                                                     <td>
                                                       {{ $order->total }}
                                                     </td>
                                                     <td>
                                                        {{ $order->subtotal }} 
                                                     </td>
                                                     <td>
                                                        {{ $order->created_at->format('d M, Y') }}
                                                    </td>
                                                    <td>
                                                        <!-- Status Details -->
                                                        <div class="status-details">

                                                            {{-- @if ($order->status == 3)
                                                        تم الشحن: {{ $order->shipped_at_formatted }}
                                                    @elseif ($order->status == 4)
                                                        تم الاستلام: {{ $order->received_at_formatted }}
                                                    @endif --}}
                                                        </div>

                                                        @can('change status orders')

                                                        <button type="button" class="btn btn-danger"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#changeStatus{{ $order->id }}">
                                                            @lang('lang.Change Status')
                                                        </button>
                                                       @endcan

                                                        @can('view orders')

                                                        <a href="{{ route('orders.show', $order->id) }}"
                                                            class="btn btn-info">@lang('lang.View')</a>
                                                        @endcan
                                                    </td>

                                                </tr>
                                                @include('orders.status_modal', ['order' => $order])

                                            @endforeach


                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div> <!-- end col -->
                </div> <!-- end row -->
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // عند الضغط على زر "تعديل الحالة" لفتح الـ Modal
            $('#openStatusModal').on('click', function() {
                var orderId = $(this).data('order-id'); // الحصول على ID الطلب

                // تعيين الـ orderId في modal لتحديثه لاحقًا
                $('#statusModal').data('order-id', orderId);

                // فتح الـ Modal
                $('#statusModal').modal('show');
            });

            // عند الضغط على زر تحديث الحالة في الـ Modal
            $('#updateStatusBtn').on('click', function() {
                var orderId = $('#statusModal').data('order-id'); // الحصول على ID الطلب من الـ Modal
                var selectedStatus = $('#status').val(); // الحصول على الحالة المحددة
                var statusDate = $('#status_date').val(); // الحصول على التاريخ

                // إرسال التحديث عبر AJAX
                $.ajax({
                    url: '/orders/' + orderId + '/update-status', // مسار التحديث
                    method: 'PATCH',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: selectedStatus,
                        status_date: statusDate
                    },
                    success: function(response) {
                        alert('تم تحديث الحالة بنجاح');
                        $('#statusModal').modal('hide'); // إغلاق الـ Modal بعد التحديث
                        location.reload(); // إعادة تحميل الصفحة لتحديث البيانات
                    },
                    error: function() {
                        alert('حدث خطأ أثناء تحديث الحالة');
                    }
                });
            });
        });
    </script>
@endpush
