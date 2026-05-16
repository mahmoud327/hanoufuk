<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SalonAvailableTime;
use App\Models\User;
use Illuminate\Http\Request;

class AvailableTimeController extends Controller
{
    public function index(Request $request, $id = null)
    {
        $workingHours = SalonAvailableTime::where('salon_id', auth()->user()->salon_id)->get();
        return view('available-times.create', compact('workingHours'));
    }
    public function store(Request $request)
    {
        $workingHours = $request->input('working_hours'); // جميع الأوقات لكل الأيام
        foreach ($workingHours as $day => $times) {
            if (!empty($times['from']) && !empty($times['to'])) {
                SalonAvailableTime::updateOrCreate(
                    ['salon_id' => auth()->user()->salon_id, 'day' => ucfirst($day)],
                    [
                        'from_time' => $times['from'],
                        'to_time' => $times['to'],
                        'time' => $times['from'] . '-' . $times['to'],
                        'is_closed' => isset($times['is_closed']) ? 1 : 0,
                    ]
                );
            }
        }
        return back()->with('message', __('lang.data_saved'));
    }
    public function destroy($id)
    {
        SalonAvailableTime::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function update(Request $request, $id)
    {

        $service = SalonAvailableTime::findOrFail($id);
        $service->time = $request->from_time . '-' . $request->to_time;
        $service->from_time = $request->from_time ;
        $service->to_time = $request->to_time ;
        $service->day = $request->day;
        $service->save();
        return back()->with('message', __('lang.data_saved'));
    }
}
