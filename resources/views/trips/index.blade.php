@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.Trips')])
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
            border: 3px solid #dee2e6; /* خطوط بين الصفوف والأعمدة */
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
                          @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @if (session()->has('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif


                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tripAddModal">
                    @lang('lang.Add Trip')
                </button>
                                                        <br>
                                        <br>


                @include('trips.add_modal')

                 <div class="card">
                <div class="card-body table-responsive">
                                        <h4 class="card-title">@lang('lang.trips')</h4>
                                        <br>

                    <table class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                                <th>#</th> {{-- الرقم التسلسلي --}}

                                        <th>@lang('lang.Name (EN)')</th>
                                        <th>@lang('lang.Name (AR)')</th>
                                        <th>@lang('lang.Description (EN)')</th>
                                        <th>@lang('lang.Description (AR)')</th>
                                        <th>@lang('lang.Actions')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                        @foreach ($trips as $index => $trip)
                                        <tr>
                                                        <td>{{ ($trips->currentPage() - 1) * $trips->perPage() + $index + 1 }}</td>

                                            <td>{{ $trip->getTranslation('name', 'en') }}</td>
                                            <td>{{ $trip->getTranslation('name', 'ar') }}</td>
                                            <td>{{ Str::limit($trip->getTranslation('description', 'en'), 50) }}</td>
                                            <td>{{ Str::limit($trip->getTranslation('description', 'ar'), 50) }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                        data-bs-target="#tripEditModal{{ $trip->id }}">
                                              <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('trips.destroy', $trip->id) }}" method="POST"
                                                        onsubmit="return confirm('@lang('lang.Are you sure?')')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger">   <i class="fas fa-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @include('trips.edit_modal', ['trip' => $trip])
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{$trips->links()}}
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
        
        $(document).on('shown.bs.modal', '.modal', function () {
    $(this).find('.trip-items-select').select2({
        placeholder: "@lang('lang.Select options')",
        width: '100%',
        allowClear: true
    });
});

    </script>
    
@endpush
