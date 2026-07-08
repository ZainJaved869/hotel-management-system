<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\CheckIn;
use App\Models\CheckOut;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // Dashboard overview stats
        $stats = [
            'total_rooms' => Room::count(),
            'available_rooms' => Room::where('status', 'available')->count(),
            'occupied_rooms' => Room::where('status', 'occupied')->count(),
            'total_bookings' => Booking::count(),
            'total_guests' => Guest::count(),
            'total_revenue' => Invoice::where('status', 'paid')->sum('total_payable'),
            'today_checkins' => Booking::whereDate('check_in', today())->count(),
            'today_checkouts' => Booking::whereDate('check_out', today())->count(),
        ];

        // Monthly booking chart data
        $monthlyBookings = Booking::whereYear('created_at', date('Y'))
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        $months = [];
        $counts = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('M', mktime(0, 0, 0, $i, 1));
            $counts[] = $monthlyBookings->get($i, 0);
        }

        // Monthly revenue chart
        $monthlyRevenue = Invoice::where('status', 'paid')
            ->whereYear('created_at', date('Y'))
            ->selectRaw('MONTH(created_at) as month, SUM(total_payable) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $revenueData = [];
        for ($i = 1; $i <= 12; $i++) {
            $revenueData[] = $monthlyRevenue->get($i, 0);
        }

        return view('reports.index', compact('stats', 'months', 'counts', 'revenueData'));
    }

    // Revenue Reports
    public function revenue(Request $request)
    {
        $year = $request->get('year', date('Y'));

        $monthlyRevenue = Invoice::where('status', 'paid')
            ->whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, SUM(total_payable) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $revenueData = [];
        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('M', mktime(0, 0, 0, $i, 1));
            $revenueData[] = $monthlyRevenue->get($i, 0);
        }

        $totalRevenue = array_sum($revenueData);
        $years = range(date('Y'), date('Y') - 5);

        return view('reports.revenue', compact('revenueData', 'months', 'totalRevenue', 'year', 'years'));
    }

    // Occupancy Report
    public function occupancy(Request $request)
    {
        $year = $request->get('year', date('Y'));

        $occupancy = Booking::whereYear('check_in', $year)
            ->selectRaw('MONTH(check_in) as month, COUNT(*) as total, COUNT(CASE WHEN status IN ("checked_in", "checked_out") THEN 1 END) as occupied')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $months = [];
        $totalBookings = [];
        $occupiedCounts = [];
        $occupancyRates = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('M', mktime(0, 0, 0, $i, 1));
            $monthData = $occupancy->firstWhere('month', $i);
            $totalBookings[] = $monthData->total ?? 0;
            $occupiedCounts[] = $monthData->occupied ?? 0;
            $total = $monthData->total ?? 0;
            $occupied = $monthData->occupied ?? 0;
            $occupancyRates[] = $total > 0 ? round(($occupied / $total) * 100, 2) : 0;
        }

        $averageOccupancy = count($occupancyRates) > 0 ? round(array_sum($occupancyRates) / count($occupancyRates), 2) : 0;
        $years = range(date('Y'), date('Y') - 5);

        return view('reports.occupancy', compact('months', 'occupancyRates', 'totalBookings', 'occupiedCounts', 'averageOccupancy', 'year', 'years'));
    }

    // Bookings Report
    public function bookings(Request $request)
    {
        $year = $request->get('year', date('Y'));

        $bookingsByMonth = Booking::whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count, 
                         SUM(CASE WHEN status = "confirmed" THEN 1 ELSE 0 END) as confirmed,
                         SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending,
                         SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelled')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $months = [];
        $total = [];
        $confirmed = [];
        $pending = [];
        $cancelled = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('M', mktime(0, 0, 0, $i, 1));
            $monthData = $bookingsByMonth->firstWhere('month', $i);
            $total[] = $monthData->count ?? 0;
            $confirmed[] = $monthData->confirmed ?? 0;
            $pending[] = $monthData->pending ?? 0;
            $cancelled[] = $monthData->cancelled ?? 0;
        }

        $totalBookings = array_sum($total);
        $years = range(date('Y'), date('Y') - 5);

        return view('reports.bookings', compact('months', 'total', 'confirmed', 'pending', 'cancelled', 'totalBookings', 'year', 'years'));
    }

    // Guests Report
    public function guests(Request $request)
    {
        $year = $request->get('year', date('Y'));

        $guestsByMonth = Guest::whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        $months = [];
        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('M', mktime(0, 0, 0, $i, 1));
            $data[] = $guestsByMonth->get($i, 0);
        }

        $totalGuests = Guest::count();
        $vipGuests = Guest::where('is_vip', true)->count();
        $years = range(date('Y'), date('Y') - 5);

        return view('reports.guests', compact('months', 'data', 'totalGuests', 'vipGuests', 'year', 'years'));
    }

    // Rooms Report
    public function rooms(Request $request)
    {
        $statusCounts = Room::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $roomTypes = Room::selectRaw('room_type, COUNT(*) as count')
            ->groupBy('room_type')
            ->pluck('count', 'room_type');

        $totalRooms = Room::count();
        $averagePrice = Room::avg('price_per_night');

        return view('reports.rooms', compact('statusCounts', 'roomTypes', 'totalRooms', 'averagePrice'));
    }

    // Export – simple CSV (example)
    public function export($type)
    {
        // This is a placeholder – you can implement full Excel/PDF export later
        return redirect()->back()->with('info', 'Export feature coming soon.');
    }
}