   <?php

    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\LaporanController;
    use App\Services\SanitRiverApi;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Route;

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

        // 1. Beranda / Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/beranda', [DashboardController::class, 'index'])->name('beranda');

        // 2. Daftar Laporan Sungai (Sementara ambil dari API /laporan-sungais)
        Route::get('/sungai/laporan', function (Request $request) {
            $endpoint = $request->filled('search') ? '/laporan-sungais/search' : '/laporan-sungais';
            $response = SanitRiverApi::client()->get($endpoint, [
                'search' => $request->query('search'),
                'q'      => $request->query('search'),
            ]);

            $data = [
                'laporansungais' => $response->successful() ? $response->json('data', []) : [],
            ];

            if ($request->header('HX-Request')) {
                return view('spa.partials.laporan-content', $data);
            }
            return view('spa.laporan-sungai', $data);
        })->name('sungai.laporan');

        // 3. Form Buat Laporan (Dibutuhkan oleh tombol di sidebar-info.blade.php)
        Route::get('/sungai/{id}/laporan/create', function (Request $request, $id) {
            if ($request->header('HX-Request')) {
                return view('spa.partials.create-laporan-content', ['sungaiId' => $id]);
            }
            return view('spa.create-laporan', ['sungaiId' => $id]);
        })->name('sungai.laporan.create');

        // 4. Peta Sungai
        Route::get('/sungai/map', function (Request $request) {
            if ($request->header('HX-Request')) {
                return view('map.partials.map-content');
            }
            return view('map.map');
        })->name('sungai.map');

        // 5. Proxy GeoJSON Bounding Box untuk Leaflet
        Route::get('/proxy/sungai-bbox', function (Request $request) {
            $response = SanitRiverApi::client()->get('/sungai-bbox', $request->query());
            return response($response->body(), $response->status())
                ->header('Content-Type', 'application/json');
        })->name('proxy.sungai.bbox');

        // 6. Laporan Sungai 
        Route::get('/sungai/laporan', [LaporanController::class, 'index'])->name('sungai.laporan');
        Route::get('/sungai/{id}/laporan/create', [LaporanController::class, 'create'])->name('sungai.laporan.create');
        Route::post('/sungai/{id}/laporan', [LaporanController::class, 'store'])->name('sungai.laporan.store');
        Route::patch('/sungai/laporan/{id}/status', [LaporanController::class, 'updateStatus'])->name('sungai.laporan.update');
        Route::delete('/sungai/laporan/{id}', [LaporanController::class, 'destroy'])->name('sungai.laporan.destroy');
    });
    /**
     * Livewire Views Routes
     */
// Auth Mandatory
    /**
Route::middleware(['auth'])->group(function () {
    Route::get('/sungai/{id}/laporan', CreateLaporanLivewire::class)->whereNumber('id')->name('sungai.laporan.create');
});

// Auth not Mandatory
Route::get('/sungai/map', function(){
    return view('map.map');
});
Route::get('/', DashboardLivewire::class)->name('beranda');
Route::get('/laporan-sungai', LaporanSungaiLivewire::class)->name('sungai.laporan');
     */

    /**
     * Sungai Map Routes
     */
    /**
Route::get('/sungai-map', [SungaiController::class, 'map'])->name('sungai.map');
// Route to display Blade page where map placed
Route::get('/user-dashboard', [SungaiController::class, 'index'])->name('user.dashboard');
     */
