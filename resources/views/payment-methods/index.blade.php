@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'home'])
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

                <div class="row">

                    <div class="col-12">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
                            @lang('lang.Add payment methods')
                        </button>
                        <br>
                        <br>


                        <br>


                        @include('payment-methods.add_modal')


                        <div class="card">
                                  <div class="card">
                                <div class="card-body table-responsive">
                                   <table class="table table-bordered align-middle">
                                        <thead>
                                            <tr>
-                                              <th>#</th> {{-- الرقم التسلسلي --}}

                                                <th>@lang('lang.name')</th>
                                                <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           @foreach ($items as $index => $item)
                                                <tr>
                                                    <td>{{ ($items->currentPage() - 1) * $items->perPage() + $index + 1 }}</td>

                                                    <td>{{ $item->title }}</td>
                                                    <td>
                                                        <div class="d-flex flex-column flex-md-row gap-2">
                                                            <!-- زرار Edit -->

                                                            <button type="button" class="btn btn-primary"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#categoryModal{{ $item->id }}">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <!-- زرار Delete -->

                                                            <form method="POST"
                                                                action="{{ route('payment-methods.destroy', $item->id) }}"
                                                                class="delete-form">
                                                                @csrf
                                                                @method('DELETE')

                                                                <button type="submit" class="btn btn-danger">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>

                                                </tr>
                                                @include('payment-methods.edit_modal', ['item' => $item])
                                                @include('payment-methods.delete_modal', ['item' => $item])
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{$items->links()}}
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

        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: '@lang('lang.Are you sure?')',
                        text: '@lang("lang.You won\'t be able to revert this!")',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '@lang('lang.Yes, delete it!')',
                        cancelButtonText: '@lang('lang.Cancel')',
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
