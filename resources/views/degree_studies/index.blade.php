@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => __('lang.Degree Studies')])
    @include('partials.head-css')
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    
  
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="d-flex justify-content-between mb-3">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDegreeModal">
                    @lang('lang.Add Degree')
                </button>
            </div>

            <!-- Success message -->
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

           <div class="card">
               .                <h4>@lang('lang.Degree Studies')</h4>

                <div class="card-body table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                
                                <th>#</th>
                                <th>@lang('lang.Title')</th>
                                <th>@lang('lang.Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                         @foreach ($degrees as $index => $degree)
                                <tr>
                                          <td>{{ ($degrees->currentPage() - 1) * $degrees->perPage() + $index + 1 }}</td>
                                    <td>{{ $degree->title }}</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editDegreeModal{{ $degree->id }}">
                                                                    <i class="fas fa-edit"></i>
                                        </button>

                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteDegreeModal{{ $degree->id }}">
                                                 <i class="fas fa-trash"></i>

                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{$degrees->links()}}
                </div>
            </div>

            <!-- CREATE MODAL -->
            <div class="modal fade" id="createDegreeModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('degree-studies.store') }}" method="POST" class="modal-content">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">@lang('lang.Add Degree')</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>@lang('lang.Title Arabic')</label>
                                <input type="text" name="title_ar" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>@lang('lang.Title English')</label>
                                <input type="text" name="title_en" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">@lang('lang.Save')</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.Cancel')</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- EDIT & DELETE MODALS -->
            @foreach ($degrees as $degree)
                <!-- EDIT MODAL -->
                <div class="modal fade" id="editDegreeModal{{ $degree->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('degree-studies.update', $degree->id) }}" method="POST" class="modal-content">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">@lang('lang.Edit Degree')</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>@lang('lang.Title Arabic')</label>
                                    <input type="text" name="title_ar" class="form-control" value="{{ $degree->getTranslation('title', 'ar') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label>@lang('lang.Title English')</label>
                                    <input type="text" name="title_en" class="form-control" value="{{ $degree->getTranslation('title', 'en') }}" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">@lang('lang.Save Changes')</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.Cancel')</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- DELETE MODAL -->
                <div class="modal fade" id="deleteDegreeModal{{ $degree->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('degree-studies.destroy', $degree->id) }}" method="POST" class="modal-content">
                            @csrf
                            @method('DELETE')
                            <div class="modal-header">
                                <h5 class="modal-title">@lang('lang.Delete Degree')</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p>@lang('lang.Are you sure you want to delete this degree?')</p>
                                <strong>{{ $degree->title }}</strong>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-danger">@lang('lang.Delete')</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.Cancel')</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#degreeTable').DataTable();
        });
    </script>
@endpush
