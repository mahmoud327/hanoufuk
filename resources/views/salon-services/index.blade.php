@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'Home'])
    @include('partials.head-css')
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <a  href="{{ route('salon-services.create') }}" type="button" class="btn btn-primary mb-3" >
                        @lang('lang.Add Price services')
                    </a>

                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">@lang('lang.Service')</h4>
                            <div class="table-responsive">
                                <table id="datatable" class="table table-bordered" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>@lang('lang.Type')</th>
                                            <th>@lang('lang.Service')</th>
                                            <th>@lang('lang.price')</th>
                                            <th>@lang('lang.Duraion')</th>
                                            <th>@lang('lang.Actions')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($items as $item)
                                            <tr>
                                                <td>{{$item->type}}</td>
                                                <td>{{ optional($item->subService)->name }}</td>
                                                <td>{{ $item->price }}</td>
                                                <td>{{ $item->duration }}</td>
                                                <td>
                                                    <div class="d-flex flex-column flex-md-row gap-2">
                                                        <a  href="{{ route('salon-services.edit',$item->id) }}" type="button" class="btn btn-primary" >
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal{{ $item->id }}">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            @include('salon-services.delete_modal', ['item' => $item])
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
    function previewImage(event, bannerId = null) {
        if (!event.target.files[0]) return;
        var reader = new FileReader();
        reader.onload = function() {
            var outputId = bannerId ? 'imagePreview' + bannerId : 'imagePreview';
            var output = document.getElementById(outputId);
            output.src = reader.result;
            output.style.display = 'block'; // Show the image
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endpush
