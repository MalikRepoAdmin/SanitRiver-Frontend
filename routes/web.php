   <?php

    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\LaporanController;
    use App\Services\SanitRiverApi;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\AdminDashboardController;
    use App\Http\Controllers\AdminUserController;
    use App\Http\Controllers\AdminSungaiController;

    Route::get('/', function () {
        return session()->has('api_token')
            ? redirect()->route('dashboard')
            : redirect()->route('login');
    });

    // Tampilan Form
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

    // Proses Form (Submit)
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    // Route untuk pengguna yang SUDAH login via API Session
    Route::middleware('api.auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Beranda / Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/beranda', [DashboardController::class, 'index'])->name('beranda');

        // Peta Sungai
        Route::get('/sungai/map', function (Request $request) {
            if ($request->header('HX-Request')) {
                return view('map.partials.map-content');
            }
            return view('map.map');
        })->name('sungai.map');

        // Proxy GeoJSON Bounding Box untuk Leaflet
        Route::get('/proxy/sungai-bbox', function (Request $request) {
            $response = SanitRiverApi::client()->get('/sungai-bbox', $request->query());
            return response($response->body(), $response->status())
                ->header('Content-Type', 'application/json');
        })->name('proxy.sungai.bbox');

        // Laporan Sungai 
        Route::get('/sungai/laporan', [LaporanController::class, 'index'])->name('sungai.laporan');
        Route::get('/sungai/{id}/laporan/create', [LaporanController::class, 'create'])->name('sungai.laporan.create');
        Route::post('/sungai/{id}/laporan', [LaporanController::class, 'store'])->name('sungai.laporan.store');
        Route::patch('/sungai/laporan/{id}/status', [LaporanController::class, 'updateStatus'])->name('sungai.laporan.update');
        Route::delete('/sungai/laporan/{id}', [LaporanController::class, 'destroy'])->name('sungai.laporan.destroy');

        // Admin Routes
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
            Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
            Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
            Route::patch('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
            Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

            Route::get('/sungai', [AdminSungaiController::class, 'index'])->name('sungai.index');
            Route::get('/sungai/create', [AdminSungaiController::class, 'create'])->name('sungai.create');
            Route::post('/sungai', [AdminSungaiController::class, 'store'])->name('sungai.store');
            Route::get('/sungai/{id}/edit', [AdminSungaiController::class, 'edit'])->name('sungai.edit');
            Route::patch('/sungai/{id}', [AdminSungaiController::class, 'update'])->name('sungai.update');
            Route::delete('/sungai/{id}', [AdminSungaiController::class, 'destroy'])->name('sungai.destroy');
        });
    });
