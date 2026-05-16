@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'home'])
    @include('partials.head-css')
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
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

                    <!-- Add Insurance Button -->
                    <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#insuranceAddModal">
                        @lang('lang.Add Insurance')
                    </button>

                    @include('insurances.add_modal')

                    <div class="card mt-3">
                                              <div class="card">
                <div class="card-body table-responsive">
                                                <h4 class="card-title">@lang('lang.Insurances')</h4>

                    <table class="table table-bordered align-middle">
                                    <thead>
                                        <tr>
                                               <th>#</th> {{-- الرقم التسلسلي --}}

                                            <th>@lang('lang.Title (EN)')</th>
                                            <th>@lang('lang.Title (AR)')</th>
                                            <th>@lang('lang.Price')</th>
                                            <th>@lang('lang.Actions')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                     @foreach ($insurances as $index => $insurance)
                                        <tr>
                                               <td>{{ ($insurances->currentPage() - 1) * $insurances->perPage() + $index + 1 }}</td>

                                            <td>{{ $insurance->getTranslation('title', 'en') }}</td>
                                            <td>{{ $insurance->getTranslation('title', 'ar') }}</td>
                                            <td>{{ $insurance->price }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#insuranceEditModal{{ $insurance->id }}">
                                                                <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('insurances.destroy', $insurance->id) }}" method="POST" onsubmit="return confirm('@lang('lang.Are you sure?')')">
                                                        @csrf
                                                        @method('DELETE')
                                                             <button type="submit" class="btn btn-danger">
                                                                <i class="fas fa-trash"></i>
                                                            </button>                                                    </form>
                                                </div>
                                            </td>
                                        </tr>

                                        @include('insurances.edit_modal', ['insurance' => $insurance])
                                        @endforeach
                                    </tbody>
                                </table>
                                {{$insurances->links()}}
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
@endpush
