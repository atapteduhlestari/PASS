<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductUnitController;
use App\Http\Controllers\ForecastSalesController;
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


Route::prefix('hpp-produk')->name('hpp-produk.')->group(function () {
    Route::view('/', 'hpp-produk.index')->name('index');
    Route::view('/create', 'hpp-produk.create')->name('create');
    Route::view('/show', 'hpp-produk.create')->name('show'); // reuse detail view
});

Route::prefix('selling-price')->name('selling-price.')->group(function () {
    Route::view('/', 'selling-price.index')->name('index');
    Route::view('/create', 'selling-price.create')->name('create');
});

// Route untuk Biaya Bahan Baku
Route::get('/raw_material_costs', function () {
    return view('raw_material_costs.index');  // Halaman index untuk Biaya Bahan Baku
})->name('raw_material_costs.index');

Route::get('/raw_material_costs/create', function () {
    return view('raw_material_costs.create');  // Halaman create untuk Biaya Bahan Baku
})->name('raw_material_costs.create');

// Route untuk Biaya Operasional
Route::get('/operational_costs', function () {
    return view('operational_costs.index');  // Halaman index untuk Biaya Operasional
})->name('operational_costs.index');

Route::get('/operational_costs/create', function () {
    return view('operational_costs.create');  // Halaman create untuk Biaya Operasional
})->name('operational_costs.create');

// Route untuk Biaya Overhead
Route::get('/overhead_costs', function () {
    return view('overhead_costs.index');  // Halaman index untuk Biaya Overhead
})->name('overhead_costs.index');

Route::get('/overhead_costs/create', function () {
    return view('overhead_costs.create');  // Halaman create untuk Biaya Overhead
})->name('overhead_costs.create');

// Route untuk Penyusutan Aset
Route::get('/asset_depreciation', function () {
    return view('asset_depreciation.index');  // Halaman index untuk Penyusutan Aset
})->name('asset_depreciation.index');

Route::get('/asset_depreciation/create', function () {
    return view('asset_depreciation.create');  // Halaman create untuk Penyusutan Aset
})->name('asset_depreciation.create');

Route::view('/biaya', 'biaya.index')->name('biaya.index');
Route::view('/biaya/create', 'biaya.create')->name('biaya.create');

Route::resource('suplier', SupplierController::class);





require __DIR__ . '/auth.php';
