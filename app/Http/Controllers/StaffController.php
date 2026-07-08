<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        // Only show users with staff roles (non-guest)
        $query = User::whereNotIn('role', ['guest']);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('position', 'LIKE', "%{$search}%");
            });
        }

        $staff = $query->latest()->paginate(15);
        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        $roles = ['admin', 'receptionist', 'manager', 'housekeeping', 'accountant'];
        return view('staff.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:8|confirmed',
            'role'      => 'required|in:admin,receptionist,manager,housekeeping,accountant',
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string',
            'hire_date' => 'nullable|date',
            'salary'    => 'nullable|numeric|min:0',
            'position'  => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'phone'     => $request->phone,
            'address'   => $request->address,
            'hire_date' => $request->hire_date,
            'salary'    => $request->salary,
            'position'  => $request->position,
            'is_active' => true,
        ]);

        return redirect()->route('staff.index')
            ->with('success', "Staff member {$user->name} created successfully.");
    }

    public function show(User $staff)
    {
        return view('staff.show', compact('staff'));
    }

    public function edit(User $staff)
    {
        $roles = ['admin', 'receptionist', 'manager', 'housekeeping', 'accountant'];
        return view('staff.edit', compact('staff', 'roles'));
    }

    public function update(Request $request, User $staff)
    {
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $staff->id,
            'role'      => 'required|in:admin,receptionist,manager,housekeeping,accountant',
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string',
            'hire_date' => 'nullable|date',
            'salary'    => 'nullable|numeric|min:0',
            'position'  => 'nullable|string|max:255',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $staff->update([
            'name'      => $request->name,
            'email'     => $request->email,
            'role'      => $request->role,
            'phone'     => $request->phone,
            'address'   => $request->address,
            'hire_date' => $request->hire_date,
            'salary'    => $request->salary,
            'position'  => $request->position,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('staff.index')
            ->with('success', "Staff member updated successfully.");
    }

    public function destroy(User $staff)
    {
        $staff->delete();
        return redirect()->route('staff.index')
            ->with('success', 'Staff member deleted.');
    }
}