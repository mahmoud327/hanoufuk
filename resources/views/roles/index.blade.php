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

                <div class="row">

                    <div class="col-12">

                        @can('create role')
                            <a href="{{ route('roles.create') }}" class="btn btn-primary">
                                @lang('lang.Add role')
                            </a>
                        @endcan
                        <br>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">@lang('lang.Roles')</h4>
                                <div class="table-responsive">
                                    <table id="datatable" class="table table-bordered"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>@lang('lang.role name')</th>
                                                <th class="text-center">@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($roles as $role)
                                            <tr>
                                                <td>{{ $role->id }}</td>
                                                <td>{{ $role->name }}</td>
                                                <td>
                                                    <div class="d-flex gap-2">

                                                        @can('update role')

                                                        <a href="{{ route('roles.edit',$role->id) }}" type="button" class="btn btn-primary"
                                                          >
                                                          <i class="fas fa-edit"></i>
                                                        </a>
                                                        @endcan

                                                        @can('view roles')

                                                            <a type="button" class="btn btn-primary" href="{{ route('roles.show', $role->id) }}">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        @endcan

                                                        @can('delete role')

                                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                                data-bs-target="#roleDeleteModal{{ $role->id }}">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        @endcan

                                                    </div>
                                                </td>
                                            </tr>
                                            @include('roles.delete_modal', ['role' => $role])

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
    <script>
   $(document).ready(function() {
        $('#datatable').DataTable({
            ordering: false
        });
    });
    </script>
    <script>
        function previewImage(event, salonId = null) {
            var reader = new FileReader();
            reader.onload = function() {
                // Determine which image preview element to update
                var outputId = salonId ? 'imagePreview' + salonId : 'imagePreview';
                var output = document.getElementById(outputId);
                output.src = reader.result;
                output.style.display = 'block'; // Show the image when file is selected
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endpush
