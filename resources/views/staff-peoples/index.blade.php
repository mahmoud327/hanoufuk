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
                            @lang('lang.Add staff People Name')
                        </button>

                        <br>
                        @include('staff-peoples.add_modal')

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">@lang('lang.staff peoples')</h4>

                                <div class="table-responsive">
                                    <table id="datatable" class="table table-bordered"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>@lang('lang.userName')</th>
                                                <th>@lang('lang.Image')</th>
                                                <th>@lang('lang.Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($items as $item)
                                                <tr>
                                                    <td>{{ $item->name }}</td>
                                                    <td><img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                                                            class="img-fluid" style="width: 50px; height: auto;"></td>
                                                    <td>
                                                        <div class="d-flex flex-column flex-md-row gap-2">
                                                            <button type="button" class="btn btn-primary"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#categoryModal{{ $item->id }}">
                                                                <i class="fas fa-edit"></i>
                                                            </button>

                                                            <button type="button" class="btn btn-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteCategoryModal{{ $item->id }}">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>


                                                        </div>
                                                    </td>

                                                </tr>
                                                @include('staff-peoples.edit_modal', ['item' => $item])
                                                @include('staff-peoples.delete_modal', ['item' => $item])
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
        $('#datatable').DataTable({
            ordering: false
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

    </script>
    <link rel="stylesheet" href="https://unpkg.com/@yaireo/tagify/dist/tagify.css">
    <script src="https://unpkg.com/@yaireo/tagify"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // استخدم الـ id الخاص بالعنصر، هنا بنعمل تهيئة لكل input tags-input لو فيه أكثر من واحد
            document.querySelectorAll('.tags-input').forEach(function(input) {
                // اعمل Tagify على العنصر
                var tagify = new Tagify(input);

                // بعد تهيئة tagify نقرأ القيمة الأولية من الـ value ونضعها ك tags
                try {
                    var initialData = JSON.parse(input.value);
                    tagify.addTags(initialData);
                } catch (e) {
                    // لو مفيش بيانات أو خطأ في JSON
                    console.log('No initial tags or invalid JSON');
                }
            });
        });
    </script>
@endpush
