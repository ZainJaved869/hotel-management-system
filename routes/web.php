    <?php

    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\RoomController;
    use App\Http\Controllers\BookingController;
    use App\Http\Controllers\GuestController;
    use App\Http\Controllers\InvoiceController;
    use App\Http\Controllers\CheckInController;
    use App\Http\Controllers\CheckOutController;
    use App\Http\Controllers\PaymentController;
    use App\Http\Controllers\CleaningController;
    use App\Http\Controllers\RestaurantOrderController;
    use App\Http\Controllers\MaintenanceController;
    use App\Http\Controllers\InventoryController;
    use App\Http\Controllers\SupplierController;
    use App\Http\Controllers\StaffController;
    use App\Http\Controllers\ReportController;
    use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
    // =============================================
    // PUBLIC ROUTES (no authentication required)
    // =============================================
    Route::get('/', [AuthController::class, 'showSplash'])->name('splash');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    // =============================================
    // PROTECTED ROUTES (require authentication)
    // =============================================
    Route::middleware(['auth'])->group(function () {

        // Dashboard & Logout
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // ---------------------------
        // Room Management
        // ---------------------------
        Route::resource('rooms', RoomController::class);
        Route::patch('/rooms/{room}/status', [RoomController::class, 'updateStatus'])->name('rooms.update-status');
        Route::get('/rooms/search', [RoomController::class, 'search'])->name('rooms.search');

        // ---------------------------
        // Booking Management
        // ---------------------------
        Route::resource('bookings', BookingController::class);

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        // ---------------------------
        // Guest Management
        // ---------------------------
        Route::resource('guests', GuestController::class);

        // ---------------------------
        // Invoice Management
        // ---------------------------
        Route::resource('invoices', InvoiceController::class);

        // ---------------------------
        // Check-In / Check-Out
        // ---------------------------
        Route::resource('check-ins', CheckInController::class);
        Route::resource('check-outs', CheckOutController::class);

        // ---------------------------
        // Payments
        // ---------------------------
        Route::resource('payments', PaymentController::class);





        //
        // Reports Routes
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/revenue', [ReportController::class, 'revenue'])->name('revenue');
        Route::get('/occupancy', [ReportController::class, 'occupancy'])->name('occupancy');
        Route::get('/bookings', [ReportController::class, 'bookings'])->name('bookings');
        Route::get('/guests', [ReportController::class, 'guests'])->name('guests');
        Route::get('/rooms', [ReportController::class, 'rooms'])->name('rooms');
        Route::get('/export/{type}', [ReportController::class, 'export'])->name('export');
    });

        // ---------------------------
        // Cleaning
        // ---------------------------
        Route::resource('cleanings', CleaningController::class);

        // ---------------------------
        // Maintenance
        // ---------------------------
        Route::resource('maintenances', MaintenanceController::class);
        Route::patch('/maintenances/{maintenance}/status', [MaintenanceController::class, 'updateStatus'])->name('maintenances.update-status');

        // ---------------------------
        // Restaurant (all restaurant routes are inside auth group)
        // ---------------------------
        Route::prefix('restaurant')->name('restaurant.')->group(function () {

            // Order management – index and create come first
            Route::get('/', [RestaurantOrderController::class, 'index'])->name('index');
            Route::get('/create', [RestaurantOrderController::class, 'create'])->name('create');
            Route::post('/', [RestaurantOrderController::class, 'store'])->name('store');

            // --- Table routes – MUST come BEFORE the wildcard {restaurantOrder} ---
            Route::get('/tables', [RestaurantOrderController::class, 'tables'])->name('tables');
            Route::patch('/tables/{table}/status', [RestaurantOrderController::class, 'updateTableStatus'])->name('tables.update-status');

            // --- Wildcard routes (must be last) ---
            Route::get('/{restaurantOrder}', [RestaurantOrderController::class, 'show'])->name('show');
            Route::get('/{restaurantOrder}/edit', [RestaurantOrderController::class, 'edit'])->name('edit');
            Route::put('/{restaurantOrder}', [RestaurantOrderController::class, 'update'])->name('update');
            Route::delete('/{restaurantOrder}', [RestaurantOrderController::class, 'destroy'])->name('destroy');
            Route::patch('/{restaurantOrder}/status', [RestaurantOrderController::class, 'updateStatus'])->name('update-status');
        });

        Route::prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::put('/', [ProfileController::class, 'update'])->name('update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
});
        // ---------------------------
        // Inventory Management – CUSTOM ROUTES MUST COME BEFORE RESOURCE
        // ---------------------------
        Route::get('/inventory/low-stock', [InventoryController::class, 'lowStock'])->name('inventory.low-stock');
        Route::post('/inventory/{inventory}/adjust-stock', [InventoryController::class, 'adjustStock'])->name('inventory.adjust-stock');
        Route::resource('inventory', InventoryController::class);

        // ---------------------------
        // Additional modules can be added here
        // ---------------------------
    Route::resource('suppliers', SupplierController::class);
    Route::resource('staff', StaffController::class);

    }); // end of auth group