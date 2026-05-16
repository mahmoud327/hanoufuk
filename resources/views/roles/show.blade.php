@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'Order Details'])
    @include('partials.head-css')
@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">@lang('lang.Roles')</h4>
                                <div class="col-lg-4">
                                    <ul id="treeview1">
                                        <li><a href="#">{{ $role->name }}</a>
                                            <ul>
                                                @if(!empty($rolePermissions))
                                                @foreach($rolePermissions as $v)
                                                <li>{{ $v->name }}</li>
                                                @endforeach
                                                @endif
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
