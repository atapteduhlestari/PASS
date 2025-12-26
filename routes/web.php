<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\HppProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProductUnitController;
use App\Http\Controllers\SellingPriceController;
use App\Http\Controllers\BiayaOverheadController;
use App\Http\Controllers\ForecastSalesController;
use App\Http\Controllers\PenyusutanAsetController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\BiayaOperasionalController;
use App\Http\Controllers\ForecastPurchaseController;
use App\Http\Controllers\ForecastPenjualanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::resource('forecast-penjualan', ForecastPenjualanController::class);
// Route::post('/forecast-penjualan/{forecast}/update-prices', [ForecastPenjualanController::class, 'updateForecastPrices'])->name('forecast-penjualan.update-prices');
Route::post('/forecast-penjualan/{forecast}/update-prices', [ForecastPenjualanController::class, 'updateForecastPrices'])
    ->name('forecast-penjualan.update-prices');


// Route::prefix('resep')->group(function () {
//     Route::get('/', [ResepController::class, 'index'])->name('resep.index');
//     Route::get('/create', [ResepController::class, 'create'])->name('resep.create');
//     Route::post('/', [ResepController::class, 'store'])->name('resep.store');
//     Route::get('/{id}', [ResepController::class, 'show'])->name('resep.show');
//     Route::get('/{id}/edit', [ResepController::class, 'edit'])->name('resep.edit');
//     Route::put('/{id}', [ResepController::class, 'update'])->name('resep.update');
//     Route::delete('/{id}', [ResepController::class, 'destroy'])->name('resep.destroy');

//     // AJAX routes
//     Route::get('/get-raw-materials', [ResepController::class, 'getRawMaterials'])->name('resep.getRawMaterials');
//     Route::get('/get-product-units/{productId}', [ResepController::class, 'getProductUnits'])->name('resep.getProductUnits');
// });

Route::resource('resep', ResepController::class);



Route::resource('produk', ProductController::class);
Route::resource('unit', UnitController::class);
Route::resource('product_unit', ProductUnitController::class);


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Route::prefix('forecast-pembelian')->name('forecast-pembelian.')->group(function () {
//     Route::get('/', function () {
//         return view('forecast-pembelian.index');
//     })->name('index');
//     Route::get('/detail', function () {
//         return view('forecast-pembelian.detail');
//     })->name('detail');
//     Route::get('/create', function () {
//         return view('forecast-pembelian.create');
//     })->name('create'); // Tambahan route create
// });
Route::resource('forecast_purchase', ForecastPurchaseController::class);


// Route::prefix('hpp-produk')->name('hpp-produk.')->group(function () {
//     Route::view('/', 'hpp-produk.index')->name('index');
//     Route::view('/create', 'hpp-produk.create')->name('create');
//     Route::view('/show', 'hpp-produk.create')->name('show'); // reuse detail view
// });

// Route::prefix('selling-price')->name('selling-price.')->group(function () {
//     Route::view('/', 'selling-price.index')->name('index');
//     Route::view('/create', 'selling-price.create')->name('create');
// });

Route::prefix('selling-price')->name('selling-price.')->group(function () {
    Route::get('/', [SellingPriceController::class, 'index'])->name('index');
    Route::get('/create', [SellingPriceController::class, 'create'])->name('create');
    Route::post('/', [SellingPriceController::class, 'store'])->name('store');
    Route::get('/{id}', [SellingPriceController::class, 'show'])->name('show');

    // Opsional untuk AJAX
    Route::get('/forecast/{id}/menus', [SellingPriceController::class, 'getForecastMenus'])->name('forecast.menus');
});
Route::get('/selling-price/{id}/product/{menu_id}', [SellingPriceController::class, 'showDetail'])->name('selling-price.show.detail');
Route::delete('/selling-price/{id}', [SellingPriceController::class, 'destroy'])->name('selling-price.destroy');


// Route untuk Biaya Bahan Baku
Route::get('/raw_material_costs', function () {
    return view('raw_material_costs.index');  // Halaman index untuk Biaya Bahan Baku
})->name('raw_material_costs.index');

Route::get('/raw_material_costs/create', function () {
    return view('raw_material_costs.create');  // Halaman create untuk Biaya Bahan Baku
})->name('raw_material_costs.create');

// // Route untuk Biaya Operasional
// Route::get('/operational_costs', function () {
//     return view('operational_costs.index');  // Halaman index untuk Biaya Operasional
// })->name('operational_costs.index');

// Route::get('/operational_costs/create', function () {
//     return view('operational_costs.create');  // Halaman create untuk Biaya Operasional
// })->name('operational_costs.create');

// // Route untuk Biaya Overhead
// Route::get('/overhead_costs', function () {
//     return view('overhead_costs.index');  // Halaman index untuk Biaya Overhead
// })->name('overhead_costs.index');

// Route::get('/overhead_costs/create', function () {
//     return view('overhead_costs.create');  // Halaman create untuk Biaya Overhead
// })->name('overhead_costs.create');

// // Route untuk Penyusutan Aset
// Route::get('/asset_depreciation', function () {
//     return view('asset_depreciation.index');  // Halaman index untuk Penyusutan Aset
// })->name('asset_depreciation.index');

// Route::get('/asset_depreciation/create', function () {
//     return view('asset_depreciation.create');  // Halaman create untuk Penyusutan Aset
// })->name('asset_depreciation.create');

// Route::view('/biaya', 'biaya.index')->name('biaya.index');
// Route::view('/biaya/create', 'biaya.create')->name('biaya.create');

Route::resource('suplier', SupplierController::class);
Route::resource('hpp-produk', HppProdukController::class);
Route::resource('biaya-operasional', BiayaOperasionalController::class);
Route::resource('biaya-overhead', BiayaOverheadController::class);
Route::resource('penyusutan-aset', PenyusutanAsetController::class);
Route::resource('kategori', CategoryController::class);
Route::get('produk-kategori', [ProductCategoryController::class, 'index'])->name('produk-kategori.index');
Route::put('produk-kategori/{product}', [ProductCategoryController::class, 'update'])->name('produk-kategori.update');

Route::prefix('penjualan')->group(function () {
    Route::get('/', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::post('/store', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::get('/invoice/{id}', [PenjualanController::class, 'invoice'])->name('penjualan.invoice');
});

Route::prefix('data-master')->name('data-produk.')->group(function () {

    Route::get('/produk', function () {
        return view('data-master.data-produk.index');
    })->name('index');

    Route::get('/produk/create', function () {
        return view('data-master.data-produk.create');
    })->name('create');

    Route::get('/produk/show', function () {
        return view('data-master.data-produk.show');
    })->name('show');

    Route::get('/produk/edit', function () {
        return view('data-master.data-produk.edit');
    })->name('edit');
});

// PROVINSI
Route::view(
    '/data-master/wilayah/provinsi',
    'data-master.data-wilayah-indo.provinsi.index'
)->name('wilayah.provinsi.index');

Route::view(
    '/data-master/wilayah/provinsi/create',
    'data-master.data-wilayah-indo.provinsi.create'
)->name('wilayah.provinsi.create');

Route::view(
    '/data-master/wilayah/provinsi/edit',
    'data-master.data-wilayah-indo.provinsi.edit'
)->name('wilayah.provinsi.edit');


// KABUPATEN
Route::view(
    '/data-master/wilayah/kabupaten',
    'data-master.data-wilayah-indo.kabupaten.index'
)->name('wilayah.kabupaten.index');

Route::view(
    '/data-master/wilayah/kabupaten/create',
    'data-master.data-wilayah-indo.kabupaten.create'
)->name('wilayah.kabupaten.create');

Route::view(
    '/data-master/wilayah/kabupaten/edit',
    'data-master.data-wilayah-indo.kabupaten.edit'
)->name('wilayah.kabupaten.edit');


// KECAMATAN
Route::view(
    '/data-master/wilayah/kecamatan',
    'data-master.data-wilayah-indo.kecamatan.index'
)->name('wilayah.kecamatan.index');

Route::view(
    '/data-master/wilayah/kecamatan/create',
    'data-master.data-wilayah-indo.kecamatan.create'
)->name('wilayah.kecamatan.create');

Route::view(
    '/data-master/wilayah/kecamatan/edit',
    'data-master.data-wilayah-indo.kecamatan.edit'
)->name('wilayah.kecamatan.edit');


// KELURAHAN
Route::view(
    '/data-master/wilayah/kelurahan',
    'data-master.data-wilayah-indo.kelurahan.index'
)->name('wilayah.kelurahan.index');

Route::view(
    '/data-master/wilayah/kelurahan/create',
    'data-master.data-wilayah-indo.kelurahan.create'
)->name('wilayah.kelurahan.create');

Route::view(
    '/data-master/wilayah/kelurahan/edit',
    'data-master.data-wilayah-indo.kelurahan.edit'
)->name('wilayah.kelurahan.edit');

Route::prefix('mitra/sales-orders')
    ->name('mitra.sales-orders.')
    ->middleware(['auth'])
    ->group(function () {

        Route::view('/', 'mitra.sales-orders.index')
            ->name('index');

        Route::view('/create', 'mitra.sales-orders.create')
            ->name('create');

        Route::view('/{so}', 'mitra.sales-orders.show')->name('show');
        Route::view('/{so}/print', 'mitra.sales-orders.print')
            ->name('print');
    });

Route::prefix('mitra/purchase-orders')
    ->name('mitra.purchase-orders.')
    ->middleware(['auth'])
    ->group(function () {
        Route::view('/index', 'mitra.purchase-orders.index')
            ->name('index');
        Route::view('/create', 'mitra.purchase-orders.create')
            ->name('create');
        Route::view('/show', 'mitra.purchase-orders.show')
            ->name('show');
        Route::view('/approval', 'mitra.purchase-orders.approval')
            ->name('approval');
        Route::view('/print', 'mitra.purchase-orders.print')
            ->name('print');

    });

    Route::prefix('mitra/data-master')
        ->name('mitra.data-master.')
        ->middleware(['auth'])
        ->group(function () {

            Route::view('/index', 'mitra.data-master.index')
                ->name('index');

            Route::view('/create', 'mitra.data-master.create')
                ->name('create');

            Route::view('/show', 'mitra.data-master.show')
                ->name('show');

            Route::view('/edit', 'mitra.data-master.edit')
                ->name('edit');
        });


Route::prefix('cabang/purchase-orders')
    ->name('cabang.purchase-orders.')
    ->middleware(['auth'])
    ->group(function () {

        Route::view('/', 'cabang.purchase-orders.index')
            ->name('index');

        Route::view('/approval', 'cabang.purchase-orders.approval')
            ->name('approval');

        Route::view('/shipping', 'cabang.purchase-orders.shipping')
            ->name('shipping');

        Route::view('/receive', 'cabang.purchase-orders.receive')
            ->name('receive');
    });


Route::prefix('cabang/stocks')
    ->name('cabang.stocks.')
    ->middleware(['auth'])
    ->group(function () {

        Route::view('/', 'cabang.stocks.index')
            ->name('index');

        Route::view('/show', 'cabang.stocks.show')
            ->name('show');
    });







require __DIR__ . '/auth.php';
