<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    UnitController,
    ResepController,
    ProductController,
    ProfileController,
    CategoryController,
    SupplierController,
    HppProdukController,
    PenjualanController,
    ProductUnitController,
    WilayahIndoController,
    SellingPriceController,
    BiayaOverheadController,
    PenyusutanAsetController,
    ProductCategoryController,
    BiayaOperasionalController,
    ForecastPurchaseController,
    ForecastPenjualanController,
    SbuKoordinatorController,
    PartnerController,
    ProductAccessoryController,
    CustomerTypeController,
    CustomerController,
    ProjectController,
    PartnerKecamatanController,
    MasterKeanggotaanController,
    SalesOrderController
};
use App\Http\Controllers\Admin\UserController;
// use App\Http\Controllers\Partner\SalesOrderController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Ajax\WilayahAjaxController;


/*
|--------------------------------------------------------------------------
| WEB
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('welcome'));

/*
|--------------------------------------------------------------------------
| AUTH + DASHBOARD
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', fn() => view('dashboard'))
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN PUSAT
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin_pusat'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // MASTER DATA

    Route::resource('produk', ProductController::class);
    Route::resource('unit', UnitController::class);
    Route::resource('product_unit', ProductUnitController::class);
    Route::resource('kategori', CategoryController::class);
    Route::resource('suplier', SupplierController::class);
    Route::resource('sbu', SbuKoordinatorController::class);
    Route::resource('products', ProductController::class);
    Route::resource('customer-types', CustomerTypeController::class);
    Route::resource('partner-kecamatan', PartnerKecamatanController::class);
    Route::resource('master-keanggotaan', MasterKeanggotaanController::class);
    // BIAYA & HPP
    Route::resource('hpp-produk', HppProdukController::class);
    Route::resource('biaya-operasional', BiayaOperasionalController::class);
    Route::resource('biaya-overhead', BiayaOverheadController::class);
    Route::resource('penyusutan-aset', PenyusutanAsetController::class);

    // FORECAST
    Route::resource('forecast-penjualan', ForecastPenjualanController::class);
    Route::post(
        '/forecast-penjualan/{forecast}/update-prices',
        [ForecastPenjualanController::class, 'updateForecastPrices']
    )->name('forecast-penjualan.update-prices');

    Route::resource('forecast_purchase', ForecastPurchaseController::class);

    // SELLING PRICE
    Route::prefix('selling-price')->name('selling-price.')->group(function () {
        Route::get('/', [SellingPriceController::class, 'index'])->name('index');
        Route::get('/create', [SellingPriceController::class, 'create'])->name('create');
        Route::post('/', [SellingPriceController::class, 'store'])->name('store');
        Route::get('/{id}', [SellingPriceController::class, 'show'])->name('show');
        Route::delete('/{id}', [SellingPriceController::class, 'destroy'])->name('destroy');
    });

    Route::get(
        '/selling-price/{id}/product/{menu_id}',
        [SellingPriceController::class, 'showDetail']
    )->name('selling-price.show.detail');

    Route::get(
        'products/{product}/accessories',
        [ProductAccessoryController::class, 'edit']
    )->name('products.accessories');

    Route::post(
        'products/{product}/accessories',
        [ProductAccessoryController::class, 'store']
    )->name('products.accessories.store');
    /*
    |--------------------------------------------------------------------------
    | MASTER WILAYAH (FINAL)
    |--------------------------------------------------------------------------
    */
    Route::prefix('master')->group(function () {

        Route::get('/wilayah', [WilayahIndoController::class, 'index'])
            ->name('wilayah.index');

        Route::post('/wilayah', [WilayahIndoController::class, 'store'])
            ->name('wilayah.store');

        Route::put('/wilayah/{id}', [WilayahIndoController::class, 'update'])
            ->name('wilayah.update');

        Route::delete('/wilayah/{id}', [WilayahIndoController::class, 'destroy'])
            ->name('wilayah.destroy');

        Route::post('/wilayah/import', [WilayahIndoController::class, 'importProcess'])
            ->name('wilayah.import');
    });

    /*
|--------------------------------------------------------------------------
| AJAX DATA (Wilayah & Partner)
|--------------------------------------------------------------------------
*/
    Route::prefix('ajax')->name('ajax.')->group(function () {
        Route::get('/wilayah/provinsi/{sbu}', function ($sbuId) {

            return \App\Models\WilayahIndo::whereIn('id', function ($query) use ($sbuId) {
                $query->select('provinsi_id')
                    ->from('sbu_koordinator_wilayah')
                    ->where('sbu_koordinator_id', $sbuId);
            })
                ->orderBy('nama')
                ->get();
        })->name('wilayah.provinsi');
        // Kabupaten by Provinsi
        Route::get('/wilayah/kabupaten/{provinsi}', function ($provinsiId) {
            return \App\Models\WilayahIndo::where('parent_id', $provinsiId)->get();
        })->name('wilayah.kabupaten');

        // Kecamatan by Kabupaten
        Route::get('/wilayah/kecamatan/{kabupaten}', function ($kabupatenId) {
            return \App\Models\WilayahIndo::where('parent_id', $kabupatenId)->get();
        })->name('wilayah.kecamatan');

        // Partner Induk by Kabupaten
        Route::get('/partner-induk/{kabupaten}', function ($kabupatenId) {
            return \App\Models\Partner::where('kabupaten_id', $kabupatenId)
                ->whereNull('parent_partner_id')
                ->get();
        })->name('partner.induk');
    });

    Route::resource('sales-orders', SalesOrderController::class);
    Route::get(
        'sales-orders/{salesOrder}/print',
        [SalesOrderController::class, 'print']
    )->name('sales-orders.print');
    Route::post(
        'sales-orders/{salesOrder}/update-status',
        [SalesOrderController::class, 'updateStatus']
    )->name('sales-orders.update-status');

    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        /* =======================
     *  IMPORT
     * ======================= */
        Route::post('/wilayah/import', [WilayahIndoController::class, 'importProcess'])
            ->name('wilayah.import.process');
    });




    /*
        |--------------------------------------------------
        | SALES ORDER
        |--------------------------------------------------
        */
    // Route::prefix('sales-orders')->name('sales-orders.')->group(function () {

    //     Route::view('/', 'mitra.sales-orders.index')->name('index');
    //     Route::view('/create', 'mitra.sales-orders.create')->name('create');
    //     Route::view('/{id}', 'mitra.sales-orders.show')->name('show');
    //     Route::view('/{id}/edit', 'mitra.sales-orders.edit')->name('edit');
    //     Route::view('/{id}/print', 'mitra.sales-orders.print')->name('print');
    // });
   
    /*
        |--------------------------------------------------
        | PURCHASE ORDER
        |--------------------------------------------------
        */
    Route::prefix('purchase-orders')->name('purchase-orders.')->group(function () {

        Route::view('/', 'mitra.purchase-orders.index')->name('index');
        Route::view('/create', 'mitra.purchase-orders.create')->name('create');
        Route::view('/{id}', 'mitra.purchase-orders.show')->name('show');
        Route::view('/{id}/edit', 'mitra.purchase-orders.edit')->name('edit');
        Route::view('/{id}/print', 'mitra.purchase-orders.print')->name('print');
    });




/*
|--------------------------------------------------------------------------
| SBU KOORDINATOR
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:sbu_koordinator'])->group(function () {

    Route::prefix('penjualan')->group(function () {
        Route::get('/', [PenjualanController::class, 'index'])->name('penjualan.index');
        Route::post('/store', [PenjualanController::class, 'store'])->name('penjualan.store');
        Route::get('/invoice/{id}', [PenjualanController::class, 'invoice'])->name('penjualan.invoice');
    });

    Route::get('sales-orders', [SalesOrderController::class, 'index'])->name('sales-orders.index');
    Route::get('sales-orders/{salesOrder}', [SalesOrderController::class, 'show'])->name('sales-orders.show');
    Route::get('sales-orders/{salesOrder}/print', [SalesOrderController::class, 'print'])->name('sales-orders.print');
    Route::view('/cabang/stocks', 'cabang.stocks.index')
        ->name('cabang.stocks.index');

    Route::view('/cabang/purchase-orders', 'cabang.purchase-orders.index')
        ->name('cabang.purchase-orders.index');
});

/*
|--------------------------------------------------------------------------
| PARTNER (ADMIN & SBU)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin_pusat|sbu_koordinator'])->group(function () {

    // CRUD Partner
    Route::resource('partners', PartnerController::class);

    /*
    |--------------------------------------------------------------------------
    | AJAX WILAYAH (KHUSUS PARTNER)
    |--------------------------------------------------------------------------
    */
    Route::prefix('ajax')->name('ajax.')->group(function () {

        // SBU → PROVINSI
        Route::get(
            '/provinsi/by-sbu/{sbuId}',
            [WilayahAjaxController::class, 'provinsiBySbu']
        )->name('provinsi.by-sbu');

        // PROVINSI → KABUPATEN
        Route::get(
            '/kabupaten/by-provinsi/{provinsiId}',
            [WilayahAjaxController::class, 'kabupatenByProvinsi']
        )->name('kabupaten.by-provinsi');
    });
});


// Route::middleware(['auth'])->prefix('ajax')->group(function () {

//     Route::get(
//         '/provinsi/by-sbu/{sbuId}',
//         [WilayahAjaxController::class, 'provinsiBySbu']
//     )->name('ajax.provinsi.by-sbu');

//     Route::get(
//         '/kabupaten/by-provinsi/{provinsiId}',
//         [WilayahAjaxController::class, 'kabupatenByProvinsi']
//     )->name('ajax.kabupaten.by-provinsi');
// });

// Route::middleware(['auth'])->prefix('ajax')->group(function () {

//     Route::get(
//         '/provinsi/by-sbu/{sbuId}',
//         [WilayahAjaxController::class, 'provinsiBySbu']
//     )->name('ajax.provinsi.by-sbu');

//     Route::get(
//         '/kabupaten/by-provinsi/{provinsiId}',
//         [WilayahAjaxController::class, 'kabupatenByProvinsi']
//     )->name('ajax.kabupaten.by-provinsi');
// });

Route::middleware(['auth', 'role:partner'])
    ->prefix('partnership')
    ->name('partnership.')
    ->group(function () {

    /*
        |--------------------------------------------------
        | SALES ORDER
        |--------------------------------------------------
        */
    // Route::prefix('sales-orders')->name('sales-orders.')->group(function () {

    //     Route::view('/', 'mitra.sales-orders.index')->name('index');
    //     Route::view('/create', 'mitra.sales-orders.create')->name('create');
    //     Route::view('/{id}', 'mitra.sales-orders.show')->name('show');
    //     Route::view('/{id}/edit', 'mitra.sales-orders.edit')->name('edit');
    // Route::view('/{id}/print', 'mitra.sales-orders.print')->name('print');
    // });
    // Route::resource('sales-orders', SalesOrderController::class)
    //     ->only(['index', 'create', 'store', 'show']);
    // // Route::resource('customer-types', CustomerTypeController::class);
    // Route::get(
    //     'sales-orders/{salesOrder}/print',
    //     [SalesOrderController::class, 'print']
    // )->name('sales-orders.print');
    Route::resource('sales-orders', SalesOrderController::class);
    Route::get(
        'sales-orders/{salesOrder}/print',
        [SalesOrderController::class, 'print']
    )->name('sales-orders.print');
    Route::post(
        'sales-orders/{salesOrder}/update-status',
        [SalesOrderController::class, 'updateStatus']
    )->name('sales-orders.update-status');
    Route::resource('customers', CustomerController::class);
    Route::resource('projects', ProjectController::class);
    Route::get('/customer-types', [CustomerController::class, 'getTypesByCategory'])
        ->name('customer-types.by-category');

    /*
        |--------------------------------------------------
        | PURCHASE ORDER
        |--------------------------------------------------
        */
    Route::prefix('purchase-orders')->name('purchase-orders.')->group(function () {

            Route::view('/', 'mitra.purchase-orders.index')->name('index');
            Route::view('/create', 'mitra.purchase-orders.create')->name('create');
            Route::view('/{id}', 'mitra.purchase-orders.show')->name('show');
            Route::view('/{id}/edit', 'mitra.purchase-orders.edit')->name('edit');
        Route::view('/{id}/print', 'mitra.purchase-orders.print')->name('print');
        });
    });
/*
|--------------------------------------------------------------------------
| AJAX (WILAYAH & PARTNER)
|--------------------------------------------------------------------------
*/
// Route::middleware(['auth'])
//     ->prefix('ajax')
//     ->name('ajax.')
//     ->group(function () {

//         // SBU → PROVINSI
//         Route::get(
//             '/provinsi/by-sbu/{sbuId}',
//             [WilayahAjaxController::class, 'provinsiBySbu']
//         )->name('provinsi.by-sbu');

//         // PROVINSI → KABUPATEN
//         Route::get(
//             '/kabupaten/by-provinsi/{provinsiId}',
//             [WilayahAjaxController::class, 'kabupatenByProvinsi']
//         )->name('kabupaten.by-provinsi');
//     });

// Route::middleware(['auth', 'role:admin_pusat|partner'])
//     ->prefix('mitra')
//     ->name('mitra.')
//     ->group(function () {

//         // SALES ORDER
//         Route::prefix('sales-orders')->name('sales-orders.')->group(function () {
//             Route::view('/', 'mitra.sales-orders.index')->name('index');
//             Route::view('/create', 'mitra.sales-orders.create')->name('create');
//             Route::view('/{id}', 'mitra.sales-orders.show')->name('show');
//             Route::view('/{id}/edit', 'mitra.sales-orders.edit')->name('edit');
//             Route::view('/{id}/print', 'mitra.sales-orders.print')->name('print');
//         });

//         // PURCHASE ORDER
//         Route::prefix('purchase-orders')->name('purchase-orders.')->group(function () {
//             Route::view('/', 'mitra.purchase-orders.index')->name('index');
//             Route::view('/create', 'mitra.purchase-orders.create')->name('create');
//             Route::view('/{id}', 'mitra.purchase-orders.show')->name('show');
//             Route::view('/{id}/edit', 'mitra.purchase-orders.edit')->name('edit');
//             Route::view('/{id}/print', 'mitra.purchase-orders.print')->name('print');
//         });
//     });

/*

|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
