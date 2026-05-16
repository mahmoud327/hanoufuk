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
            border: 1px solid #dee2e6; /* خطوط بين الصفوف والأعمدة */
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



              <div class="card">
                 <br>

                <div class="card-body table-responsive">
                                     <h4 class="card-title">@lang('lang.contactUs')</h4>
                                     <br>

                    <table class="table table-bordered align-middle">
                                   
                                        <thead>
                                            <tr>
                                                  <th>#</th> {{-- الرقم التسلسلي --}}

                                                <th>@lang('lang.name')</th>
                                                <th>@lang('lang.phone')</th>
                                                <th>@lang('lang.email')</th>
                                                <th>@lang('lang.message')</th>
                                                <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                                @foreach ($messages as $index => $message)
                                                 <tr>
                                                   <td>{{ ($messages->currentPage() - 1) * $messages->perPage() + $index + 1 }}</td>

                                                    <td>
                                                        {{ $message->full_name }}
                                                    </td>
                                                    <td>
                                                        {{ $message->phone }}
                                                    </td>
                                                    <td>
                                                        {{ $message->email }}
                                                    </td>
                                                    <td>
                                                        {{ $message->notes }}
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-2">

                                                            <button type="button" class="btn btn-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteTypeModal{{ $message->id }}">
                                                                    <i class="fas fa-trash"></i>
                                                            </button>

                                                        </div>
                                                    </td>
                                                </tr>
                                                @include('contactus.delete_modal', ['message' => $message])
                                            @endforeach


                                        </tbody>
                                    </table>
                                    {{$messages->links()}}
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
@endpush
