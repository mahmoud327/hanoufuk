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
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
                            @lang('lang.Add available-times')
                        </button>

                        <br>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">@lang('lang.available times')</h4>

                                <div class="table-responsive">
                                    <table id="datatable" class="table table-bordered" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>@lang('lang.From Time')</th>
                                                <th>@lang('lang.To Time')</th>
                                                <th>@lang('lang.Day')</th>
                                                <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($items as $item)
                                                <tr>
                                                    <td>{{ $item->from_time }}</td>
                                                    <td>{{ $item->to_time }}</td>
                                                    <td>{{ $item->day }}</td>
                                                    <td>
                                                        <div class="d-flex flex-column flex-md-row gap-2">
                                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal{{ $item->id }}">
                                                                <i class="fas fa-edit"></i>
                                                            </button>

                                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal{{ $item->id }}">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>


                                                        </div>
                                                    </td>

                                                </tr>
                                                @include('available-times.edit_modal', ['item' => $item])
                                                @include('available-times.delete_modal', ['item' => $item])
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
