{{-- resources/views/reports/sales.blade.php --}}
@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'Sales Report'])
    @include('partials.head-css')
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <h4 class="card-title">📊 Daily Sales Report</h4>

            <!-- Date Filter Form -->
            <form method="GET" action="{{ route('reports.sales') }}" class="mb-4">
                <div class="row">
                    <div class="col-md-4">
                        <input type="date" name="date" class="form-control"
                               value="{{ $date }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>
            </form>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="salesTable" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sales Qty</th>
                                    <th>Gross Total (SAR)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($report as $row)
                                    <tr>
                                        <td>{{ $row->sales_qty }}</td>
                                        <td>SAR {{ number_format($row->gross_total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">
                                            No sales found for this date.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#salesTable').DataTable({
        ordering: false
    });
</script>
@endpush
