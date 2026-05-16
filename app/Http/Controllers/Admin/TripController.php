<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Http\Request;
use App\Models\TripItem;

class TripController extends Controller
{
    public function index()
    {
        $trips = Trip::latest()->paginate(10);
                $tripItems = TripItem::get(); // لازم للـ select في modal

        return view('trips.index', compact('trips','tripItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_en'        => 'required|string|max:255',
            'name_ar'        => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'country'        => 'nullable|string|max:255',
        ]);

        $trip = new Trip();
        $trip->setTranslations('name', [
            'en' => $request->name_en,
            'ar' => $request->name_ar,
        ]);
        $trip->setTranslations('description', [
            'en' => $request->description_en ?? '',
            'ar' => $request->description_ar ?? '',
        ]);
        $trip->save();
           if ($request->filled('trip_items')) {
            $trip->tripItems()->sync($request->trip_items);
        }
        
        if ($request->hasFile('image')) {
            $trip->addMediaFromRequest('image')->toMediaCollection('trip');
                        refreshPublicStorage();

        }

        return redirect()->route('trips.index')->with('success', __('lang.Trip added successfully'));
    }

    public function edit($id)
    {
                $trip=Trip::find($id);

        return view('trips.edit_modal', compact('trip'));
    }

    public function update(Request $request,$id)
    {
        $trip=Trip::find($id);
        $request->validate([
            'name_en'        => 'required|string|max:255',
            'name_ar'        => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'country'        => 'nullable|string|max:255',
        ]);

        $trip->setTranslations('name', [
            'en' => $request->name_en,
            'ar' => $request->name_ar,
        ]);
        $trip->setTranslations('description', [
            'en' => $request->description_en ?? '',
            'ar' => $request->description_ar ?? '',
        ]);
                $trip->tripItems()->sync($request->trip_items ?? []);

        $trip->save();

        if ($request->hasFile('image')) {
            $trip->clearMediaCollection('trip'); // مسح الصورة القديمة
            $trip->addMediaFromRequest('image')->toMediaCollection('trip');
            refreshPublicStorage();
        }

        return redirect()->route('trips.index')->with('success', __('lang.Trip updated successfully'));
    }

    public function destroy(Trip $trip)
    {
        $trip->delete();
        return redirect()->route('trips.index')->with('success', __('lang.Trip deleted successfully'));
    }
}
