@extends('layouts.app')

@section('head-content')
@include('partials.title-meta', ['title' => __('lang.Trip Items')])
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
        <div class="container-fluid">

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#itemAddModal">
                @lang('lang.Add Trip Item')
            </button>

            @include('trip_items.add_modal')

            <div class="card mt-3">
                              <div class="card">
                <div class="card-body table-responsive">
                                        <h4 class="card-title">@lang('lang.Trip Items')</h4>

                    <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                <th>#</th> {{-- الرقم التسلسلي --}}

                                    <th>@lang('lang.Title')</th>
                                    <th>@lang('lang.Days')</th>
                                    <th>@lang('lang.Price')</th>
                                    <th>@lang('lang.Status')</th>
                                    <th>@lang('lang.Actions')</th>
                                </tr>
                            </thead>
                            <tbody>
                         @foreach ($items as $index => $item)
                                <tr>
                                  <td>{{ ($items->currentPage() - 1) * $items->perPage() + $index + 1 }}</td>

                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->days_from ?? '-' }} - {{ $item->days_to ?? '-' }}</td>
                                    <td>{{ $item->price ?? '-' }}</td>
                                    <td>{{ $item->status ? __('lang.Active') : __('lang.Inactive') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#itemEditModal{{ $item->id }}">
                                                 <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('trip_items.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('@lang('lang.Are you sure?')')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger">  <i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @include('trip_items.edit_modal', ['item' => $item])
                                @endforeach
                            </tbody>
                        </table>
                        {{$items->links()}}
                    </div>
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
