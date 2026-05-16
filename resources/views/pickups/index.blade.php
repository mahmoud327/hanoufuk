@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'Pickups'])
    @include('partials.head-css')
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">

                    <!-- Add Pickup Button -->
                    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#pickupAddModal">
                        @lang('lang.Add Pickup')
                    </button>

                    @include('pickups.add_modal')

                    <!-- Table -->
                    <div class="card">
                                                     <div class="card">
                <div class="card-body table-responsive">
                                                <h4 class="card-title">@lang('lang.Pickups')</h4>

                    <table class="table table-bordered align-middle">
                                    <thead>
                                        <tr>
                                              <th>#</th> {{-- الرقم التسلسلي --}}

                                            <th>@lang('lang.Title (EN)')</th>
                                            <th>@lang('lang.Title (AR)')</th>
                                            <th>@lang('lang.Price')</th>
                                            <th>@lang('lang.Actions')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                     @foreach ($pickups as $index => $pickup)
                                        <tr>
                                              <td>{{ ($pickups->currentPage() - 1) * $pickups->perPage() + $index + 1 }}</td>

                                            <td>{{ $pickup->getTranslation('title','en') }}</td>
                                            <td>{{ $pickup->getTranslation('title','ar') }}</td>
                                            <td>{{ $pickup->price }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                                        data-bs-target="#pickupEditModal{{ $pickup->id }}">
                                                         <i class="fas fa-edit"></i>
                                                         </button>
                                                    <form action="{{ route('pickups.destroy', $pickup->id) }}" method="POST"
                                                        onsubmit="return confirm('@lang('lang.Are you sure?')')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger"> <i class="fas fa-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Include Edit Modal -->
                                        @include('pickups.edit_modal', ['pickup' => $pickup])
                                        @endforeach
                                    </tbody>
                                </table>
                                {{$pickups->links()}}
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    $('#datatable').DataTable();
});
</script>
@endpush
