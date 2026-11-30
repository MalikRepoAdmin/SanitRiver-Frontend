    <?php

    use App\Http\Controllers\UserController;
    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\DashboardController;
    use Illuminate\Support\Facades\Route;



    /**
     * Auth Routes
     */
    // Route untuk pengunjung yang BELUM login (Guest)

    Route::get('/', function () {
        return redirect()->route('login');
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

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/sungai/laporan', function (illuminate\Http\Request $request) {
            if ($request->header('HX-Request')) {
                return view('spa.partials.laporan-content');
            }
            return view('spa.laporan-sungai');
        })->name('sungai.laporan');

        Route::get('/sungai/map', function (illuminate\Http\Request $request) {
            if ($request->header('HX-Request')) {
            return view('map.partials.map-content');
        }
            return view('dashboard.user_dashboard');
        })->name('sungai.map');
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
