@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'home'])
    @include('partials.head-css')
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    <style>
        .tagify {
            display: none !important;
        }
    </style>
@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                <div class="row">
                    <div class="col-12">

                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#housingAddModal">
                            @lang('lang.Add Housing')
                        </button>

                        <br>

                        @include('housings.add_modal')

                        <div class="card mt-3">
                                    <div class="card">
                <div class="card-body table-responsive">
                                                    <h4 class="card-title">@lang('lang.Housings')</h4>

                    <table class="table table-bordered align-middle">
                                        <thead>
                                            <tr>
                                             <th>#</th> {{-- الرقم التسلسلي --}}

                                                <th>@lang('lang.Title (EN)')</th>
                                                <th>@lang('lang.Title (AR)')</th>
                                                <th>@lang('lang.Price')</th>
                                                <th>@lang('lang.Duration Weeks')</th>
                                                <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                     @foreach ($housings as $index => $housing)
                                                <tr>
                                                  <td>{{ ($housings->currentPage() - 1) * $housings->perPage() + $index + 1 }}</td>

                                                    <td>{{ $housing->getTranslation('title', 'en') }}</td>
                                                    <td>{{ $housing->getTranslation('title', 'ar') }}</td>
                                                    <td>{{ $housing->price }}</td>
                                                    <td>{{ $housing->duration_weeks }}</td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            <button type="button" class="btn btn-primary"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#housingEditModal{{ $housing->id }}">
                                                                    <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="{{ route('housings.destroy', $housing->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('@lang('lang.Are you sure?')')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-danger">                                                                    <i class="fas fa-trash"></i>
</button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @include('housings.edit_modal', ['housing' => $housing])
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{$housings->links()}}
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
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable();
        });
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css">
    <script src="https://unpkg.com/@yaireo/tagify"></script>
    <link rel="stylesheet" href="https://unpkg.com/@yaireo/tagify/dist/tagify.css">
<script>
    $(document).ready(function() {
        $('.features-input').each(function() {
            new Tagify(this);
        });

        // Re-init لكل modal عند الفتح
     
    });
</script>
@endpush
