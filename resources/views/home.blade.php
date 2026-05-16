@extends('layouts.app')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            {{-- ===== STATISTICS CARDS ===== --}}
            <div class="row g-3 mb-4">
                @php
                    $cards = [
                        ['id'=>1,'key'=>'users','value'=>$usersCount,'color'=>'#556ee6','icon'=>'mdi-account-multiple'],
                        ['id'=>2,'key'=>'categories','value'=>$categoryCount,'color'=>'#34c38f','icon'=>'mdi-tag-multiple'],
                        ['id'=>3,'key'=>'bookings','value'=>$bookingCount,'color'=>'#f46a6a','icon'=>'mdi-cart-outline'],
                        ['id'=>4,'key'=>'messages','value'=>$contactUsCount,'color'=>'#f1b44c','icon'=>'mdi-email-outline'],
                        ['id'=>5,'key'=>'institutes','value'=>$institutesCount,'color'=>'#50a5f1','icon'=>'mdi-domain'],
                        ['id'=>6,'key'=>'trips','value'=>$tripsCount,'color'=>'#f6a00f','icon'=>'mdi-airplane'],
                        ['id'=>7,'key'=>'tripItems','value'=>$tripItemsCount,'color'=>'#9b5de5','icon'=>'mdi-map-marker-path'],
                        ['id'=>8,'key'=>'courses','value'=>$coursesCount ?? 0,'color'=>'#ff6b6b','icon'=>'mdi-school'], // كارت جديد عدد الدورات
                    ];
                @endphp

                @foreach ($cards as $card)
                    <div class="col-xl-3 col-sm-6">
                        <div class="card dashboard-card h-100">
                            <div class="card-body py-2 px-3 d-flex align-items-center">
                                <div class="me-3">
                                    <i class="mdi {{ $card['icon'] }} display-6" style="color: {{ $card['color'] }}"></i>
                                </div>
                                <div>
                                    <p class="mb-1 small text-muted">@lang('lang.' . $card['key'])</p>
                                    <h5 class="mb-0">{{ $card['value'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ===== CHARTS ROW ===== --}}
            <div class="row">

                {{-- Line Chart: Bookings per Month --}}
                <div class="col-xl-6">
                    <div class="card" style="min-height: 700px;">
                        <div class="card-body">
                            <h5 class="card-title mb-3">@lang('lang.bookingStatistics')</h5>
                            <div id="booking-chart" class="apex-charts"></div>
                        </div>
                    </div>
                </div>

                {{-- Bar Chart: Institutes & Trips --}}
                <div class="col-xl-6">
                    <div class="card" style="min-height: 700px;">
                        <div class="card-body">
                            <h5 class="card-title mb-3">@lang('lang.instituteTripStats')</h5>
                            <div id="institute-trip-chart" class="apex-charts"></div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

{{-- ApexCharts --}}
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ===== Radial Charts for Cards =====
    const radialOptions = (value, color) => ({
        chart: { height: 70, type: 'radialBar', sparkline: { enabled: true } },
        series: [value],
        colors: [color],
        plotOptions: {
            radialBar: {
                hollow: { size: '60%' },
                dataLabels: { name: { show: false }, value: { show: true, fontSize: '18px', fontWeight: 700, color: '#000' } }
            }
        },
        tooltip: { enabled: false }
    });

    const cards = @json($cards);
    cards.forEach(card => {
        new ApexCharts(document.querySelector("#radialchart-" + card.id), radialOptions(card.value, card.color)).render();
    });

    // ===== Line Chart: Bookings per Month =====
    new ApexCharts(
        document.querySelector("#booking-chart"),
        {
            chart: { type: 'line', height: 400, toolbar: { show: false } },
            series: [{ name: "@lang('lang.Bookings')", data: @json($bookingData) }],
            xaxis: { categories: @json($months) },
            stroke: { curve: 'smooth', width: 3 },
            colors: ['#556ee6']
        }
    ).render();

    // ===== Bar Chart: Institutes & Trips & Courses =====
    new ApexCharts(
        document.querySelector("#institute-trip-chart"),
        {
            chart: { type: 'bar', height: 400, toolbar: { show: false } },
            series: [{
                name: "@lang('lang.Count')",
                data: [@json($institutesCount), @json($tripsCount), @json($tripItemsCount), @json($coursesCount ?? 0)]
            }],
            xaxis: { categories: ["@lang('lang.Institutes')","@lang('lang.Trips')","@lang('lang.Trip Items')","@lang('lang.Courses')"] },
            colors: ['#50a5f1', '#f6a00f', '#9b5de5', '#ff6b6b'],
            plotOptions: { bar: { borderRadius: 4, horizontal: false } }
        }
    ).render();
});
</script>

<style>
.dashboard-card { min-height: 90px; }
.dashboard-card .apexcharts-canvas { margin-top: -5px; }
</style>
@endsection
