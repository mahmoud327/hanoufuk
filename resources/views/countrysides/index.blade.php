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
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
                <div class="row">

                    <div class="col-12">

    <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#countrysideAddModal">
        @lang('lang.Add Countryside')
    </button>
    <br>
    <br>
        @include('countrysides.add_modal')


              <div class="card">
                 <br>

                <div class="card-body table-responsive">
        <h4 >  {{ __('lang.English Countrysides') }}</h4> 
                                     <br>

                    <table class="table table-bordered align-middle">
                                   
                                        <thead>
                                            <tr>
                                            <th>#</th>
                        <th>@lang('lang.Name (EN)')</th>
                        <th>@lang('lang.Name (AR)')</th>
                        <th>@lang('lang.Category')</th>
                        <th>@lang('lang.Image')</th>
                        <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                   <tbody>
                    @foreach ($countrysides as $index => $countryside)
                    <tr>
                        <td>{{ ($countrysides->currentPage() - 1) * $countrysides->perPage() + $index + 1 }}</td>
                        <td>{{ $countryside->getTranslation('name','en') }}</td>
                        <td>{{ $countryside->getTranslation('name','ar') }}</td>
                        <td>{{ optional($countryside->category)->title ?? '-' }}</td>
                        <td>
                            @if($countryside->getFirstMediaUrl('countryside_image'))
                                <img src="{{ $countryside->getFirstMediaUrl('countryside_image') }}" style="height:50px">
                            @endif
                        </td>
                        <td class="d-flex gap-2">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#countrysideEditModal{{ $countryside->id }}">
<i class="fas fa-edit"></i>                            </button>

                            <form action="{{ route('countrysides.destroy', $countryside->id) }}" method="POST" onsubmit="return confirm('@lang('lang.Are you sure?')')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger"><i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    @include('countrysides.edit_modal', ['countryside' => $countryside])
                    @endforeach
                </tbody>
                                    </table>
                                    {{$countrysides->links()}}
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
