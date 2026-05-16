@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.Banners')])
    @include('partials.head-css')

    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        /* Grid كامل */
        #bannersTable {
            border-collapse: collapse;
            width: 100%;
        }

        #bannersTable th,
        #bannersTable td {
            border: 3px solid #dee2e6; /* خطوط بين الصفوف والأعمدة */
            padding: 8px;
            vertical-align: middle;
        }

        #bannersTable th {
            background-color: #f8f9fa;
        }

        .img-preview {
            max-width: 50px;
            height: auto;
        }
    </style>
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#bannerAddModal">
                @lang('lang.Add Banner')
            </button>
                                @include('banners.add_modal')

             <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                               <th>#</th> {{-- الرقم التسلسلي --}}

                                <th>@lang('lang.Image')</th>
                                <th>@lang('lang.Title')</th>
                                <th>@lang('lang.Description')</th>
                                <th>@lang('lang.Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                                     @foreach ($banners as $index => $banner)
                                <tr>
                                                <td>{{ ($banners->currentPage() - 1) * $banners->perPage() + $index + 1 }}</td>

                                    <td><img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="img-preview" width="100"></td>
                                    <td>{{ $banner->getTranslation('title', app()->getLocale()) }}</td>
                                    <td>{{ $banner->getTranslation('description', app()->getLocale()) }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bannerEditModal{{ $banner->id }}">
                                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#bannerDeleteModal{{ $banner->id }}">
                                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                @include('banners.edit_modal', ['banner' => $banner])
                                @include('banners.delete_modal', ['banner' => $banner])
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Pagination من Laravel -->
                    <div class="mt-3">
                        {{$banners->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#bannersTable').DataTable({
                "paging": false, // نستخدم Pagination من Laravel
                "searching": true, // Search box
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
    </script>
@endpush
