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

                       

                     <div class="card">

                <div class="card-body table-responsive">
                                                                 <h4 class="card-title">@lang('lang.Users')</h4>

                    <table class="table table-bordered align-middle">
                                       <thead>
                                            <tr>
                                                        <th>#</th> {{-- الرقم التسلسلي --}}

                                                <th >@lang('lang.name')</th>
                                                <th>@lang('lang.Status')</th>
                                                <th>@lang('lang.phone')</th>
                                                <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                               @foreach ($admins as $index => $admin)
                                <tr>
                                                <td>{{ ($admins->currentPage() - 1) * $admins->perPage() + $index + 1 }}</td>

                                    <td>{{ $admin->fullname }}</td>
                                    <td>{{ $admin->is_active ? __('lang.active') : __('lang.Inactive') }}</td>
                                    <td>{{ $admin->phone }}</td>
                                    <td>
                                        <div class="d-flex flex-column flex-md-row gap-2">

                                            {{-- Delete --}}
                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#bannerDeleteModal{{ $admin->id }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>

                                            {{-- Toggle Active --}}
                                            <form action="{{ route('users.toggle-active', $admin->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-{{ $admin->is_active ? 'success' : 'warning' }}">
                                                    <i class="fas fa-toggle-{{ $admin->is_active ? 'on' : 'off' }}"></i> 
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                                @include('users.edit_modal', ['admin' => $admin, 'roles' => $roles])
                                @include('admins.delete_modal', ['admin' => $admin, 'roles' => $roles])
                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                        {{  $admins->links()}}
                    </div> <!-- end col -->
                </div> <!-- end row -->

            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit Category -->
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

 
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

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: '@lang("lang.Are you sure?")',
                    text: '@lang("lang.You won\'t be able to revert this!")',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '@lang("lang.Yes, delete it!")',
                    cancelButtonText: '@lang("lang.Cancel")',
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

    });
</script>
@endpush
