<?php
namespace App\Http\Controllers;

use App\Models\RestaurantOrder;
use App\Models\RestaurantOrderItem;
use App\Models\RestaurantTable;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RestaurantOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = RestaurantOrder::with(['guest', 'room', 'table', 'items']);

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('guest', function ($g) use ($search) {
                      $g->where('first_name', 'LIKE', "%{$search}%")
                        ->orWhere('last_name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Filter by order type
        if ($request->has('order_type') && !empty($request->order_type)) {
            $query->where('order_type', $request->order_type);
        }

        $orders = $query->latest()->paginate(15);
        return view('restaurant.index', compact('orders'));
    }

    public function create()
    {
        $guests = Guest::all();
        $rooms = Room::all();
        $tables = RestaurantTable::where('status', 'available')->get();
        return view('restaurant.create', compact('guests', 'rooms', 'tables'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'guest_id'      => 'nullable|exists:guests,id',
            'room_id'       => 'nullable|exists:rooms,id',
            'table_id'      => 'nullable|exists:restaurant_tables,id',
            'order_type'    => 'required|in:dine_in,takeaway,room_service',
            'status'        => 'required|in:pending,preparing,ready,served,paid,cancelled',
            'items'         => 'required|array|min:1',
            'items.*.name'  => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'notes'         => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $subtotal = 0;
        $itemsData = [];
        foreach ($request->items as $item) {
            $totalPrice = $item['quantity'] * $item['price'];
            $subtotal += $totalPrice;
            $itemsData[] = [
                'item_name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'total_price' => $totalPrice,
                'special_instructions' => $item['instructions'] ?? null,
            ];
        }

        $tax = $subtotal * 0.10; // 10% tax
        $total = $subtotal + $tax;

        $order = RestaurantOrder::create([
            'guest_id'      => $request->guest_id,
            'room_id'       => $request->room_id,
            'table_id'      => $request->table_id,
            'order_number'  => RestaurantOrder::generateOrderNumber(),
            'order_type'    => $request->order_type,
            'status'        => $request->status,
            'subtotal'      => $subtotal,
            'tax'           => $tax,
            'discount'      => $request->discount ?? 0,
            'total'         => $total,
            'notes'         => $request->notes,
        ]);

        // Create order items
        foreach ($itemsData as $itemData) {
            $order->items()->create($itemData);
        }

        // Update table status if dine-in
        if ($request->order_type === 'dine_in' && $request->table_id) {
            RestaurantTable::find($request->table_id)->update(['status' => 'occupied']);
        }

        return redirect()->route('restaurant.index')
            ->with('success', "Order {$order->order_number} created successfully.");
    }

    public function show(RestaurantOrder $restaurantOrder)
    {
        return view('restaurant.show', compact('restaurantOrder'));
    }

    public function edit(RestaurantOrder $restaurantOrder)
    {
        $guests = Guest::all();
        $rooms = Room::all();
        $tables = RestaurantTable::all();
        return view('restaurant.edit', compact('restaurantOrder', 'guests', 'rooms', 'tables'));
    }

    public function update(Request $request, RestaurantOrder $restaurantOrder)
    {
        $validator = Validator::make($request->all(), [
            'guest_id'      => 'nullable|exists:guests,id',
            'room_id'       => 'nullable|exists:rooms,id',
            'table_id'      => 'nullable|exists:restaurant_tables,id',
            'order_type'    => 'required|in:dine_in,takeaway,room_service',
            'status'        => 'required|in:pending,preparing,ready,served,paid,cancelled',
            'notes'         => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $restaurantOrder->update($request->all());

        return redirect()->route('restaurant.index')
            ->with('success', 'Order updated successfully.');
    }

    public function destroy(RestaurantOrder $restaurantOrder)
    {
        // Free table if dine-in
        if ($restaurantOrder->order_type === 'dine_in' && $restaurantOrder->table_id) {
            RestaurantTable::find($restaurantOrder->table_id)->update(['status' => 'available']);
        }
        $restaurantOrder->delete();
        return redirect()->route('restaurant.index')
            ->with('success', 'Order deleted.');
    }

    public function updateStatus(Request $request, RestaurantOrder $restaurantOrder)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,ready,served,paid,cancelled'
        ]);

        $restaurantOrder->update(['status' => $request->status]);

        // If order is paid, free table
        if ($request->status === 'paid' && $restaurantOrder->order_type === 'dine_in' && $restaurantOrder->table_id) {
            RestaurantTable::find($restaurantOrder->table_id)->update(['status' => 'available']);
        }

        return redirect()->route('restaurant.index')
            ->with('success', 'Order status updated.');
    }

    public function tables()
{
    $tables = RestaurantTable::all();
    return view('restaurant.tables', compact('tables'));
}

public function updateTableStatus(Request $request, RestaurantTable $table)
{
    $request->validate([
        'status' => 'required|in:available,reserved,occupied'
    ]);
    $table->update(['status' => $request->status]);
    return redirect()->back()->with('success', 'Table status updated.');
}
}