<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstituteAirportPickup;
use Illuminate\Http\Request;

class PickupsController extends Controller
{
    public function index()
    {
        $pickups = InstituteAirportPickup::latest()->paginate(10);
        return view('pickups.index', compact('pickups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'price'    => 'required|numeric',
        ]);

        $pickup = new InstituteAirportPickup();
        $pickup->setTranslations('title', [
            'en' => $request->title_en,
            'ar' => $request->title_ar,
        ]);
        $pickup->setTranslations('description', [
            'en' => $request->description_en ?? '',
            'ar' => $request->description_ar ?? '',
        ]);
        $pickup->price = $request->price;
        $pickup->save();

        return redirect()->route('pickups.index')->with('success', __('lang.Pickup added successfully'));
    }

    public function edit(InstituteAirportPickup $pickup)
    {
        return view('pickups.edit_modal', compact('pickup'));
    }

    public function update(Request $request, InstituteAirportPickup $pickup)
    {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'price'    => 'required|numeric',
        ]);

        $pickup->setTranslations('title', [
            'en' => $request->title_en,
            'ar' => $request->title_ar,
        ]);
        $pickup->setTranslations('description', [
            'en' => $request->description_en ?? '',
            'ar' => $request->description_ar ?? '',
        ]);
        $pickup->price = $request->price;
        $pickup->save();

        return redirect()->route('pickups.index')->with('success', __('lang.Pickup updated successfully'));
    }

    public function destroy(InstituteAirportPickup $pickup)
    {
        $pickup->delete();
        return redirect()->route('pickups.index')->with('success', __('lang.Pickup deleted successfully'));
    }
}
