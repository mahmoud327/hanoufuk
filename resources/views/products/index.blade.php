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
                        @can('create products')
                            <a href="{{ route('products.create') }}" class="btn btn-primary">
                                @lang('lang.Add Product')
                            </a>
                        @endcan

                        <br>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">@lang('lang.Product')</h4>
                                <div class="table-responsive">
                                    <table id="datatable" class="table table-bordered"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>@lang('lang.Image')</th>
                                                <th>@lang('lang.Name')</th>
                                                <th>@lang('lang.Brand')</th>
                                                <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($products as $product)
                                                <tr>
                                                    <td><img src="{{ $product->main_image }}" alt="{{ $product->name }}" class="img-fluid" style="width: 50px; height: auto;"></td>
                                                    <td>{{ $product->name }}</td>
                                                    <td>{{optional($product->brand)->title }}</td>
                                                    <td>
                                                        <div class="d-flex gap-2">

                                                            @can('update products')

                                                                <a href="{{ route('products.edit',$product->id) }}" class="btn btn-primary" >
                                                                    @lang('lang.Edit')
                                                                </a>
                                                            @endcan

                                                            @can('delete products')

                                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                                    data-bs-target="#salonDeleteModal{{ $product->id }}">
                                                                    @lang('lang.Delete')
                                                                </button>
                                                            @endcan
                                                        </div>
                                                    </td>
                                                </tr>

                                                @include('products.delete_modal', ['product' => $product])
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
            $('#datatable').DataTable();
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
