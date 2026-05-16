@extends('layouts.app')

@section('content')
    <div class="main-content">
        <div class="page-content">

            <div class="container-fluid">
                <div class="row">

                    @if (session()->has('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif



                    <div class="container-fluid">

                        <a href="{{ route('institutes.create') }}" class="btn btn-success mb-3">
                            + @lang('lang.Add Institute')
                        </a>

                        <div class="card">
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                           <th>#</th> {{-- الرقم التسلسلي --}}

                                            <th>@lang('lang.Image')</th>
                                            <th>@lang('lang.Name')</th>
                                            <th>@lang('lang.Actions')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                     @foreach ($institutes as $index => $institute)
                                            <tr>
                                                  <td>{{ ($institutes->currentPage() - 1) * $institutes->perPage() + $index + 1 }}</td>
 
                                                <td>
                                                    <img src="{{ $institute->getFirstMediaUrl('main_image') }}"
                                                        width="70">
                                                </td>
                                                <td>
                                                    {{ $institute->getTranslation('name', app()->getLocale()) }}
                                                </td>
                                                <td class="d-flex gap-1">
                                                    <!-- زر التعديل -->
                                                    <a href="{{ route('institutes.edit', $institute->id) }}"
                                                        class="btn btn-primary btn-sm d-flex align-items-center justify-content-center"
                                                        style="width: 35px; height: 35px; padding: 0;">
                                                        <i class="fas fa-edit"></i>
                                                    </a>

                                                    <!-- زر الحذف -->
                                                    <form method="POST"
                                                        action="{{ route('institutes.destroy', $institute->id) }}"
                                                        class="delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button
                                                            class="btn btn-danger btn-sm d-flex align-items-center justify-content-center"
                                                            style="width: 35px; height: 35px; padding: 0;">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{ $institutes->links()}}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const deleteForms = document.querySelectorAll('.delete-form');

        deleteForms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // منع الفورم من الإرسال مباشرة

                Swal.fire({
                    title: '@lang('lang.Are you sure?')',
                    text: "@lang('lang.This action cannot be undone!')",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: '@lang('lang.Yes, delete it!')',
                    cancelButtonText: '@lang('lang.Cancel')'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); // لو وافق المستخدم، يتم إرسال الفورم
                    }
                });
            });
        });
    });
</script>
