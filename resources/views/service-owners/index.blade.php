@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'admins'])
    @include('partials.head-css')
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <div class="row">

                    <div class="col-12">
                        {{-- @can('Add Permision Service Owner') --}}
                        {{-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bannerAddModal">
                            @lang('lang.Add Permision Service Owner')
                        </button> --}}
                        {{-- @endcan --}}
                        <br>


                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">@lang('lang.Service Owner')</h4>
                                <div class="table-responsive">
                                    <table id="datatable" class="table table-bordered"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>@lang('lang.name')</th>
                                                <th>@lang('lang.email')</th>
                                                <th>@lang('lang.Brand')</th>
                                                <th>@lang('lang.phone')</th>
                                                <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($admins as $admin)
                                                <tr>
                                                    <td>{{ $admin->name }}</td>
                                                    <td>{{ $admin->email }}</td>
                                                    <td>{{ optional($admin->brand)->title }}</td>
                                                    <td>{{ $admin->phone }}</td>
                                                    <td>
                                                        <div class="d-flex flex-column flex-md-row" style="gap: 10px;">
                                                            {{-- @can('update Service Owner') --}}

                                                            <button type="button" class="btn btn-primary"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#bannerEditModal{{ $admin->id }}">
                                                                @lang('lang.Edit')
                                                            </button>
                                                            {{-- @endcan --}}

                                                            @can('delete Service Owner')
                                                                <button type="button" class="btn btn-danger"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#bannerDeleteModal{{ $admin->id }}">
                                                                    @lang('lang.Delete')
                                                                </button>
                                                            @endcan

                                                            @can('update user')
                                                                <form action="{{ route('users.toggle-active', $admin->id) }}"
                                                                    method="POST" style="display:inline;">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <button type="submit"
                                                                        class="btn btn-{{ $admin->is_active ? 'success' : 'warning' }}">
                                                                        <i
                                                                            class="fas fa-toggle-{{ $admin->is_active ? 'on' : 'off' }}"></i>
                                                                        {{ $admin->is_active ? __('lang.active') : __('lang.Inactive') }}
                                                                    </button>
                                                                </form>
                                                            @endcan


                                                        </div>

                                                    </td>


                                                </tr>

                                                @include('service-owners.edit_modal', [
                                                    'admin' => $admin,
                                                ])
                                                @include('service-owners.delete_modal', [
                                                    'admin' => $admin,
                                                ])
                                            @endforeach

                                            @include('service-owners.add_modal')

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

    <!-- Modal for Add/Edit Category -->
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
        function previewImage(event, bannerId = null) {
            var reader = new FileReader();
            reader.onload = function() {
                // Determine which image preview element to update
                var outputId = bannerId ? 'imagePreview' + bannerId : 'imagePreview';
                var output = document.getElementById(outputId);
                output.src = reader.result;
                output.style.display = 'block'; // Show the image when file is selected
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endpush
