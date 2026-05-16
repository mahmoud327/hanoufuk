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
                <div class="row">

                    <div class="col-12">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#featureAddModal">
                            @lang('lang.Add Feature')
                        </button>
                        

                        <br>
                        <br>


                        @include('features.add_modal')


                                                      <div class="card">
                <div class="card-body table-responsive">
                                                    <h4 class="card-title">@lang('lang.Features')</h4>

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
                                     @foreach ($features as $index => $feature)
                                                <tr>
                                                       <td>{{ ($features->currentPage() - 1) * $features->perPage() + $index + 1 }}</td>

                                                    <td>{{ $feature->getTranslation('name', 'en') }}</td>
                                                    <td>{{ $feature->getTranslation('name', 'ar') }}</td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                           <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                                    data-bs-target="#categoryModalLabel{{ $feature->id }}">
                                                                    <i class="fas fa-edit"></i>
                                                                </button>
                                                            <form action="{{ route('features.destroy', $feature->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('@lang('lang.Are you sure?')')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-danger">                                                                    <i class="fas fa-trash"></i>
</button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                                           @include('features.edit_modal', ['feature' => $feature])

                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{$features->links()}}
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
