<?php
// app/Http/Controllers/ReportController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserBookingSalon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function salesReport(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $report = UserBookingSalon::select(
                DB::raw('COUNT(*) as sales_qty'),
                DB::raw('SUM(price) as gross_total')
            )
            ->whereDate('booking_date', $date)
            ->get();

        return view('reports.sales', compact('report', 'date'));
    }
}
