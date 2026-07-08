<?php
namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'hotel_name'      => 'required|string|max:255',
            'address'         => 'nullable|string',
            'phone'           => 'nullable|string|max:20',
            'currency'        => 'required|string|max:10',
            'timezone'        => 'required|string|max:50',
            'tax_rate'        => 'required|numeric|min:0|max:100',
            'email_api'       => 'nullable|string|max:255',
            'sms_api'         => 'nullable|string|max:255',
            'payment_gateway' => 'nullable|string|max:255',
            'theme'           => 'required|in:dark,light',
            'check_in_time'   => 'required|string|max:10',
            'check_out_time'  => 'required|string|max:10',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('settings', 'public');
            Setting::set('logo', $path);
        }

        return redirect()->route('settings.index')
            ->with('success', 'Settings updated successfully.');
    }
}