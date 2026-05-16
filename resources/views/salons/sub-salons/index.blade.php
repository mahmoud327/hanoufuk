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
                        @can('create salons')

<!-- Button to trigger modal -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal{{$id}}">
                        @lang('lang.Add Sub Salon')
                    </button>

                    @include('salons.sub-salons.add_sub_salon_modal', ['id' => $id,'parent_salons'=>$parent_salons])

                        @endcan
                        <br>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">@lang('lang.Salons')</h4>
                                <div class="table-responsive">
                                    <table id="datatable" class="table table-bordered"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>@lang('lang.Id')</th>
                                                <th>@lang('lang.Image')</th>
                                                <th>@lang('lang.Name')</th>
                                                <th>@lang('lang.Status Salon')</th>
                                                <th>@lang('lang.Address')</th>
                                                <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($salons as $salon)
                                                <tr>
                                                    <td>{{ $salon->id }}</td>
                                                    <td><img src="{{ $salon->image_url }}" alt="{{ $salon->name }}" class="img-fluid" style="width: 50px; height: auto;"></td>
                                                    <td>{{ $salon->name }}</td>
                                                    <td>{{ $salon->is_active?__('lang.statusActive') : __('lang.statusDeActive')  }}</td>
                                                    <td>{{ $salon->location }}</td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            {{-- <a href="{{ route('salons.edit',$salon->id) }}" type="button" class="btn btn-primary"
                                                              >
                                                              <i class="fas fa-edit"></i>
                                                            </a> --}}

                                                            @can('view salons')

                                                                <a type="button" class="btn btn-primary" href="{{ route('salons.show', $salon->id) }}">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @endcan

                                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                                    data-bs-target="#salonDeleteModal{{ $salon->id }}">
                                                                    <i class="fas fa-trash-alt"></i>
                                                                </button>

                                                            @can('update salons')
                                                            <form action="{{ route('salons.toggle-active', $salon->id) }}" method="POST" style="display:inline;">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="btn btn-{{ $salon->is_active ? 'success' : 'warning' }}">
                                                                    <i class="fas fa-toggle-{{ $salon->is_active ? 'on' : 'off' }}"></i> {{ $salon->is_active?__('lang.active') : __('lang.Inactive')  }}
                                                                </button>
                                                            </form>
                                                            @endcan

                                                        </div>
                                                    </td>
                                                </tr>

                                                @include('salons.sub-salons.delete_sub_service_modal', ['salon' => $salon])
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
