@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'Edit Salon'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" rel="stylesheet">
@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">@lang('lang.Edit Salon')</h5>
                                <p class="card-title-desc">Edit the details of the salon.</p>

                                <form class="form-horizontal" action="{{ route('roles.update', $role->id) }}"
                                    method="post" enctype="multipart/form-data">
                                    @method('put')
                                    @csrf
                                    <fieldset class="content-group">
                                        <legend class="text-bold"></legend>
                                        <div class="col-lg-12">




                                            <div class="col-lg-12">
                                                <div class="form-group ">
                                                    <label for="profile-ar[title]" class="control-label col-lg-2">اسم
                                                        الصلاحيه</label>
                                                    <div class="col-lg-10" id="cp2" style="border: none">
                                                        <input
                                                            class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                                            type="text" name="name" value="{{ $role->name }}"
                                                            required>


                                                    </div>
                                                </div>
                                            </div>



                                            <div class="col-lg-12">
                                                <div class="form-group ">
                                                    <label for="profile-services" class="control-label col-lg-2">
                                                        الصلاحيات</label>
                                                    <div class="col-lg-10">
                                                        <ul id="treeview1">
                                                            <th><input name="select_all" id="delete_all" type="checkbox"
                                                                    onclick="CheckAll('box1', this)" /></th>

                                                            @foreach ($permission as $value)
                                                                <br>
                                                                <label style="font-size: 16px;">

                                                                    <td><input id="cat-box" type="checkbox"
                                                                            name="permission[]"
                                                                            @if (in_array($value->id, $rolePermissions)) checked @endif
                                                                            value="{{ $value->id }}" class="box1"></td>

                                                                    {{ $value->name }}
                                                                </label>
                                                            @endforeach


                                                        </ul>
                                                        <span
                                                            class="select2 select2-container select2-container--default select2-container--below"
                                                            dir="rtl" style="width: 100%;">
                                                            <span class="selection"><span
                                                                    class="select2-selection select2-selection--single"
                                                                    role="combobox" aria-haspopup="true"
                                                                    aria-expanded="false" tabindex="0"
                                                                    aria-labelledby="select2-profile-services-container">
                                                                    <span class="select2-selection__rendered"
                                                                        id="select2-profile-services-container"
                                                                        title=""></span><span
                                                                        class="select2-selection__arrow"
                                                                        role="presentation"><b role="presentation"></b>
                                                                    </span></span></span><span class="dropdown-wrapper"
                                                                aria-hidden="true">
                                                            </span></span>
                                                    </div>
                                                </div>
                                            </div>




                                            <div class="clearfix"></div>
                                            <hr />
                                            <div class="text-right">

                                                <button type="submit" class="btn btn-primary">
                                                    حفظ
                                                    <i class="icon-arrow-left13 position-right"></i>
                                                </button>
                                            </div>
                                    </fieldset>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        function CheckAll(className, elem) {
            var elements = document.getElementsByClassName(className);
            var l = elements.length;
            if (elem.checked) {
                for (var i = 0; i < l; i++) {
                    elements[i].checked = true;
                }
            } else {
                for (var i = 0; i < l; i++) {
                    elements[i].checked = false;
                }
            }
        }
    </script>

    <style>
        #salonImageDropzone {
            display: flex;
            flex-wrap: wrap;
            /* لتمكين الصفوف عند امتلاء الصف الأول */
            gap: 10px;
            /* تباعد بين الصور */
            justify-content: flex-start;
            /* لمحاذاة الصور في الصف */
        }

        .dropzone {
            border: 1px dashed #007bff;
            padding: 20px;
            border-radius: 10px;
            background: #f9f9f9;
        }



        .dz-filename,
        .dz-details,
        .dz-success-mark,
        .dz-error-mark {
            display: none;
        }
    </style>
@endpush
