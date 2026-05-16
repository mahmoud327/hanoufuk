@extends('layouts.app')

@section('content')
    <div class="main-content">
        <div class="page-content">

            <div class="container-fluid">

                <a href="{{ route('short-courses.create') }}" class="btn btn-success mb-3">
                    + @lang('lang.Add Short Course')
                </a>

                <div class="card">
                    <div class="card-body">
                        <h4>@lang('lang.Short Courses')</h4>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>@lang('lang.Image')</th>
                                    <th>@lang('lang.Title')</th>
                                    <th>@lang('lang.Price')</th>
                                    <th>@lang('lang.Actions')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($courses as $course)
                                    <tr>
                                        <td><img src="{{ $course->image }}" width="60"></td>
                                        <td>{{ $course->getTranslation('title', app()->getLocale()) }}</td>
                                        <td>{{ $course->price ?? '—' }}</td>
                                        <td class="d-flex gap-1">
                                            <a href="{{ route('short-courses.edit', $course->id) }}"
                                                class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form method="POST" action="{{ route('short-courses.destroy', $course->id) }}"
                                                class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#datatable').DataTable();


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
