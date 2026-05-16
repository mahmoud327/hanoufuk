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

                        <a href="{{ route('courses.create') }}" class="btn btn-success">
                            + @lang('lang.Add Course')
                        </a>
                        <br>
                        <br>


                        <div class="card">
                  <div class="card">
                                                      <h4 class="card-title">@lang('lang.Courses')</h4>

                <div class="card-body table-responsive">
                    <table class="table table-bordered align-middle">
                                        <thead>
                                            <tr>
                                                   <th>#</th> {{-- الرقم التسلسلي --}}

                                                <th>@lang('lang.Image')</th>
                                                <th>@lang('lang.Title')</th>
                                                <th>@lang('lang.Type')</th>
                                                <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                     @foreach ($courses as $index => $course)
                                                <tr>
                                                                <td>{{ ($courses->currentPage() - 1) * $courses->perPage() + $index + 1 }}</td>

                                                    <td>
                                                        <img src="{{ $course->image }}" width="60">
                                                    </td>
                                                    <td>{{ $course->getTranslation('title', app()->getLocale()) }}</td>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $course->type ? 'primary' : 'secondary' }}">
                                                            {{ $course->type ? __('lang.Regular') : __('lang.Short') }}
                                                        </span>
                                                    </td>
                                                    <td class="d-flex gap-1">

                                                        {{-- Edit --}}
                                                        <a href="{{ route('courses.edit', $course->id) }}"
                                                            class="btn btn-primary btn-sm">
                                                            <i class="fas fa-edit"></i>
                                                        </a>

                                                        {{-- Delete --}}
                                                        <form method="POST"
                                                            action="{{ route('courses.destroy', $course->id) }}"
                                                            class="delete-form">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="btn btn-danger btn-sm">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>

                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{$courses->links()}}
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
