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

    Route::get(
    '/payment/{reservation}/pelunasan',
    [PaymentController::class,'pelunasan']
)->name('payment.pelunasan');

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

    // ================= MAINTENANCE =================

    Route::post(
        '/admin/maintenance/toggle',
        [DashboardController::class, 'toggleMaintenance']
    )
    ->name('admin.maintenance.toggle');

  // ================= RESERVATION =================

Route::get(
    '/admin/reservation',
    [AdminReservationController::class, 'index']
)
->middleware('permission:view_reservation')
->name('admin.reservation.index');

Route::get(
    '/admin/reservation/{id}',
    [AdminReservationController::class, 'show']
)
->middleware('permission:view_reservation')
->name('admin.reservation.show');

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

    // ================= CATEGORY =================

Route::get(
    '/admin/category',
    [CategoryController::class,'index']
)
->middleware('permission:view_category')
->name('category.index');

Route::get(
    '/admin/category/create',
    [CategoryController::class,'create']
)
->middleware('permission:create_category')
->name('category.create');

Route::post(
    '/admin/category',
    [CategoryController::class,'store']
)
->middleware('permission:create_category')
->name('category.store');

Route::get(
    '/admin/category/{category}',
    [CategoryController::class,'show']
)
->middleware('permission:view_category')
->name('category.show');

Route::get(
    '/admin/category/{category}/edit',
    [CategoryController::class,'edit']
)
->middleware('permission:update_category')
->name('category.edit');

Route::put(
    '/admin/category/{category}',
    [CategoryController::class,'update']
)
->middleware('permission:update_category')
->name('category.update');

Route::delete(
    '/admin/category/{category}',
    [CategoryController::class,'destroy']
)
->middleware('permission:delete_category')
->name('category.destroy');

   // ================= SERVICE =================

Route::get(
    '/admin/service',
    [ServiceController::class,'index']
)
->middleware('permission:view_service')
->name('service.index');

Route::get(
    '/admin/service/create',
    [ServiceController::class,'create']
)
->middleware('permission:create_service')
->name('service.create');

Route::post(
    '/admin/service',
    [ServiceController::class,'store']
)
->middleware('permission:create_service')
->name('service.store');

Route::get(
    '/admin/service/{service}',
    [ServiceController::class,'show']
)
->middleware('permission:view_service')
->name('service.show');

Route::get(
    '/admin/service/{service}/edit',
    [ServiceController::class, 'edit']
)
->middleware('permission:update_service')
->name('service.edit');

Route::put(
    '/admin/service/{service}',
    [ServiceController::class,'update']
)
->middleware('permission:update_service')
->name('service.update');

Route::delete(
    '/admin/service/{service}',
    [ServiceController::class,'destroy']
)
->middleware('permission:delete_service')
->name('service.destroy');

   // ================= ROLE =================

Route::get(
    '/admin/role',
    [RoleController::class,'index']
)
->middleware('permission:view_role')
->name('role.index');

Route::get(
    '/admin/role/create',
    [RoleController::class,'create']
)
->middleware('permission:create_role')
->name('role.create');

Route::post(
    '/admin/role',
    [RoleController::class,'store']
)
->middleware('permission:create_role')
->name('role.store');

Route::get(
    '/admin/role/{role}',
    [RoleController::class,'show']
)
->middleware('permission:view_role')
->name('role.show');

Route::get(
    '/admin/role/{role}/edit',
    [RoleController::class,'edit']
)
->middleware('permission:update_role')
->name('role.edit');

Route::put(
    '/admin/role/{role}',
    [RoleController::class,'update']
)
->middleware('permission:update_role')
->name('role.update');

Route::delete(
    '/admin/role/{role}',
    [RoleController::class,'destroy']
)
->middleware('permission:delete_role')
->name('role.destroy');

   // ================= PERMISSION =================

Route::get(
    '/admin/permission',
    [PermissionController::class,'index']
)
->middleware('permission:view_permission')
->name('permission.index');

Route::get(
    '/admin/permission/create',
    [PermissionController::class,'create']
)
->middleware('permission:create_permission')
->name('permission.create');

Route::post(
    '/admin/permission',
    [PermissionController::class,'store']
)
->middleware('permission:create_permission')
->name('permission.store');

Route::get(
    '/admin/permission/{permission}',
    [PermissionController::class,'show']
)
->middleware('permission:view_permission')
->name('permission.show');

Route::get(
    '/admin/permission/{permission}/edit',
    [PermissionController::class,'edit']
)
->middleware('permission:update_permission')
->name('permission.edit');

Route::put(
    '/admin/permission/{permission}',
    [PermissionController::class,'update']
)
->middleware('permission:update_permission')
->name('permission.update');

Route::delete(
    '/admin/permission/{permission}',
    [PermissionController::class,'destroy']
)
->middleware('permission:delete_permission')
->name('permission.destroy');

    // ================= USER =================

Route::get(
    '/admin/user',
    [UserController::class,'index']
)
->middleware('permission:view_user')
->name('user.index');

Route::get(
    '/admin/user/create',
    [UserController::class,'create']
)
->middleware('permission:create_user')
->name('user.create');

Route::post(
    '/admin/user',
    [UserController::class,'store']
)
->middleware('permission:create_user')
->name('user.store');

Route::get(
    '/admin/user/{user}',
    [UserController::class,'show']
)
->middleware('permission:view_user')
->name('user.show');

Route::get(
    '/admin/user/{user}/edit',
    [UserController::class,'edit']
)
->middleware('permission:update_user')
->name('user.edit');

Route::put(
    '/admin/user/{user}',
    [UserController::class,'update']
)
->middleware('permission:update_user')
->name('user.update');

Route::delete(
    '/admin/user/{user}',
    [UserController::class,'destroy']
)
->middleware('permission:delete_user')
->name('user.destroy');

   // ================= REPORT =================

Route::get(
    '/admin/report',
    [ReportController::class,'index']
)
->middleware('permission:view_report')
->name('admin.report.index');

Route::get(
    '/admin/report/pdf',
    [ReportController::class,'pdf']
)
->middleware('permission:export_report')
->name('admin.report.pdf');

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
});