@extends('layouts.app')

@section('content')
<div class="main-content">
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
    <div class="page-content container-fluid">

        <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#accreditationAddModal">
            @lang('lang.Add Accreditation')
        </button>
        <br>
        <br>

        @include('accreditations.add_modal')

        <div class="card">
               <div class="card">
                   <br>
                   <h4 class="card-title">@lang('lang.Accreditations')</h4>

                <div class="card-body table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                 <th>#</th> {{-- الرقم التسلسلي --}}

                                <th>@lang('lang.Name (EN)')</th>
                                <th>@lang('lang.Name (AR)')</th>
                                <th>@lang('lang.Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                                     @foreach ($accreditations as $index => $accreditation)
                            <tr>
                                            <td>{{ ($accreditations->currentPage() - 1) * $accreditations->perPage() + $index + 1 }}</td>

                                <td>{{ $accreditation->getTranslation('name','en') }}</td>
                                <td>{{ $accreditation->getTranslation('name','ar') }}</td>
                                <td class="d-flex gap-2">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#accreditationEditModal{{ $accreditation->id }}">
                                      <i class="fas fa-edit"></i>
                                    </button>

                                    <form action="{{ route('accreditations.destroy', $accreditation->id) }}" method="POST" onsubmit="return confirm('@lang('lang.Are you sure?')')">
                                        @csrf
                                        @method('DELETE')
                                                         <button type="submit" class="btn btn-danger">
                                                                <i class="fas fa-trash"></i>
                                                            </button>                                   
                                    </form>
                                </td>
                            </tr>

                            @include('accreditations.edit_modal', ['accreditation' => $accreditation])
                            @endforeach
                        </tbody>
                    </table>
                    {{$accreditations->links()}}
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
