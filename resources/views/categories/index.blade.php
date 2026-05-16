@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.Category')])
    @include('partials.head-css')

    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        /* جدول بخطوط بين الصفوف والأعمدة */
        #categoriesTable {
            border-collapse: collapse;
            width: 100%;
        }

        #categoriesTable th,
        #categoriesTable td {
            border: 1px solid #dee2e6;
            padding: 0.5rem 0.75rem;
            vertical-align: middle;
        }

        #categoriesTable tr th:last-child,
        #categoriesTable tr td:last-child {
            border-right: 1px solid #dee2e6;
        }

        /* إزالة أي تظليل للصفوف */
        #categoriesTable tbody tr:nth-child(even),
        #categoriesTable tbody tr:nth-child(odd) {
            background-color: transparent;
        }

        /* صور مصغرة */
        .img-preview {
            display: block;
            max-width: 50px;
            height: auto;
        }
    </style>
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            @include('categories.add_modal')

          <div class="card">
                <div class="card-body table-responsive">
                     <h4 class="card-title">@lang('lang.Categories')</h4>

                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                        <th>#</th> {{-- الرقم التسلسلي --}}

                                <th>@lang('lang.Image')</th>
                                <th>@lang('lang.Title')</th>
                                <th>@lang('lang.Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                                @foreach ($items as $index => $item)

                                <tr>
                                                <td>{{ ($items->currentPage() - 1) * $items->perPage() + $index + 1 }}</td>

                                    <td><img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="img-preview"></td>
                                    <td>{{ $item->title }}</td>
                                    <td>
                                        <div class="d-flex flex-column flex-md-row gap-2">
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal{{ $item->id }}">
                                              <i class="fas fa-edit"></i>

                                            </button>
                                   
                                        </div>
                                    </td>
                                </tr>

                                @include('categories.edit_modal', ['item' => $item])
                                @include('categories.delete_modal', ['item' => $item])
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Pagination من Laravel -->
                    <div class="mt-3">
                        {{ $items->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        $('#categoriesTable').DataTable({
            "paging": false, // Laravel pagination موجودة
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": false
        });
    });

    function previewImage(event, bannerId = null) {
        var reader = new FileReader();
        reader.onload = function() {
            var outputId = bannerId ? 'imagePreview' + bannerId : 'imagePreview';
            var output = document.getElementById(outputId);
            output.src = reader.result;
            output.style.display = 'block';
        }
        reader.readAsDataURL(event.target.files[0]);
    }

    // SweetAlert للحذف
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: '@lang("lang.Are you sure?")',
                    text: '@lang("lang.You won\'t be able to revert this!")',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '@lang("lang.Yes, delete it!")',
                    cancelButtonText: '@lang("lang.Cancel")',
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endpush
