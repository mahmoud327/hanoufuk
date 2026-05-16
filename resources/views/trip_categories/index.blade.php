@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.Trip Categories')])
    @include('partials.head-css')
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    
    
    <style>
        /* Grid كامل */
        #datatable {
            border-collapse: collapse;
            width: 100%;
        }

        #datatable th,
        #datatable td {
            border: 1px solid #dee2e6; /* خطوط بين الصفوف والأعمدة */
            padding: 8px;
            vertical-align: middle;
        }

        #datatable th {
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
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryAddModal">
                    @lang('lang.Add Category')
                </button>

                @include('trip_categories.add_modal')

                <div class="card mt-3">
                       <div class="card">
                <div class="card-body table-responsive">
                                            <h4 class="card-title">@lang('lang.Trip Categories')</h4>

                    <table class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                                <th>#</th> {{-- الرقم التسلسلي --}}

                                        <th>@lang('lang.Title')</th>
                                        <th>@lang('lang.Actions')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                        @foreach ($categories as $index => $category)
                                        <tr>
                                                        <td>{{ ($categories->currentPage() - 1) * $categories->perPage() + $index + 1 }}</td>

                                            <td>{{ $category->name }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                        data-bs-target="#categoryEditModal{{ $category->id }}">
  <i class="fas fa-edit"></i>                                                    </button>
                                                    <form action="{{ route('trip_categories.destroy', $category->id) }}"
                                                        method="POST" onsubmit="return confirm('@lang('lang.Are you sure?')')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger">                                              <i class="fas fa-trash"></i>
</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @include('trip_categories.edit_modal', ['category' => $category])
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{$categories->links()}}
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable();
        });
    </script>
@endpush
