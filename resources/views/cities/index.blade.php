@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'city'])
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
                        <button type="button" class="btn p-0 border-0" data-bs-toggle="modal" style="background: none;"
                            data-bs-target="#bannerAddModal">
                            <i class="fas fa-plus-circle fa-2x text-primary"></i>

                        </button>
                        <br>


                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">@lang('lang.cities')</h4>
                                <div class="table-responsive">
                                    <table id="datatable" class="table table-hover w-100"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>@lang('lang.Title')</th>
                                                <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($cites as $city)
                                                <tr>
                                                    <td>{{ $city->getTranslation('name', app()->getLocale()) }}</td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            <button type="button" class="btn btn-primary"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#bannerEditModal{{ $city->id }}">
                                                                <i class="fas fa-edit"></i>
                                                            </button>

                                                            <button type="button" class="btn btn-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#bannerDeleteModal{{ $city->id }}">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>

                                                @include('cities.edit_modal', ['city' => $city])
                                                @include('cities.delete_modal', ['city' => $city])
                                            @endforeach

                                            @include('cities.add_modal')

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
