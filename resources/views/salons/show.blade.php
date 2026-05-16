@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Sidebar Toggle Button -->
    <button id="toggleSidebar" class="btn btn-secondary mt-3"></button>

    <div class="row">
        <!-- Sidebar -->
        <div id="sidebar" class="col-md-2 d-md-block bg-light sidebar">
            <!-- Sidebar content here -->
        </div>

        <!-- Main Content -->
        <div id="mainContent" class="col-md-10 ml-auto">
            <div class="container my-5">
                <!-- Salon Main Information -->
                <div class="row">
                    <div class="col-md-6">
                        <img src="{{ $salon->main_image }}" class="img-fluid rounded mb-3" alt="{{ $salon->name }}">
                    </div>
                    <div class="col-md-6">
                        <h2>{{ $salon->name }}</h2>
                        <p>{{ $salon->description }}</p>
                        <p><strong>@lang('lang.Location'):-</strong> {{ $salon->location }}</p>
                        <p><strong>@lang('lang.Category'):-</strong> {{ optional($salon->category)->name ?? 'N/A' }}</p>
                        <p><strong>@lang('lang.Ratings'):-</strong> {{ $salon->rates }} / 5</p>
                        <p><strong>@lang('lang.Views'):-</strong> {{ $salon->views }}</p>
                    </div>
                </div>

                                <!-- Additional Images Gallery -->
                                <div class="my-4">
                                    <h4>@lang('lang.Gallery')</h4>
                                    <div class="d-flex flex-wrap">
                                        @foreach ($salon->allImages as $image)
                                            <img src="{{ $image['original'] }}" class="img-thumbnail me-2 mb-2" style="width: 150px; height: auto;">
                                        @endforeach
                                    </div>
                                </div>



                <div class="my-4">
                    <h4>@lang('lang.Services Offered')</h4>
                    <ul class="list-group">
                        @foreach ($salon->services as $service)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $service->name }}</strong>
                                    <span class="text-muted">({{ optional($service->category)->name }})</span>
                                </div>
                                <span>${{ $service->price }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="my-4">
                    <h4>@lang('lang.Available Times')</h4>
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>@lang('lang.Day')</th>
                                <th>@lang('lang.Time')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($salon->availableTimes as $time)
                                <tr>
                                    <td>{{ $time->day }}</td>
                                    <td>{{ $time->time }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Staff Members -->
                <div class="my-4">
                    <h4>@lang('lang.Staff Members')</h4>
                    <ul class="list-group">
                        @foreach ($salon->staffPeoples as $staff)
                            <li class="list-group-item">{{ $staff->name }}</li>
                        @endforeach
                    </ul>
                </div>

                <!-- Additional content here -->
            </div>
        </div>
    </div>
</div>

<!-- Optional Sidebar Styling and Toggle Script -->
<style>
    /* Sidebar Styling */
    #sidebar {
        transition: transform 0.3s ease;
    }
    #sidebar.hidden {
        transform: translateX(-100%);
    }
    /* Content Margin Adjustment */
    #mainContent {
        transition: margin-left 0.3s ease;
    }
</style>

<script>
    document.getElementById("toggleSidebar").addEventListener("click", function() {
        const sidebar = document.getElementById("sidebar");
        const mainContent = document.getElementById("mainContent");

        sidebar.classList.toggle("hidden");
        mainContent.classList.toggle("col-md-12");
        mainContent.classList.toggle("col-md-10");
    });
</script>
@endsection
