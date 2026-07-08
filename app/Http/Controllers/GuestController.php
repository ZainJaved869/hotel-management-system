<?php
namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GuestController extends Controller
{
    /**
     * Display a listing of guests.
     */
   public function index(Request $request)
{
    $query = Guest::query();

    // Search functionality
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('first_name', 'LIKE', "%{$search}%")
              ->orWhere('last_name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('phone', 'LIKE', "%{$search}%");
        });
    }

    $guests = $query->latest()->paginate(15);
    return view('guests.index', compact('guests'));
}

    /**
     * Show the form for creating a new guest.
     */
    public function create()
    {
        return view('guests.create');
    }

    /**
     * Store a newly created guest.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:guests',
            'phone'      => 'nullable|string|max:20',
            'national_id'=> 'nullable|string|max:50',
            'address'    => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'is_vip'     => 'sometimes|boolean',
            'notes'      => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $guest = Guest::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'national_id'=> $request->national_id,
            'address'    => $request->address,
            'emergency_contact' => $request->emergency_contact,
            'is_vip'     => $request->has('is_vip'),
            'notes'      => $request->notes,
        ]);

        return redirect()->route('guests.index')
            ->with('success', 'Guest created successfully.');
    }

    /**
     * Display the specified guest.
     */
    public function show(Guest $guest)
    {
        return view('guests.show', compact('guest'));
    }

    /**
     * Show the form for editing the specified guest.
     */
    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    /**
     * Update the specified guest.
     */
    public function update(Request $request, Guest $guest)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:guests,email,' . $guest->id,
            'phone'      => 'nullable|string|max:20',
            'national_id'=> 'nullable|string|max:50',
            'address'    => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'is_vip'     => 'sometimes|boolean',
            'notes'      => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $guest->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'national_id'=> $request->national_id,
            'address'    => $request->address,
            'emergency_contact' => $request->emergency_contact,
            'is_vip'     => $request->has('is_vip'),
            'notes'      => $request->notes,
        ]);

        return redirect()->route('guests.index')
            ->with('success', 'Guest updated successfully.');
    }

    /**
     * Remove the specified guest.
     */
    public function destroy(Guest $guest)
    {
        $guest->delete();
        return redirect()->route('guests.index')
            ->with('success', 'Guest deleted successfully.');
    }
}