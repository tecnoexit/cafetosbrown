<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminPlantController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalogo/{category:slug}', [CatalogController::class, 'category'])->name('catalog.category');
Route::get('/producto/{product:slug}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/cafeto/{plant:qr_token}', [PlantController::class, 'show'])->name('plants.show');
Route::get('/cafeto-codigo/{plant:code}', [PlantController::class, 'showByCode'])->name('plants.show.code');

Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register']);
    Route::get('/entrar', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/entrar', [AuthController::class, 'login']);
});
Route::post('/salir', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/certificados/{certificate}/descargar', [AccountController::class, 'downloadCertificatePublic'])
    ->middleware('signed')
    ->name('certificates.download');

Route::middleware('auth')->group(function () {
    Route::get('/mi-cuenta', [AccountController::class, 'index'])->name('account.index');
    Route::get('/mi-cuenta/pedidos/{order}', [AccountController::class, 'order'])->name('account.orders.show');
    Route::get('/mi-cuenta/certificados/{certificate}/descargar', [AccountController::class, 'downloadCertificate'])->name('account.certificates.download');
    Route::post('/mi-cuenta/membresias/{membership}/renovar', [CheckoutController::class, 'renew'])->name('checkout.membership.renew');

    Route::get('/checkout/producto/{product:slug}', [CheckoutController::class, 'showProduct'])->name('checkout.product');
    Route::post('/checkout/producto/{product:slug}', [CheckoutController::class, 'storeProduct'])->name('checkout.product.store');
    Route::get('/checkout/comprar-mi-cafeto/{membership}', [CheckoutController::class, 'showBuyPlant'])->name('checkout.buy_plant');
    Route::post('/checkout/comprar-mi-cafeto/{membership}', [CheckoutController::class, 'storeBuyPlant'])->name('checkout.buy_plant.store');

    Route::get('/pago/{order}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/pago/{order}/comprobante', [CheckoutController::class, 'submitReceipt'])->name('checkout.receipt');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/configuracion', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/configuracion', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::get('/categorias', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categorias', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categorias/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');

    Route::get('/productos', [AdminCategoryController::class, 'products'])->name('products.index');
    Route::post('/productos', [AdminCategoryController::class, 'storeProduct'])->name('products.store');
    Route::put('/productos/{product}', [AdminCategoryController::class, 'updateProduct'])->name('products.update');

    Route::get('/plantas', [AdminPlantController::class, 'index'])->name('plants.index');
    Route::post('/plantas', [AdminPlantController::class, 'store'])->name('plants.store');
    Route::post('/plantas/importar', [AdminPlantController::class, 'import'])->name('plants.import');
    Route::put('/plantas/{plant}', [AdminPlantController::class, 'update'])->name('plants.update');

    Route::get('/pedidos', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/pedidos/{order}', [AdminOrderController::class, 'show'])->name('orders.show');

    Route::get('/pagos', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::post('/pagos/{payment}/confirmar', [AdminPaymentController::class, 'confirm'])->name('payments.confirm');
    Route::post('/pagos/{payment}/rechazar', [AdminPaymentController::class, 'reject'])->name('payments.reject');
    Route::get('/pagos/{payment}/comprobante', [AdminPaymentController::class, 'receipt'])->name('payments.receipt');

    Route::get('/usuarios', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/membresias', [\App\Http\Controllers\Admin\AdminMembershipController::class, 'index'])->name('memberships.index');
    Route::post('/membresias/{membership}/asignar', [\App\Http\Controllers\Admin\AdminMembershipController::class, 'assignPlant'])->name('memberships.assign');

    Route::post('/pedidos/{order}/certificado', [AdminOrderController::class, 'issueCertificate'])->name('orders.certificate');
    Route::post('/pedidos/{order}/envio', [AdminOrderController::class, 'updateShipping'])->name('orders.shipping');
});
