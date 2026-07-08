<?php
namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Unified stats – same for everyone
        $roomStats = [
            'total'       => Room::count(),
            'available'   => Room::where('status', 'available')->count(),
            'occupied'    => Room::where('status', 'occupied')->count(),
            'reserved'    => Room::where('status', 'reserved')->count(),
            'maintenance' => Room::where('status', 'maintenance')->count(),
            'cleaning'    => Room::where('status', 'cleaning')->count(),
        ];
        $totalBookings   = Booking::count();
        $totalGuests     = Guest::count();
        $totalRevenue    = Invoice::where('status', 'paid')->sum('total_payable');
        $recentBookings  = Booking::with(['room', 'guest'])->latest()->take(10)->get();
        $recentGuests    = Guest::latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'roomStats', 'totalBookings', 'totalGuests',
            'totalRevenue', 'recentBookings', 'recentGuests'
        ));
    }
}