<?php

use Illuminate\Support\Facades\Route;
use App\Models\Course;
use App\Models\UserActivity;
use App\Models\Materi;
use App\Models\Transaksi;
use Carbon\Carbon;

// Public Controllers
use App\Http\Controllers\LandingSettingController;
use App\Http\Controllers\CheckoutController;

// Member Controllers
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\QuizController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminMateriController;
use App\Http\Controllers\Admin\AdminMemberController;
use App\Http\Controllers\Admin\AdminTransactionController;
use App\Http\Controllers\Admin\AdminKuisController;
use App\Http\Controllers\Admin\AdminCourseController;
use App\Http\Controllers\Admin\AdminCourseLinkController;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingSettingController::class, 'index'])->name('home');

Route::middleware('auth')->get('/redirect', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('dashboard');
})->name('redirect');


/*
|--------------------------------------------------------------------------
| Checkout
|--------------------------------------------------------------------------
*/

Route::get('/checkout/{course}', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/checkout/{course}', [CheckoutController::class, 'store'])->name('checkout.store');

Route::post('/daftar-kelas', [CheckoutController::class, 'daftarKelas'])
    ->name('daftar.kelas')
    ->middleware('auth');


/*
|--------------------------------------------------------------------------
| MEMBER AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard User
    |--------------------------------------------------------------------------
    */
Route::get('/dashboard', function () {

    // 🔥 CEGAH ADMIN MASUK KE MEMBER
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // ===============================
    // MEMBER SAJA
    // ===============================
    $courses = Course::all();

    $userCourseIds = Transaksi::where('user_id', auth()->id())
        ->where('status', 'success')
        ->where(function ($query) {
            $query->whereNull('expired_at')
                  ->orWhere('expired_at', '>', now());
        })
        ->pluck('course_id')
        ->toArray();

    $lastTransaction = Transaksi::where('user_id', auth()->id())
        ->where('status', 'success')
        ->latest()
        ->first();

    $isExpired = false;

    if ($lastTransaction && $lastTransaction->expired_at) {
        $isExpired = Carbon::parse($lastTransaction->expired_at)->isPast();
    }

    $activities = UserActivity::where('user_id', auth()->id())
        ->latest()
        ->take(10)
        ->get();

    return view('dashboard', compact(
        'courses',
        'userCourseIds',
        'activities',
        'lastTransaction',
        'isExpired'
    ));
})->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Kursus
    |--------------------------------------------------------------------------
    */
    Route::get('/kursus-saya', [CourseController::class, 'index'])->name('kursus.index');
    Route::get('/kursus/{id}', [CourseController::class, 'show'])->name('kursus.show');


    /*
    |--------------------------------------------------------------------------
    | Quiz
    |--------------------------------------------------------------------------
    */
    Route::get('/kuis/riwayat', [QuizController::class, 'riwayat'])->name('kuis.riwayat');
    Route::get('/kuis/{id}', [QuizController::class, 'show'])->name('kuis.show');
    Route::post('/kuis/{id}/submit', [QuizController::class, 'submit'])->name('kuis.submit');


    /*
    |--------------------------------------------------------------------------
    | Profil
    |--------------------------------------------------------------------------
    */
    Route::controller(MemberProfileController::class)->group(function () {
        Route::get('/profil', 'index')->name('profil.index');
        Route::post('/profil/update', 'update')->name('profil.update');
    });

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | Secure PDF
    |--------------------------------------------------------------------------
    */
    Route::get('/secure/pdf/{id}', function ($id) {

        $materi = Materi::findOrFail($id);

        $hasAccess = Transaksi::where('user_id', auth()->id())
            ->where('course_id', $materi->course_id)
            ->where('status', 'success')
            ->where(function ($query) {
                $query->whereNull('expired_at')
                      ->orWhere('expired_at', '>', now());
            })
            ->exists();

        if (!$hasAccess) {
            abort(403, 'Masa aktif kelas Anda telah berakhir.');
        }

        $path = storage_path('app/public/' . $materi->pdf_url);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    })->name('secure.pdf');

});


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {

        Route::get('/dashboard', fn() => view('admin.dashboard'))
            ->name('dashboard');

        // PERBAIKAN DI SINI: Menghapus .only agar bisa Edit & Hapus
        Route::resource('materi', AdminMateriController::class);

        Route::resource('courses', AdminCourseController::class)
            ->only(['index','edit','update']);

        /*
        |--------------------------------------------------------------------------
        | Admin Member
        |--------------------------------------------------------------------------
        */
        Route::controller(AdminMemberController::class)->group(function () {
            Route::get('/member', 'index')->name('member');
            Route::post('/member', 'store')->name('member.store');
            Route::put('/member/{id}', 'update')->name('member.update');
            Route::delete('/member/{id}', 'destroy')->name('member.destroy');
            Route::post('/member/{id}/reset-device', 'resetDevice')
                ->name('member.resetDevice');
        });

        /*
        |--------------------------------------------------------------------------
        | Admin Transaksi
        |--------------------------------------------------------------------------
        */
        Route::controller(AdminTransactionController::class)->group(function () {
            Route::get('/transaksi', 'index')->name('transaksi');
            Route::post('/transaksi/approve/{id}', 'approve')
                ->name('transaction.approve');
            Route::post('/transaksi/update-expired', 'updateExpired')
                ->name('transaksi.updateExpired');
        });

        /*
        |--------------------------------------------------------------------------
        | Admin Course Links (WA Batch)
        |--------------------------------------------------------------------------
        */
Route::controller(AdminCourseLinkController::class)->group(function () {

    Route::get('/course-links', 'index')->name('course-links.index');

    Route::post('/course-links/store', 'store')->name('course-links.store');

    Route::post('/course-links/activate/{id}', 'activate')
        ->name('course-links.activate');

    // 🔥 TAMBAHAN
    Route::post('/course-links/deactivate/{id}', 'deactivate')
        ->name('course-links.deactivate');

    Route::put('/course-links/{id}', 'update')
        ->name('course-links.update');

});

        /*
        |--------------------------------------------------------------------------
        | Admin Kuis
        |--------------------------------------------------------------------------
        */
        Route::controller(AdminKuisController::class)->group(function () {

            Route::get('/kuis', 'index')->name('kuis.index');
            Route::post('/kuis/store', 'store')->name('kuis.store');

            Route::get('/kuis/{id}/edit', 'edit')->name('kuis.edit');
            Route::put('/kuis/{id}', 'update')->name('kuis.update');

            Route::get('/kuis/attempt/{id}', 'detail')->name('kuis.detail');

            Route::get('/kuis/{id}/result', 'result')->name('kuis.result');
            Route::delete('/kuis/{id}', 'destroy')->name('kuis.delete');

        });

    });

require __DIR__.'/auth.php';