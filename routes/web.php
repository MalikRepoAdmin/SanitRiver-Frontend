    <?php
    
    use App\Http\Controllers\UserController;


/**
 * Auth Routes
 */
// Route untuk pengunjung yang BELUM login (Guest)
//modul 12 angel baru
/** 
// Tampilan Form
Route::get('/login', [AuthController::class, 'showLoginUser'])->name('login');
Route::get('/register', [AuthController::class, 'showRegisterUser'])->name('register');

// Proses Form (Submit)
Route::post('/login', [AuthController::class, 'loginUser'])->name('login.submit');
Route::post('/register', [AuthController::class, 'registerUser'])->name('register.submit');


// Route untuk pengguna yang SUDAH login (Auth)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logoutUser'])->name('logout');
});
*/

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

// Route::prefix('admin')->name('admin.')->group(function () {
//     Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

//     Route::view('/users', 'admin.users.index')->name('users.index');
//     Route::view('/users/create', 'admin.users.create')->name('users.create');
//     Route::view('/users/{id}/edit', 'admin.users.edit')->name('users.edit');

//     Route::view('/sungai', 'admin.sungai.index')->name('sungai.index');
//     Route::view('/sungai/create', 'admin.sungai.create')->name('sungai.create');
//     Route::view('/sungai/{id}/edit', 'admin.sungai.edit')->name('sungai.edit');
// });
