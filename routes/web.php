use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

// AUTH
Route::get('/register', [RegisterController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::get('/login', [LoginController::class, 'showForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// DASHBOARD (role-based)
Route::middleware('auth')->group(function () {
    Route::get('/admin', fn() => view('dashboard.admin'))->name('admin.dashboard')->middleware('admin');
    Route::get('/member', fn() => view('dashboard.member'))->name('member.dashboard')->middleware('member');
});

