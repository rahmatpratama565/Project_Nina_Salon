<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CodController;

use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\ReportController as OwnerReportController;
use App\Http\Controllers\Owner\ServiceController as OwnerServiceController;
use App\Http\Controllers\Owner\CategoryController as OwnerCategoryController;

use App\Models\Service;
use App\Models\Reservation;
use App\Models\Category;

/*
|--------------------------------------------------------------------------
| HOME (MARKETPLACE)
|--------------------------------------------------------------------------
*/
Route::get('/', function (Request $request) {

    $query = Service::with(['category','reviews']);

    if ($request->search) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    if ($request->category) {
        $query->where('category_id', $request->category);
    }

    if ($request->price) {
        $query->where('price', '<=', $request->price);
    }

    $services = $query->latest()->get();
    $categories = Category::all();

    return view('home', compact('services', 'categories'));
});

 Route::get('/profile-layanan', function () {
    return view('profile');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout']);


/*
|--------------------------------------------------------------------------
| PELANGGAN AREA
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth'
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        $reservations = Reservation::with([
            'service',
            'payments'
        ])
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

        /*
        |--------------------------------------------------------------------------
        | AMBIL PAYMENT TERBARU
        |--------------------------------------------------------------------------
        */

        $reservations->transform(function ($reservation) {

            $reservation->latestPayment = $reservation->payments
                ->sortByDesc('created_at')
                ->first();

            return $reservation;

        });

        return view(
            'pelanggan.dashboard',
            compact('reservations')
        );

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | RESERVATION
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/reservation/create/{id}',
        [ReservationController::class, 'create']
    )->middleware('permission:create_reservation');

    Route::post(
        '/reservation',
        [ReservationController::class, 'store']
    )->middleware('permission:create_reservation');

    Route::post(
        '/reservation/{id}/cancel',
        [ReservationController::class, 'cancel']
    )
    ->middleware('auth')
    ->name('reservation.cancel');

   Route::delete(
    '/reservation/{id}',
    [ReservationController::class, 'destroy'])
    ->middleware('auth')
    ->name('reservation.destroy');

    Route::get(
        '/reservation/history',
        [ReservationController::class, 'history']
    )
    ->middleware('auth')
    ->name('reservation.history');

    Route::get(
        '/reservation/{reservation}/detail',
        [ReservationController::class, 'detail']
    )->name('reservation.detail');
    
    // ================= REVIEW =================

Route::post(
    '/review',
    [ReviewController::class, 'store']
)->middleware('permission:create_review');

Route::put(
    '/review/{review}',
    [ReviewController::class, 'update']
)->middleware('auth');

Route::delete(
    '/review/{review}',
    [ReviewController::class, 'destroy']
)->middleware('auth');

    // ================= FAVORITE =================

    Route::get(
        '/favorite/{id}',
        [FavoriteController::class, 'toggle']
    )->middleware('permission:add_favorite');

});

/*
|--------------------------------------------------------------------------
| SERVICE DETAIL
|--------------------------------------------------------------------------
*/
Route::get('/service/{id}', function ($id) {
    $service = \App\Models\Service::with(['category','reviews.user'])->findOrFail($id);
    return view('service.detail', compact('service'));
});

/*
|--------------------------------------------------------------------------
| PAYMENT
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | HALAMAN PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/reservation/{reservation}/payment',
        [PaymentController::class, 'create']
    )->name('payment.create');

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/payment',
        [PaymentController::class, 'store']
    )->name('payment.store');

    /*
    |--------------------------------------------------------------------------
    | DETAIL PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/payment/{reservation}/detail',
        [PaymentController::class, 'detail']
    )->name('payment.detail');

    /*
    |--------------------------------------------------------------------------
    | MIDTRANS
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/payment/{payment}/midtrans',
        [PaymentController::class, 'midtrans']
    )->name('payment.midtrans');

    /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN BERHASIL
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/payment/{reservation}/success',
        [PaymentController::class, 'success']
    )->name('payment.success');

    /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN GAGAL
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/payment/{reservation}/failed',
        [PaymentController::class, 'failed']
    )->name('payment.failed');

});

  Route::post(
    '/payment/callback',
    [PaymentController::class, 'callback']
)->name('payment.callback');

Route::get(
    '/payment/{payment}/simulate-success',
    [PaymentController::class, 'simulateSuccess']
)->name('payment.simulate-success');


/*
|--------------------------------------------------------------------------
| COD
|--------------------------------------------------------------------------
*/

Route::get(
    '/payment/{reservation}/cod',
    [CodController::class, 'create']
)->name('payment.cod.create');

Route::post(
    '/payment/cod',
    [CodController::class, 'store']
)->name('payment.cod.store');

Route::post(
    '/payment/{payment}/pelunasan',
    [CodController::class, 'pelunasan']
)->name('payment.cod.pelunasan');

Route::get(
    '/payment/{reservation}/cod/success',
    [CodController::class, 'success']
)->name('payment.cod.success');

Route::get(
    '/payment/{reservation}/cod/failed',
    [CodController::class, 'failed']
)->name('payment.cod.failed');

Route::get(
    '/payment/{payment}/cod/simulate-success',
    [CodController::class, 'simulateSuccess']
)->name('payment.cod.simulate-success');

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth'
])->group(function () {

    // ================= DASHBOARD =================

    Route::get(
        '/admin',
        [DashboardController::class, 'index']
    );

  // ================= RESERVATION =================

Route::get(
    '/admin/reservation',
    [AdminReservationController::class, 'index']
)
->middleware('permission:view_reservation')
->name('admin.reservation.index');

Route::get(
    '/admin/reservation/{id}/{status}',
    [AdminReservationController::class, 'updateStatus']
)
->middleware('permission:update_reservation')
->name('admin.reservation.update-status');

Route::delete(
    '/admin/reservation/{id}',
    [AdminReservationController::class, 'destroy']
)
->middleware('permission:delete_reservation')
->name('admin.reservation.destroy');

Route::get(
    '/admin/reservation/{id}',
    [AdminReservationController::class, 'show']
)
->name('admin.reservation.show');

    // ================= CATEGORY =================

    Route::resource(
        '/admin/category',
        CategoryController::class
    )->middleware('permission:manage_category');

    // ================= SERVICE =================

    Route::resource(
        '/admin/service',
        ServiceController::class
    )->middleware('permission:manage_service');

    // ================= ROLE =================

    Route::resource(
        '/admin/role',
        RoleController::class
    )->middleware('permission:manage_role');

    // ================= PERMISSION =================

    Route::resource(
        '/admin/permission',
        PermissionController::class
    )->middleware('permission:manage_permission');

    // ================= USER =================

    Route::resource(
        '/admin/user',
        UserController::class
    )->middleware('permission:manage_user');

    // ================= REPORT =================

    Route::get(
        '/admin/report',
        [ReportController::class, 'index']
    )->middleware('permission:view_report');

    Route::get(
        '/admin/report/pdf',
        [ReportController::class, 'pdf']
    )->middleware('permission:view_report');

});

/*
|--------------------------------------------------------------------------
| OWNER AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // ================= DASHBOARD =================

    Route::get(
        '/owner',
        [OwnerDashboardController::class, 'index']
    );

    Route::get(
        '/owner/dashboard/pdf',
        [OwnerDashboardController::class, 'exportPdf']
    );

    // ================= REPORT =================

    Route::get(
        '/owner/report',
        [OwnerReportController::class, 'index']
    )->middleware('permission:view_report');

    Route::get(
        '/owner/report/pdf',
        [OwnerReportController::class, 'exportPdf']
    )->middleware('permission:view_report');

    Route::get(
        '/owner/invoice/{id}',
        [OwnerReportController::class, 'invoice']
    )->middleware('permission:view_report');

    // ================= SERVICE =================

    Route::get(
        '/owner/service',
        [OwnerServiceController::class, 'index']
    )->middleware('permission:view_service');

    // ================= CATEGORY =================

    Route::get(
        '/owner/category',
        [OwnerCategoryController::class, 'index']
    )->middleware('permission:view_category');

});