<?php

use App\Http\Controllers\{ UnitController, ResepController, ProductController, ProfileController, CategoryController, SupplierController, HppProdukController, PenjualanController, ProductUnitController, WilayahIndoController, SellingPriceController, BiayaOverheadController, PenyusutanAsetController, ProductCategoryController, BiayaOperasionalController, ForecastPurchaseController, ForecastPenjualanController, SbuKoordinatorController, PartnerController, ProductAccessoryController, CustomerTypeController, CustomerController, ProjectController, PartnerKecamatanController, MasterKeanggotaanController, SalesOrderController, MasterTypeDocController, ItemRequestController,PipelineController,DaftarProjectsController, ProjectRegisterController,VisitTypeController,PenawaranController };
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Ajax\WilayahAjaxController;
use App\Http\Controllers\ProdukHppController;
use App\Http\Controllers\OrderSalesTrackingController;
use App\Http\Controllers\PipelinePFController;
use App\Http\Controllers\PipelineStageController;
use App\Http\Controllers\PerhitunganNilaiProduk\IkoArmourshieldController; 
use App\Http\Controllers\DocumentationController;
use App\Models\Partner;
use App\Models\SbuKoordinator; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request; 

/*
|--------------------------------------------------------------------------
| WEB
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('auth.login'));

/*
|--------------------------------------------------------------------------
| AUTH + DASHBOARD
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
     Route::get('/dashboard', function () {
        $user = auth()->user();
        
        if ($user->hasRole('admin_pusat')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('sbu_koordinator')) {
            return redirect()->route('sbu.dashboard');
        } elseif ($user->hasRole('partner')) {
            return redirect()->route('partnership.dashboard');
        } else {
            // Default fallback
            return view('dashboard');
        }
    })->name('dashboard');
    Route::get('/products/main-list', [ProductController::class, 'getMainProducts'])->name('products.main.list');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
     Route::get('/customer-types/by-category', [CustomerTypeController::class, 'getByCategory'])
        ->name('customer-types.by-category');
        Route::get('/pipeline/filter', [PipelineController::class, 'filter'])->name('pipeline.filter');
         // ✅ Route untuk kabupaten berdasarkan provinsi
        Route::get('/wilayah/kabupaten/{provinsi}', function ($provinsiId) {
            return \App\Models\WilayahIndo::where('parent_id', $provinsiId)
                ->orderBy('nama')
                ->get();
        })->name('wilayah.kabupaten');

        // ✅ Route untuk kecamatan (opsional)
        Route::get('/wilayah/kecamatan/{kabupaten}', function ($kabupatenId) {
            return \App\Models\WilayahIndo::where('parent_id', $kabupatenId)
                ->orderBy('nama')
                ->get();
        })->name('wilayah.kecamatan');
});
// Route API untuk ambil accessories - GLOBAL
Route::get('/products/{product}/accessories', [App\Http\Controllers\SalesOrderController::class, 'getAccessories'])
    ->name('products.accessories.api')
    ->middleware('auth');
Route::middleware(['auth', 'role:admin_pusat|sbu_koordinator'])
    ->prefix('ajax')
    ->name('ajax.')
    ->group(function () {

        // ✅ Route untuk provinsi berdasarkan SBU
        Route::get('/wilayah/provinsi/{sbu}', function ($sbuId) {
            return \App\Models\WilayahIndo::whereIn('id', function ($query) use ($sbuId) {
                $query->select('provinsi_id')
                    ->from('sbu_koordinator_wilayah')
                    ->where('sbu_koordinator_id', $sbuId);
            })->orderBy('nama')->get();
        })->name('wilayah.provinsi');

       
        // ✅ Route untuk partner induk (opsional)
        Route::get('/partner-induk/{kabupaten}', function ($kabupatenId) {
            return \App\Models\Partner::where('kabupaten_id', $kabupatenId)
                ->whereNull('parent_partner_id')
                ->get();
        })->name('partner.induk');
    });
Route::post('/mst-parameter/update-harga', [ProdukHppController::class, 'updateHargaProduk'])
    ->name('admin.mst_parameter.update-harga');
Route::post('/products/calculate-hpp', [ProductController::class, 'calculateHpp'])
    ->name('admin.products.calculate-hpp');
// Route::prefix('reports')->name('reports.')->middleware('auth')->group(function () {
//     Route::get('/extra-bonus', [App\Http\Controllers\Report\ExtraBonusReportController::class, 'index'])
//         ->name('extra-bonus.index')
//         ->middleware('role:admin_pusat|sbu_koordinator|partner');
//     Route::get('/extra-bonus/export-excel', [App\Http\Controllers\Report\ExtraBonusReportController::class, 'exportExcel'])
//         ->name('extra-bonus.export.excel')
//         ->middleware('role:admin_pusat|sbu_koordinator|partner');
//     Route::get('/extra-bonus/export-pdf', [App\Http\Controllers\Report\ExtraBonusReportController::class, 'exportPdf'])
//         ->name('extra-bonus.export.pdf')
//         ->middleware('role:admin_pusat|sbu_koordinator|partner');
// });
Route::get('/get-partners-by-sbu/{sbuId}', function ($sbuId) {
    return App\Models\Partner::where('sbu_koordinator_id', $sbuId)
        ->orderBy('nama_perusahaan')
        ->get(['id', 'nama_perusahaan', 'kode_partner']);
})->name('get-partners-by-sbu');
/*
|--------------------------------------------------------------------------
| ADMIN PUSAT
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin_pusat'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {



            // MASTER DATA
         Route::resource('projects', ProjectRegisterController::class)->parameters([
    'projects' => 'project:slug']);

    Route::get('/pipeline/{slug}/edit-from-project', [PipelineController::class, 'editFromProject'])
    ->name('admin.pipeline.edit-from-project');
    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/get-partners-by-sbu/{sbuId}', function ($sbuId) {
        return App\Models\Partner::where('sbu_koordinator_id', $sbuId)
            ->orderBy('nama_perusahaan')
            ->get(['id', 'nama_perusahaan', 'kode_partner']);
    })->name('get-partners-by-sbu');

     Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    
    // Create
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    
    // Show, Edit, Update, Delete PAKAI SLUG
    Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product:slug}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product:slug}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product:slug}', [ProductController::class, 'destroy'])->name('products.destroy');
        // MASTER DATA
          Route::resource('pipeline_pf', PipelinePFController::class);
          Route::resource('pipeline_stage', PipelineStageController::class);
        Route::resource('unit', UnitController::class);
        Route::resource('product_unit', ProductUnitController::class);
        Route::resource('kategori', CategoryController::class);
        Route::resource('suplier', SupplierController::class);
        Route::resource('sbu', SbuKoordinatorController::class);
        Route::resource('customers', CustomerController::class);
        Route::resource('customer-types', CustomerTypeController::class);
        Route::resource('partner-kecamatan', PartnerKecamatanController::class);
        Route::resource('master-keanggotaan', MasterKeanggotaanController::class);
        Route::resource('master-type-doc', MasterTypeDocController::class);
        Route::resource('mst_parameter', ProdukHppController::class);
        Route::resource('extra-bonus-tiers', App\Http\Controllers\Admin\ExtraBonusTierController::class);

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

        // MASTER WILAYAH
        Route::prefix('master')->group(function () {
            Route::get('/wilayah', [WilayahIndoController::class, 'index'])->name('wilayah.index');
            Route::post('/wilayah', [WilayahIndoController::class, 'store'])->name('wilayah.store');
            Route::put('/wilayah/{id}', [WilayahIndoController::class, 'update'])->name('wilayah.update');
            Route::delete('/wilayah/{id}', [WilayahIndoController::class, 'destroy'])->name('wilayah.destroy');
            Route::post('/wilayah/import', [WilayahIndoController::class, 'importProcess'])->name('wilayah.import');
        });

          Route::get('/customer-types/by-category', [CustomerTypeController::class, 'getByCategory'])
        ->name('customer-types.by-category');

        Route::post('/partners/store-temporary', [PartnerController::class, 'storeTemporary'])->name('partners.store-temporary');
 Route::get('ajax/wilayah/kabupaten/{provinsiId}', [WilayahIndoController::class, 'getKabupaten']);
    Route::get('ajax/wilayah/kecamatan/{kabupatenId}', [WilayahIndoController::class, 'getKecamatan']);
    Route::get('ajax/partners-by-sbu/{sbuId}', [PipelineController::class, 'getPartnersBySbu']);
    Route::get('ajax/customers-by-partner/{partnerId}', [PipelineController::class, 'getCustomersByPartner']);
    Route::get('ajax/generate-pipeline-code-admin/{partnerId}', [PipelineController::class, 'generatePipelineCodeForAdmin']);
     Route::get('ajax/check-partner-by-wilayah/{kodeWilayah}', [PipelineController::class, 'checkPartnerByWilayah']);
     Route::get('ajax/stakeholders-by-partner/{partnerId}', [PipelineController::class, 'getStakeholdersByPartner']);
     Route::get('/ajax/get-wilayah-by-partner/{partnerId}', [PipelineController::class, 'getWilayahByPartner']);
     Route::get('/users/search', [UserController::class, 'search'])->name('users.search');
        // AJAX DATA
        // Route::prefix('ajax')->name('ajax.')->group(function () {
        //     Route::get('/wilayah/provinsi/{sbu}', function ($sbuId) {
        //         return \App\Models\WilayahIndo::whereIn('id', function ($query) use ($sbuId) {
        //             $query->select('provinsi_id')
        //                 ->from('sbu_koordinator_wilayah')
        //                 ->where('sbu_koordinator_id', $sbuId);
        //         })->orderBy('nama')->get();
        //     })->name('wilayah.provinsi');

        //     Route::get('/wilayah/kabupaten/{provinsi}', function ($provinsiId) {
        //         return \App\Models\WilayahIndo::where('parent_id', $provinsiId)->get();
        //     })->name('wilayah.kabupaten');

        //     Route::get('/wilayah/kecamatan/{kabupaten}', function ($kabupatenId) {
        //         return \App\Models\WilayahIndo::where('parent_id', $kabupatenId)->get();
        //     })->name('wilayah.kecamatan');

        //     Route::get('/partner-induk/{kabupaten}', function ($kabupatenId) {
        //         return \App\Models\Partner::where('kabupaten_id', $kabupatenId)
        //             ->whereNull('parent_partner_id')->get();
        //     })->name('partner.induk');
        // });

        // SALES ORDER
        Route::get('/sales-orders/create-from-penawaran/{slug}', [SalesOrderController::class, 'createFromPenawaran'])
            ->name('sales-orders.create-from-penawaran');
        Route::resource('sales-orders', SalesOrderController::class)->parameters([
            'sales-order' => 'salesOrder:slug' // Binding dengan slug
        ]);
        Route::get(
            'sales-orders/{salesOrder:slug}/print', // Gunakan slug
            [SalesOrderController::class, 'print']
        )->name('sales-orders.print');

        Route::post(
            'sales-orders/{salesOrder:slug}/update-status', // Gunakan slug
            [SalesOrderController::class, 'updateStatus']
        )->name('sales-orders.update-status');

        Route::get('sales-orders/{salesOrder:slug}/profit-loss', [SalesOrderController::class, 'profitLoss'])
            ->name('sales-orders.profit-loss');
        Route::get('sales-orders/{salesOrder:slug}/profit-loss/print', [SalesOrderController::class, 'profitLossPrint'])  // ✅ TAMBAHKAN
            ->name('sales-orders.profit-loss.print');
    // DOKUMEN
        Route::post(
            'sales-orders/{salesOrder:slug}/upload-document', // Gunakan slug
            [SalesOrderController::class, 'uploadDocument']
        )->name('sales-orders.upload-document');
        Route::put(
            'sales-orders/{salesOrder:slug}/update-document/{document}', // Gunakan slug
            [SalesOrderController::class, 'updateDocument']
        )->name('sales-orders.update-document');
        Route::delete(
            'sales-orders/{salesOrder:slug}/delete-document/{document}', // Gunakan slug
            [SalesOrderController::class, 'deleteDocument']
        )->name('sales-orders.delete-document');
        

    //ambil data product untuk so
    Route::get('/products/{product}/accessories', [App\Http\Controllers\SalesOrderController::class, 'getAccessories'])->name('products.accessories');
        // ✅ ITEM REQUEST UNTUK ADMIN (FULL ACCESS)
        Route::prefix('item-requests')->name('item-requests.')->group(function () {
            Route::get('/', [ItemRequestController::class, 'index'])->name('index');
            Route::get('/create-from-so/{salesOrder}', [ItemRequestController::class, 'createFromSo'])->name('create-from-so');
            Route::post('/generate-from-so/{salesOrder}', [ItemRequestController::class, 'generateFromSo'])->name('generate-from-so');
            Route::get('/{itemRequest:slug}', [ItemRequestController::class, 'show'])->name('show');
            Route::get('/{itemRequest:slug}/edit', [ItemRequestController::class, 'edit'])->name('edit');
            Route::put('/{itemRequest:slug}', [ItemRequestController::class, 'update'])->name('update');
            Route::delete('/{itemRequest:slug}', [ItemRequestController::class, 'destroy'])->name('destroy');
            Route::get('/{itemRequest:slug}/print', [ItemRequestController::class, 'print'])->name('print');
            Route::post('/{itemRequest:slug}/update-status', [ItemRequestController::class, 'updateStatus'])->name('update-status');
        });
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/bonus', [App\Http\Controllers\Report\BonusReportController::class, 'index'])
            ->name('bonus.index');
        Route::get('/bonus/export-excel', [App\Http\Controllers\Report\BonusReportController::class, 'exportExcel'])
            ->name('bonus.export.excel');
        Route::get('/bonus/export-pdf', [App\Http\Controllers\Report\BonusReportController::class, 'exportPdf'])
            ->name('bonus.export.pdf');
        Route::get('/bonus/print', [App\Http\Controllers\Report\BonusReportController::class, 'print'])
            ->name('bonus.print');
        Route::get('/extra-bonus', [App\Http\Controllers\Report\ExtraBonusReportController::class, 'index'])
            ->name('extra-bonus.index');
        Route::get('/extra-bonus/export-excel', [App\Http\Controllers\Report\ExtraBonusReportController::class, 'exportExcel'])
            ->name('extra-bonus.export.excel');
        Route::get('/extra-bonus/export-pdf', [App\Http\Controllers\Report\ExtraBonusReportController::class, 'exportPdf'])
            ->name('extra-bonus.export.pdf');
    });
Route::resource('penawaran', PenawaranController::class);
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
        Route::resource('master-type-doc', MasterTypeDocController::class);
   
       Route::resource('visit-types', VisitTypeController::class)->parameters([
    'visit-types' => 'visit-type:slug'
]);
        // USERS
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::post('/wilayah/import', [WilayahIndoController::class, 'importProcess'])
            ->name('wilayah.import.process');

             Route::resource('projects', ProjectRegisterController::class)->parameters([
    'projects' => 'project:slug'
]);

// Pipeline
Route::prefix('pipeline')->name('pipeline.')->group(function () {
     // Route untuk create pipeline dari project register
    Route::get('/create-from-project', [PipelineController::class, 'createFromProject'])
    ->name('create-from-project.unique'); // Hanya satu kurung kurawal di sini
    Route::post('/store-generate', [PipelineController::class, 'storeGenerate'])
    ->name('store-generate');

    Route::get('/', [PipelineController::class, 'index'])->name('index');
    Route::get('/create', [PipelineController::class, 'create'])->name('create');
    Route::post('/', [PipelineController::class, 'store'])->name('store');
    Route::get('/{slug}', [PipelineController::class, 'show'])->name('show');
    Route::get('/{slug}/edit', [PipelineController::class, 'edit'])->name('edit');
    Route::put('/{slug}', [PipelineController::class, 'update'])->name('update');
    Route::delete('/{slug}', [PipelineController::class, 'destroy'])->name('destroy');
    
    // Documents
    Route::get('/{slug}/documents', [PipelineController::class, 'documents'])->name('documents');
    Route::post('/{slug}/documents', [PipelineController::class, 'uploadDocument'])->name('documents.upload');
    Route::delete('/documents/{docId}', [PipelineController::class, 'deleteDocument'])->name('documents.delete');
    
    // Stakeholders
    Route::post('/{slug}/stakeholders', [PipelineController::class, 'addStakeholder'])->name('stakeholders.add');
    Route::delete('/stakeholders/{shId}', [PipelineController::class, 'removeStakeholder'])->name('stakeholders.remove');
    
    // Report
    Route::get('/{slug}/report', [PipelineController::class, 'report'])->name('report');

    // api produk
     // API Routes untuk modal
    Route::get('/api/products/search', [PipelineController::class, 'searchProducts'])->name('api.products.search');
    Route::get('/api/products/{productId}/accessories', [PipelineController::class, 'getProductAccessories'])->name('api.products.accessories');
    Route::get('/api/products/{productId}', [PipelineController::class, 'getProduct'])->name('api.products.detail');

   
});

Route::get('/pipeline/admin/create', [PipelineController::class, 'createAdmin'])->name('pipeline.createAdmin');
    Route::post('/pipeline/store-sbu', [PipelineController::class, 'storeAdmin'])->name('pipeline.storeAdmin'); 
    });

/*
|--------------------------------------------------------------------------
| PURCHASE ORDER (GLOBAL)
|--------------------------------------------------------------------------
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
Route::middleware(['auth', 'role:sbu_koordinator'])
    ->prefix('sbu')
    ->name('sbu.')
    ->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Sbu\DashboardController::class, 'index'])
        ->name('dashboard');
         Route::get('/ajax/check-partner-by-wilayah/{kodeWilayah}', [PipelineController::class, 'checkPartnerByWilayah']);
    //ambil data product untuk so
      Route::post(
            'sales-orders/{salesOrder:slug}/update-status', // Gunakan slug
            [SalesOrderController::class, 'updateStatus']
        )->name('sales-orders.update-status');
      Route::get('/sales-orders/create-from-penawaran/{slug}', [SalesOrderController::class, 'createFromPenawaran'])
            ->name('sales-orders.create-from-penawaran');
    Route::get('/products/{product}/accessories', [App\Http\Controllers\SalesOrderController::class, 'getAccessories'])->name('products.accessories');
        // PENJUALAN
        Route::prefix('penjualan')->name('penjualan.')->group(function () {
            Route::get('/', [PenjualanController::class, 'index'])->name('index');
            Route::post('/store', [PenjualanController::class, 'store'])->name('store');
            Route::get('/invoice/{id}', [PenjualanController::class, 'invoice'])->name('invoice');
        });
         Route::resource('sbu', SbuKoordinatorController::class);

           Route::get('/reports/extra-bonus/get-partners', [ExtraBonusReportController::class, 'getPartners'])
        ->name('sbu.reports.extra-bonus.get-partners');
    
    Route::get('/reports/extra-bonus/export-rekap-excel', [ExtraBonusReportController::class, 'exportRekapExcel'])
        ->name('sbu.reports.extra-bonus.export-rekap-excel');
 // DOKUMEN
   Route::post('/sales-orders/store', [SalesOrderController::class, 'store'])
            ->name('sales-orders.store');
        Route::post(
            'sales-orders/{salesOrder:slug}/upload-document', // Gunakan slug
            [SalesOrderController::class, 'uploadDocument']
        )->name('sales-orders.upload-document');
        Route::put(
            'sales-orders/{salesOrder:slug}/update-document/{document}', // Gunakan slug
            [SalesOrderController::class, 'updateDocument']
        )->name('sales-orders.update-document');
        Route::delete(
            'sales-orders/{salesOrder:slug}/delete-document/{document}', // Gunakan slug
            [SalesOrderController::class, 'deleteDocument']
        )->name('sales-orders.delete-document');

          Route::resource('sales-orders', SalesOrderController::class)->parameters([
            'sales-order' => 'salesOrder:slug' // Binding dengan slug
        ]);
        Route::get(
            'sales-orders/{salesOrder:slug}/print', // Gunakan slug
            [SalesOrderController::class, 'print']
        )->name('sales-orders.print');
      
    // SALES ORDER (READ ONLY)
        Route::get('sales-orders', [SalesOrderController::class, 'index'])->name('sales-orders.index');
        Route::get('sales-orders', [SalesOrderController::class, 'index'])->name('sales-orders.index');
        Route::get('sales-orders/{salesOrder:slug}', [SalesOrderController::class, 'show'])->name('sales-orders.show');
            Route::get('sales-orders/{salesOrder:slug}/print', [SalesOrderController::class, 'print'])->name('sales-orders.print'); // Gunakan slug
        Route::get('sales-orders/{salesOrder:slug}/profit-loss', [SalesOrderController::class, 'profitLoss'])
            ->name('sales-orders.profit-loss');
        Route::get('sales-orders/{salesOrder:slug}/profit-loss/print', [SalesOrderController::class, 'profitLossPrint'])  // ✅ TAMBAHKAN
            ->name('sales-orders.profit-loss.print');
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/bonus', [App\Http\Controllers\Report\BonusReportController::class, 'index'])
                ->name('bonus.index');
            Route::get('/bonus/export-excel', [App\Http\Controllers\Report\BonusReportController::class, 'exportExcel'])
                ->name('bonus.export.excel');
            Route::get('/bonus/export-pdf', [App\Http\Controllers\Report\BonusReportController::class, 'exportPdf'])
                ->name('bonus.export.pdf');
            Route::get('/bonus/print', [App\Http\Controllers\Report\BonusReportController::class, 'print'])
                ->name('bonus.print');
            Route::get('/extra-bonus', [App\Http\Controllers\Report\ExtraBonusReportController::class, 'index'])
                ->name('extra-bonus.index');
            Route::get('/extra-bonus/export-excel', [App\Http\Controllers\Report\ExtraBonusReportController::class, 'exportExcel'])
                ->name('extra-bonus.export.excel');
            Route::get('/extra-bonus/export-pdf', [App\Http\Controllers\Report\ExtraBonusReportController::class, 'exportPdf'])
                ->name('extra-bonus.export.pdf');
        });

         Route::get('/item-requests/create-from-so/{salesOrder}', [ItemRequestController::class, 'createFromSO'])
            ->name('item-requests.create-from-so');
        Route::post('/item-requests/store', [ItemRequestController::class, 'store'])
            ->name('item-requests.store');
             Route::post('/item-requests/generate-from-so/{salesOrderId}', [ItemRequestController::class, 'generateFromSo'])
            ->name('item-requests.generate-from-so');
             Route::post('/item-requests/{itemRequest}/update-status', [ItemRequestController::class, 'updateStatus'])
            ->name('item-requests.update-status');
    // CABANG
    Route::view('/cabang/stocks', 'cabang.stocks.index')->name('cabang.stocks.index');
        Route::view('/cabang/purchase-orders', 'cabang.purchase-orders.index')->name('cabang.purchase-orders.index');

        // ✅ ITEM REQUEST UNTUK SBU (READ ONLY)
        Route::prefix('item-requests')->name('item-requests.')->group(function () {
            Route::get('/', [ItemRequestController::class, 'index'])->name('index');
            Route::get('/{itemRequest:slug}', [ItemRequestController::class, 'show'])->name('show');
            Route::get('/{itemRequest:slug}/print', [ItemRequestController::class, 'print'])->name('print');
        });

         Route::prefix('master')->group(function () {
            Route::get('/wilayah', [WilayahIndoController::class, 'index'])->name('wilayah.index');
            Route::post('/wilayah', [WilayahIndoController::class, 'store'])->name('wilayah.store');
            Route::put('/wilayah/{id}', [WilayahIndoController::class, 'update'])->name('wilayah.update');
            Route::delete('/wilayah/{id}', [WilayahIndoController::class, 'destroy'])->name('wilayah.destroy');
            Route::post('/wilayah/import', [WilayahIndoController::class, 'importProcess'])->name('wilayah.import');
        });

           Route::resource('partner-kecamatan', PartnerKecamatanController::class);
                   Route::resource('customers', CustomerController::class);
                           Route::resource('products', ProductController::class);

                           Route::prefix('pipeline')->name('pipeline.')->group(function () {
    Route::get('/', [PipelineController::class, 'index'])->name('index');
    Route::get('/create', [PipelineController::class, 'create'])->name('create');
    Route::post('/', [PipelineController::class, 'store'])->name('store');
    Route::get('/{slug}', [PipelineController::class, 'show'])->name('show');
    Route::get('/{slug}/edit', [PipelineController::class, 'edit'])->name('edit');
    Route::put('/{slug}', [PipelineController::class, 'update'])->name('update');
    Route::delete('/{slug}', [PipelineController::class, 'destroy'])->name('destroy');
    
    // Documents
    Route::get('/{slug}/documents', [PipelineController::class, 'documents'])->name('documents');
    Route::post('/{slug}/documents', [PipelineController::class, 'uploadDocument'])->name('documents.upload');
    Route::delete('/documents/{docId}', [PipelineController::class, 'deleteDocument'])->name('documents.delete');
    
    // Stakeholders
    Route::post('/{slug}/stakeholders', [PipelineController::class, 'addStakeholder'])->name('stakeholders.add');
    Route::delete('/stakeholders/{shId}', [PipelineController::class, 'removeStakeholder'])->name('stakeholders.remove');
    
    // Report
    Route::get('/{slug}/report', [PipelineController::class, 'report'])->name('report');

    // api produk
     Route::get('/api/products/search', [PipelineController::class, 'searchProducts'])->name('api.products.search');
    Route::get('/api/products/{productId}/accessories', [PipelineController::class, 'getProductAccessories'])->name('api.products.accessories');
    Route::get('/api/products/{productId}', [PipelineController::class, 'getProduct'])->name('api.products.detail');

});
Route::resource('penawaran', PenawaranController::class);
// Pipeline SBU
 Route::get('/pipeline/sbu/create', [PipelineController::class, 'createSbu'])->name('pipeline.createSbu');
    Route::post('/pipeline/store-sbu', [PipelineController::class, 'storeSbu'])->name('pipeline.storeSbu'); 

    });

/*
|--------------------------------------------------------------------------
| PARTNER (ADMIN & SBU) - UNTUK CRUD PARTNER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin_pusat|sbu_koordinator'])
    ->prefix('ajax')
    ->name('ajax.')
    ->group(function () {
        Route::get('/provinsi/by-sbu/{sbuId}', [WilayahAjaxController::class, 'provinsiBySbu'])
            ->name('provinsi.by-sbu');
        Route::get('/kabupaten/by-provinsi/{provinsiId}', [WilayahAjaxController::class, 'kabupatenByProvinsi'])
            ->name('kabupaten.by-provinsi');
    });

Route::middleware(['auth', 'role:admin_pusat|sbu_koordinator|partner'])
    ->prefix('partners')
    ->name('partners.')
    ->group(function () {
        Route::get('/', [PartnerController::class, 'index'])->name('index');
        Route::get('/create', [PartnerController::class, 'create'])->name('create');
        Route::post('/', [PartnerController::class, 'store'])->name('store');
        Route::get('/{partner}', [PartnerController::class, 'show'])->name('show');
        Route::get('/{partner}/edit', [PartnerController::class, 'edit'])->name('edit');
        Route::put('/{partner}', [PartnerController::class, 'update'])->name('update');
        Route::delete('/{partner}', [PartnerController::class, 'destroy'])->name('destroy');
    });

// AJAX WILAYAH (UNTUK PARTNER)
Route::middleware(['auth'])
    ->prefix('ajax')
    ->name('ajax.')
    ->group(function () {
        Route::get(
            '/provinsi/by-sbu/{sbuId}',
            [WilayahAjaxController::class, 'provinsiBySbu']
        )->name('provinsi.by-sbu');
        Route::get(
            '/kabupaten/by-provinsi/{provinsiId}',
            [WilayahAjaxController::class, 'kabupatenByProvinsi']
        )->name('kabupaten.by-provinsi');
    });

/*
|--------------------------------------------------------------------------
| PARTNERSHIP
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:partner'])
    ->prefix('partnership')
    ->name('partnership.')
    ->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Partner\DashboardController::class, 'index'])
        ->name('dashboard');
    //ambil data product untuk so
    Route::get('/products/{product}/accessories', [App\Http\Controllers\SalesOrderController::class, 'getAccessories'])->name('products.accessories');
    // SALES ORDER
        Route::resource('sales-orders', SalesOrderController::class)->parameters([
            'sales-order' => 'salesOrder:slug' // Binding dengan slug
        ]);
        Route::get(
            'sales-orders/{salesOrder:slug}/print', // Gunakan slug
            [SalesOrderController::class, 'print']
        )->name('sales-orders.print');
        Route::post(
            'sales-orders/{salesOrder:slug}/update-status', // Gunakan slug
            [SalesOrderController::class, 'updateStatus']
        )->name('sales-orders.update-status');

        // DOKUMEN
        Route::post(
            'sales-orders/{salesOrder:slug}/upload-document', // Gunakan slug
            [SalesOrderController::class, 'uploadDocument']
        )->name('sales-orders.upload-document');
        Route::put(
            'sales-orders/{salesOrder:slug}/update-document/{document}', // Gunakan slug
            [SalesOrderController::class, 'updateDocument']
        )->name('sales-orders.update-document');
        Route::delete(
            'sales-orders/{salesOrder:slug}/delete-document/{document}', // Gunakan slug
            [SalesOrderController::class, 'deleteDocument']
        )->name('sales-orders.delete-document');
        Route::get('sales-orders/{salesOrder:slug}/profit-loss', [SalesOrderController::class, 'profitLoss'])
            ->name('sales-orders.profit-loss');
        Route::get('sales-orders/{salesOrder:slug}/profit-loss/print', [SalesOrderController::class, 'profitLossPrint'])  // ✅ TAMBAHKAN
            ->name('sales-orders.profit-loss.print');
    // CUSTOMERS
        Route::resource('customers', CustomerController::class);
        Route::get('/customer-types', [CustomerController::class, 'getTypesByCategory'])
            ->name('customer-types.by-category');
        // PROJECTS

             Route::resource('item-requests', ItemRequestController::class);
        Route::resource('projects', ProjectController::class);
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/bonus', [App\Http\Controllers\Report\BonusReportController::class, 'index'])
                ->name('bonus.index');
            Route::get('/bonus/export-excel', [App\Http\Controllers\Report\BonusReportController::class, 'exportExcel'])
                ->name('bonus.export.excel');
            Route::get('/bonus/export-pdf', [App\Http\Controllers\Report\BonusReportController::class, 'exportPdf'])
                ->name('bonus.export.pdf');
            Route::get('/bonus/print', [App\Http\Controllers\Report\BonusReportController::class, 'print'])
                ->name('bonus.print');
            Route::get('/extra-bonus', [App\Http\Controllers\Report\ExtraBonusReportController::class, 'index'])
                ->name('extra-bonus.index');
            Route::get('/extra-bonus/export-excel', [App\Http\Controllers\Report\ExtraBonusReportController::class, 'exportExcel'])
                ->name('extra-bonus.export.excel');
            Route::get('/extra-bonus/export-pdf', [App\Http\Controllers\Report\ExtraBonusReportController::class, 'exportPdf'])
                ->name('extra-bonus.export.pdf');
        });

        Route::prefix('master')->group(function () {
            Route::get('/wilayah', [WilayahIndoController::class, 'index'])->name('wilayah.index');
            Route::post('/wilayah', [WilayahIndoController::class, 'store'])->name('wilayah.store');
            Route::put('/wilayah/{id}', [WilayahIndoController::class, 'update'])->name('wilayah.update');
            Route::delete('/wilayah/{id}', [WilayahIndoController::class, 'destroy'])->name('wilayah.destroy');
            Route::post('/wilayah/import', [WilayahIndoController::class, 'importProcess'])->name('wilayah.import');
        });

        Route::get('ajax/check-partner-by-wilayah/{kodeWilayah}', [PipelineController::class, 'checkPartnerByWilayah']);
        Route::get('/ajax/check-partner-by-wilayah/{kodeWilayah}', [ProjectRegisterController::class, 'checkPartnerByWilayah'])->name('ajax.check.partner.by.wilayah');

          // PROJECTS
        Route::resource('projects', ProjectController::class);

        // Daftar Project
        Route::prefix('daftar_projects')->name('daftar_projects.')->group(function () {
    Route::get('/', [DaftarProjectsController::class, 'index'])->name('index');
    Route::get('/{slug}', [DaftarProjectsController::class, 'show'])->name('show');});
    Route::get('/pipeline/{slug}/edit-from-project', [PipelineController::class, 'editFromProject'])
    ->name('partnership.pipeline.edit-from-project');
         // PIPELINE
Route::prefix('pipeline')->name('pipeline.')->group(function () {
     // Route untuk create pipeline dari project register
    Route::get('/create-from-project', [PipelineController::class, 'createFromProject'])
    ->name('create-from-project.unique'); // Hanya satu kurung kurawal di sini
    Route::post('/store-generate', [PipelineController::class, 'storeGenerate'])
    ->name('store-generate');

    Route::get('/', [PipelineController::class, 'index'])->name('index');
    Route::get('/create', [PipelineController::class, 'create'])->name('create');
    Route::post('/', [PipelineController::class, 'store'])->name('store');
    Route::get('/{slug}', [PipelineController::class, 'show'])->name('show');
    Route::get('/{slug}/edit', [PipelineController::class, 'edit'])->name('edit');
    Route::put('/{slug}', [PipelineController::class, 'update'])->name('update');
    Route::delete('/{slug}', [PipelineController::class, 'destroy'])->name('destroy');

   // Route untuk edit pipeline dari project register
Route::get('/{slug}/edit-from-project', [PipelineController::class, 'editFromProject'])->name('edit_project_pipeline');
    
    // Documents
    Route::get('/{slug}/documents', [PipelineController::class, 'documents'])->name('documents');
    Route::post('/{slug}/documents', [PipelineController::class, 'uploadDocument'])->name('documents.upload');
    Route::delete('/documents/{docId}', [PipelineController::class, 'deleteDocument'])->name('documents.delete');
    
    // Stakeholders
    Route::post('/{slug}/stakeholders', [PipelineController::class, 'addStakeholder'])->name('stakeholders.add');
    Route::delete('/stakeholders/{shId}', [PipelineController::class, 'removeStakeholder'])->name('stakeholders.remove');
    
    // Report
    Route::get('/{slug}/report', [PipelineController::class, 'report'])->name('report');

    // api produk
     // API Routes untuk modal
    Route::get('/api/products/search', [PipelineController::class, 'searchProducts'])->name('api.products.search');
    Route::get('/api/products/{productId}/accessories', [PipelineController::class, 'getProductAccessories'])->name('api.products.accessories');
    Route::get('/api/products/{productId}', [PipelineController::class, 'getProduct'])->name('api.products.detail');

   
});
        // ✅ ITEM REQUEST UNTUK PARTNER (FULL ACCESS, TANPA DELETE)
        Route::prefix('item-requests')->name('item-requests.')->group(function () {
            Route::get('/', [ItemRequestController::class, 'index'])->name('index');
            Route::get('/create-from-so/{salesOrder}', [ItemRequestController::class, 'createFromSo'])->name('create-from-so');
            Route::post('/generate-from-so/{salesOrder}', [ItemRequestController::class, 'generateFromSo'])->name('generate-from-so');
            Route::get('/{itemRequest:slug}', [ItemRequestController::class, 'show'])->name('show');
            Route::get('/{itemRequest:slug}/edit', [ItemRequestController::class, 'edit'])->name('edit');
            Route::put('/{itemRequest:slug}', [ItemRequestController::class, 'update'])->name('update');
            Route::get('/{itemRequest:slug}/print', [ItemRequestController::class, 'print'])->name('print');
            Route::post('/{itemRequest:slug}/update-status', [ItemRequestController::class, 'updateStatus'])->name('update-status');
            // Partner tidak bisa delete IR
        });

        // PURCHASE ORDER
        Route::prefix('purchase-orders')->name('purchase-orders.')->group(function () {
            Route::view('/', 'mitra.purchase-orders.index')->name('index');
            Route::view('/create', 'mitra.purchase-orders.create')->name('create');
            Route::view('/{id}', 'mitra.purchase-orders.show')->name('show');
            Route::view('/{id}/edit', 'mitra.purchase-orders.edit')->name('edit');
            Route::view('/{id}/print', 'mitra.purchase-orders.print')->name('print');
        });

        Route::resource('partner-kecamatan', PartnerKecamatanController::class);
 Route::resource('products', ProductController::class);
 Route::get(
            'sales-orders/create-from-penawaran/{penawaranId?}/{slug?}',
            [SalesOrderController::class, 'createFromPenawaran']
        )
            ->name('sales-orders.create-from-penawaran');

    });

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
/*

|--------------------------------------------------------------------------
| PENAWARAN ROUTES
|--------------------------------------------------------------------------
*/
Route::resource('penawaran', PenawaranController::class);
Route::get('/penawaran/{slug}/invoice', [PenawaranController::class, 'invoice'])->name('penawaran.invoice');
Route::get('/penawaran/{id}/aksesories', [PenawaranController::class, 'getAksesories']);
Route::get('/penawaran/{slug}/edit', [PenawaranController::class, 'edit'])->name('penawaran.edit');
// Route untuk form revisi - PAKAI SATU SAJA
Route::get('/penawaran/{slug}/revisi', [PenawaranController::class, 'createRevisi'])->name('penawaran.revisi');

// Route untuk menyimpan data revisi (POST) 
Route::post('/penawaran/store-revisi', [PenawaranController::class, 'storeRevisi'])->name('penawaran.storeRevisi');
Route::get('/get-partner-data/{partnerId}', [App\Http\Controllers\PenawaranController::class, 'getPartnerData'])->name('penawaran.get-partner-data');
Route::get('/get-customers-by-partner/{partnerId}', [App\Http\Controllers\PenawaranController::class, 'getCustomersByPartner'])->name('penawaran.get-customers');

// Laba Rugi
Route::get('/penawaran/{penawaran:slug}/laba-rugi', [App\Http\Controllers\PenawaranController::class, 'labaRugi'])->name('penawaran.laba-rugi');
Route::get('/penawaran/{penawaran:slug}/laba-rugi/print', [App\Http\Controllers\PenawaranController::class, 'labaRugiPrint'])->name('penawaran.laba-rugi.print');
Route::get('/penawaran/{penawaran:slug}/generate-so', [App\Http\Controllers\PenawaranController::class, 'generateSO'])->name('penawaran.generate-so');
/*
|--------------------------------------------------------------------------
| PROJECT REGISTER ROUTES
|--------------------------------------------------------------------------
*/
Route::delete('/admin-proyek/projects/{slug}', [ProjectRegisterController::class, 'destroy'])
    ->name('admin-proyek.projects.destroy');

Route::middleware(['auth', 'role:admin_proyek|admin_pusat'])
    ->prefix('admin-proyek')
    ->name('admin-proyek.')
    ->group(function () {
         Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
 Route::resource('projects', ProjectRegisterController::class)->parameters([
    'projects' => 'project:slug'
]);

 Route::resource('sbu', SbuKoordinatorController::class);
  Route::prefix('master')->group(function () {
            Route::get('/wilayah', [WilayahIndoController::class, 'index'])->name('wilayah.index');
            Route::post('/wilayah', [WilayahIndoController::class, 'store'])->name('wilayah.store');
            Route::put('/wilayah/{id}', [WilayahIndoController::class, 'update'])->name('wilayah.update');
            Route::delete('/wilayah/{id}', [WilayahIndoController::class, 'destroy'])->name('wilayah.destroy');
            Route::post('/wilayah/import', [WilayahIndoController::class, 'importProcess'])->name('wilayah.import');
        });
  Route::resource('sbu', SbuKoordinatorController::class);
        Route::resource('products', ProductController::class);
  Route::post('customers/ajax-store', [CustomerController::class, 'storeAjax'])->name('customers.ajax-store');
    });
       Route::post('/partners/store-temporary', [PartnerController::class, 'storeTemporary'])->name('partners.store-temporary');

    Route::get('ajax/check-partner-by-wilayah/{kodeWilayah}', [PipelineController::class, 'checkPartnerByWilayah']);

    Route::prefix('daftar-projects')->name('daftar-projects.')->group(function () {
    Route::get('/', [DaftarProjectsController::class, 'index'])->name('index');
    Route::get('/{slug}', [DaftarProjectsController::class, 'show'])->name('show');
});
 Route::get('ajax/check-partner-by-wilayah/{kodeWilayah}', [PipelineController::class, 'checkPartnerByWilayah']);
Route::get('/projects/filter', [ProjectRegisterController::class, 'filter'])->name('admin-proyek.projects.filter');

// routes/web.php
 // Route untuk send to pipeline (didefinisikan sebelum resource route)
    Route::post('projects/send-to-pipeline', [ProjectRegisterController::class, 'sendToPipeline'])
        ->name('admin-proyek.projects.send-to-pipeline'); // ← cukup ini saja, karena sudah ada prefix admin-proyek.
Route::post('projects/send-all-pipeline', [ProjectRegisterController::class, 'sendAllToPipeline'])
    ->name('admin-proyek.projects.send-all-pipeline');

        /*
|--------------------------------------------------------------------------
| PIPELINE ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/pipeline/export-excel', [PipelineController::class, 'exportExcel'])->name('pipeline.export-excel');

    // Pipeline routes
Route::prefix('pipeline')->name('pipeline.')->group(function () {

    Route::get('/', [PipelineController::class, 'index'])->name('index');
    Route::get('/create', [PipelineController::class, 'create'])->name('create');
    Route::post('/', [PipelineController::class, 'store'])->name('store');
    Route::get('/{slug}', [PipelineController::class, 'show'])->name('show');
    Route::get('/{slug}/edit', [PipelineController::class, 'edit'])->name('edit');
    Route::put('/{slug}', [PipelineController::class, 'update'])->name('update');
    Route::delete('/{slug}', [PipelineController::class, 'destroy'])->name('destroy');
    
    // Documents
    Route::get('/{slug}/documents', [PipelineController::class, 'documents'])->name('documents');
    Route::post('/{slug}/documents', [PipelineController::class, 'uploadDocument'])->name('documents.upload');
    Route::delete('/documents/{docId}', [PipelineController::class, 'deleteDocument'])->name('documents.delete');
    
    // Stakeholders
    Route::post('/{slug}/stakeholders', [PipelineController::class, 'addStakeholder'])->name('stakeholders.add');
    Route::delete('/stakeholders/{shId}', [PipelineController::class, 'removeStakeholder'])->name('stakeholders.remove');
    
    // Report
    Route::get('/{slug}/report', [PipelineController::class, 'report'])->name('report');

    // api produk
     Route::get('/api/products/search', [PipelineController::class, 'searchProducts'])->name('api.products.search');
    Route::get('/api/products/{productId}/accessories', [PipelineController::class, 'getProductAccessories'])->name('api.products.accessories');
    Route::get('/api/products/{productId}', [PipelineController::class, 'getProduct'])->name('api.products.detail');

    Route::put('/{slug}/update-code-activities', [PipelineController::class, 'updateCodeAndActivities'])
    ->name('update-code-activities');
});

Route::get('sales-orders/get-pipeline/{code}', [SalesOrderController::class, 'getPipelineByCode'])
    ->name('sales-orders.get-pipeline');

    // routes/web.php

Route::get('/get-bci-status/{bciStageId}', [ProjectRegisterController::class, 'getBciStatus'])->name('get.bci.status');

Route::get('/penawaran/{penawaran:slug}/generate-so', [PenawaranController::class, 'generateSO'])
    ->name('penawaran.generate-so');
Route::get('/penawaran/{penawaran:slug}/check-generate-so', [PenawaranController::class, 'checkCanGenerateSO'])
    ->name('penawaran.check-generate-so');
    Route::get('/ajax/partners/by-sbu/{sbuId}', [PartnerController::class, 'getPartnersBySbu']);
    Route::get('/ajax/provinsi/by-sbu/{sbuId}', [WilayahIndoController::class, 'getProvinsiBySbu']);
Route::get('/ajax/kabupaten/by-provinsi/{provinsiId}', [WilayahIndoController::class, 'getKabupatenByProvinsi']);
Route::get('/ajax/partners/by-sbu-and-kabupaten/{sbuId}/{kabupatenId}', [PartnerController::class, 'getPartnersBySbuAndKabupaten']);
// web.php
Route::get('/ajax/partners/all', [PartnerController::class, 'getAllPartners']);
Route::get('/get-stakeholders-by-user', [PipelineController::class, 'getStakeholdersByUser']);
Route::get('/admin/ajax/customers-by-pipeline/{slug}', [PipelineController::class, 'getCustomersByPipelinePartner'])
    ->middleware('auth');

// Untuk partner: customer milik partner
Route::get('/get-customers-by-user', [PipelineController::class, 'getCustomersByUser'])
    ->middleware('auth');

            Route::get('/wilayah/search', [WilayahIndoController::class, 'search'])->name('wilayah.search');
                Route::get('/wilayah', [WilayahIndoController::class, 'index'])->name('wilayah.index');
                
                // Penawaran per stakeholder
Route::prefix('pipeline/{pipeline_slug}/stakeholder/{stakeholder_id}/penawaran')->group(function () {
    Route::get('/create', [PenawaranController::class, 'create'])->name('pipeline.stakeholder.penawaran.create');
    Route::post('/', [PenawaranController::class, 'store'])->name('pipeline.stakeholder.penawaran.store');
    Route::get('/', [PenawaranController::class, 'index'])->name('pipeline.stakeholder.penawaran.index');
    Route::get('/{penawaran_id}', [PenawaranController::class, 'show'])->name('pipeline.stakeholder.penawaran.show');
    Route::get('/{penawaran_id}/edit', [PenawaranController::class, 'edit'])->name('pipeline.stakeholder.penawaran.edit');
    Route::put('/{penawaran_id}', [PenawaranController::class, 'update'])->name('pipeline.stakeholder.penawaran.update');
    Route::delete('/{penawaran_id}', [PenawaranController::class, 'destroy'])->name('pipeline.stakeholder.penawaran.destroy');
});

Route::get('/partner-kecamatan', [PartnerKecamatanController::class, 'index'])->name('partner-kecamatan.index');
        Route::resource('partner-kecamatan', PartnerKecamatanController::class);
            Route::get('ajax/wilayah/kecamatan/{kabupatenId}', [WilayahIndoController::class, 'getKecamatan']);
             Route::get('ajax/wilayah/kabupaten/{provinsiId}', [WilayahIndoController::class, 'getKabupaten']);
             Route::post('/partner-kecamatan', [PartnerKecamatanController::class, 'store'])->name('partner-kecamatan.store');
              Route::get('ajax/wilayah/kabupaten/{provinsiId}', [WilayahIndoController::class, 'getKabupaten']);
    Route::get('ajax/wilayah/kecamatan/{kabupatenId}', [WilayahIndoController::class, 'getKecamatan']);
        Route::resource('products', ProductController::class);
        Route::put('/partner-kecamatan/{partnerKecamatan}', [PartnerKecamatanController::class, 'update'])
    ->name('partner-kecamatan.update');
    Route::resource('customers', CustomerController::class);
    Route::delete('/products/delete-photo/{id}', [ProductController::class, 'deletePhoto'])
    ->name('products.delete-photo');
    Route::get('/penawaran/create-from-pipeline/{customer_id}/{pipeline_slug}', [PenawaranController::class, 'createFromPipeline'])
    ->name('penawaran.create-from-pipeline');
    Route::post('/penawaran/store-from-pipeline', [PenawaranController::class, 'storeFromPipeline'])
    ->name('penawaran.store-from-pipeline');
    Route::get('/get-aksesoris/{productId}', [PenawaranController::class, 'getAksesorisByProduct'])
    ->name('get.aksesoris');
    Route::post('/pipeline/upload-document', [PipelineController::class, 'uploadDocumentAjax'])->name('pipeline.upload-document');
// Route untuk delete dokumen pipeline
Route::post('/pipeline/delete-document', [PipelineController::class, 'deleteDocumentAjax'])->name('pipeline.delete-document');
Route::post('/pipeline/delete-document-safe', [PipelineController::class, 'deleteDocumentSafe'])->name('pipeline.delete-document-safe');
// Routes untuk Activity
Route::post('/pipeline/store-activity', [PipelineController::class, 'storeActivityAjax'])->name('pipeline.store-activity');
Route::delete('/pipeline/delete-activity/{id}', [PipelineController::class, 'deleteActivityAjax'])->name('pipeline.delete-activity');
// Route untuk update pipeline code (via AJAX)
Route::post('/pipeline/update-pipeline-code', [PipelineController::class, 'updatePipelineCode'])->name('pipeline.update-code');
// Route untuk cetak PDF laba/rugi
Route::get('penawaran/{penawaran:slug}/laba-rugi/cetak', [PenawaranController::class, 'cetakLabaRugi'])
    ->name('penawaran.laba-rugi.cetak');
    Route::get('/api/generate-kode-produk', function () {
    $kodeProduk = \App\Helpers\ProductsHelper::generateProductCode();
    return response()->json(['kode_produk' => $kodeProduk]);
})->name('api.generate.kode');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/pipeline/{id}/generate-code', [PipelineController::class, 'generateCode'])->name('pipeline.generate-code');

Route::get('/penawaran/{slug}/generate-new', [PenawaranController::class, 'generateNewForm'])
    ->name('penawaran.generate-new-form');
    
Route::post('/penawaran/{slug}/generate-new/store', [PenawaranController::class, 'generateNewStore'])
    ->name('penawaran.generate-new-store');
     Route::post('customers/ajax-store', [CustomerController::class, 'storeAjax'])->name('customers.ajax-store');

    Route::get('/api/wilayah/by-sbu/{sbuId}', function($sbuId) {
    try {
        // Cek apakah SBU ada
        $sbu = \App\Models\SbuKoordinator::where('id', $sbuId)->first();
        
        if (!$sbu) {
            return response()->json([
                'success' => false,
                'message' => 'SBU tidak ditemukan dengan ID: ' . $sbuId
            ], 404);
        }
        
        // Ambil provinsi_id dari sbu_koordinator_wilayah
        $wilayahIds = \App\Models\SbuKoordinatorWilayah::where('sbu_koordinator_id', $sbuId)
            ->pluck('provinsi_id')
            ->toArray();
        
        if (empty($wilayahIds)) {
            return response()->json([
                'success' => true,
                'data' => [],
                'message' => 'Belum ada wilayah yang terdaftar untuk SBU ini'
            ]);
        }
        
        // Ambil semua kabupaten/kota (tipe kabkota) yang parent_id nya ada di provinsi_ids tersebut
        $kabupatenList = \App\Models\WilayahIndo::where('tipe', 'kabkota')
            ->whereIn('parent_id', $wilayahIds)
            ->get();
        
        $wilayahList = [];
        foreach ($kabupatenList as $kabupaten) {
            $wilayahList[] = [
                'id' => $kabupaten->id,
                'kode' => $kabupaten->id,
                'nama' => $kabupaten->nama,
                'tipe' => $kabupaten->tipe,
                'provinsi_id' => $kabupaten->parent_id,
                 'provinsi_nama' => $kabupaten->parent ? $kabupaten->parent->nama : '', // ambil nama provinsi dari parent
            ];
        }
        
        // Urutkan berdasarkan nama
        usort($wilayahList, function($a, $b) {
            return strcmp($a['nama'], $b['nama']);
        });
        
        return response()->json([
            'success' => true,
            'data' => $wilayahList,
            'count' => count($wilayahList)
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error loading wilayah by SBU: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
})->name('api.wilayah.by-sbu');
Route::get('/api/check-partner-by-wilayah/{kabupatenId}', function($kabupatenId) {
    try {
        // Cari semua partner dengan kabupaten_id tersebut
        $partners = \App\Models\Partner::where('kabupaten_id', $kabupatenId)->get();
        
        if ($partners->count() > 0) {
            return response()->json([
                'exists' => true,
                'partners' => $partners->map(function($partner) {
                    return [
                        'id' => $partner->id,
                        'nama_perusahaan' => $partner->nama_perusahaan,
                        'kode_partner' => $partner->kode_partner,
                        'kabupaten_id' => $partner->kabupaten_id
                    ];
                })
            ]);
        }
        
        return response()->json([
            'exists' => false,
            'partners' => []
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'exists' => false,
            'partners' => [],
            'message' => $e->getMessage()
        ], 500);
    }
});

Route::post('/api/generate-temporary-partner', function(Request $request) {
    try {
        // Ambil data dari request (cara yang benar)
        $wilayahId = $request->input('wilayah_id');
        $wilayahName = $request->input('wilayah_name');
        $sbuId = $request->input('sbu_id');
        $sbuName = $request->input('sbu_name');
        
        // Debug (hapus setelah testing)
        \Log::info('Generate partner request:', [
            'wilayah_id' => $wilayahId,
            'wilayah_name' => $wilayahName,
            'sbu_id' => $sbuId,
            'sbu_name' => $sbuName
        ]);
        
        // Validasi
        if (!$wilayahId || !$wilayahName || !$sbuId || !$sbuName) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak lengkap'
            ], 400);
        }
        
        // Cek apakah sudah ada partner dengan kabupaten_id yang sama
        $existingPartner = Partner::where('kabupaten_id', $wilayahId)->first();
        if ($existingPartner) {
            return response()->json([
                'success' => true,
                'partner' => $existingPartner,
                'message' => 'Partner sudah ada'
            ]);
        }
        
        // Ambil data SBU (sbu_koordinator)
        $sbu = SbuKoordinator::find($sbuId);
        
        if (!$sbu) {
            return response()->json([
                'success' => false,
                'message' => 'SBU tidak ditemukan'
            ], 404);
        }
        
        // Ambil 2 digit pertama kode wilayah untuk provinsi_id
        $provinsiId = explode('.', $wilayahId)[0] ?? substr($wilayahId, 0, 2);
        
        // Generate kode partner: KODE_WILAYAH_ID - SBU_ID
        $kodePartner = $wilayahId . '-' . $sbuId;
        
        // Generate slug random 16 karakter
        $slug = Str::random(16);
        while (Partner::where('slug', $slug)->exists()) {
            $slug = Str::random(16);
        }
        
        // Nama perusahaan
        $namaPerusahaan = 'Partner Temp (' . $wilayahName . ') - ' . $sbu->nama_sbu;
        
        // Data dari SBU
        $picName = $sbu->penanggung_jawab ?? $sbu->nama_pic ?? $sbu->nama_sbu ?? '-';
        $email = $sbu->email ?? '-';
        $noHp = $sbu->telp ?? $sbu->no_hp ?? '-';
        $alamat = $sbu->alamat ?? '-';
        
        // Buat partner baru
        $partner = Partner::create([
            'kode_partner' => $kodePartner,
            'nama_perusahaan' => $namaPerusahaan,
            'nama_pic' => $picName,
            'email' => $email,
            'no_hp' => $noHp,
            'alamat' => $alamat,
            'provinsi_id' => $provinsiId,
            'kabupaten_id' => $wilayahId,
            'sbu_koordinator_id' => $sbuId,
            'syarat_pembayaran' => 'CBD',
            'is_active' => true,
            'status_partner' => 'aktif',
            'partner_temporary' => 'YES',
            'slug' => $slug
        ]);
        
        return response()->json([
            'success' => true,
            'partner' => $partner,
            'message' => 'Partner temporary berhasil dibuat'
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Generate partner error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
});
Route::get('/api/generate-pipeline-code/{wilayahId}', function($wilayahId) {
    try {
        // Ambil data wilayah (kabupaten/kota)
        $wilayah = \App\Models\WilayahIndo::where('id', $wilayahId)->first();
        
        if (!$wilayah) {
            return response()->json([
                'success' => false,
                'message' => 'Wilayah tidak ditemukan'
            ], 404);
        }
        
        $kodeWilayah = $wilayah->id; // Misal: 32.73
        
        // Cari pipeline terakhir untuk wilayah ini (tanpa partner)
        $lastPipeline = \App\Models\MstPipeline::where('kode_wilayah_id', $wilayahId)
            ->orderBy('pipeline_id', 'desc')
            ->first();
        
        // Generate nomor urut
        if ($lastPipeline && preg_match('/PL\.(\d+)\./', $lastPipeline->pipeline_code, $matches)) {
            $lastNumber = (int) $matches[1];
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        // Format nomor dengan 4 digit (0001, 0002, dst)
        $formattedNumber = str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        
        // Generate pipeline code: PL.0000.kode_wilayah
        $pipelineCode = 'PL.' . $formattedNumber . '.' . $kodeWilayah;
        
        return response()->json([
            'success' => true,
            'pipeline_code' => $pipelineCode,
            'sequence_number' => $formattedNumber,
            'wilayah_code' => $kodeWilayah
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
});
// routes/web.php
Route::get('/api/partners-by-wilayah/{kabupatenId}', function($kabupatenId) {
    try {
        $excludePartnerId = request()->get('exclude_partner');
        
        $partners = \App\Models\Partner::where('kabupaten_id', $kabupatenId)
            ->when($excludePartnerId, function($query, $excludePartnerId) {
                return $query->where('id', '!=', $excludePartnerId);
            })
            ->orderBy('nama_perusahaan', 'asc')
            ->get(['id', 'kode_partner', 'nama_perusahaan']);
        
        return response()->json([
            'success' => true,
            'data' => $partners
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
});

Route::get('/api/customer/{customerId}/has-active-so', function($customerId) {
    try {
        $customer = \App\Models\Customer::findOrFail($customerId);
        
        // Cari semua sales order dengan customer ini
        $activeSOs = \App\Models\SalesOrder::where('pemesan', $customerId)
            ->orWhere('customer_id', $customerId)
            ->whereNotIn('status', ['completed', 'canceled', 'cancelled'])
            ->get(['nomor_so', 'status']);
        
        $hasActiveSO = $activeSOs->count() > 0;
        
        return response()->json([
            'success' => true,
            'has_active_so' => $hasActiveSO,
            'so_numbers' => $activeSOs->pluck('nomor_so'),
            'so_count' => $activeSOs->count()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
});

Route::post('/customers/transfer', function(Request $request) {
    try {
        $customer = \App\Models\Customer::findOrFail($request->customer_id);
        $targetPartner = \App\Models\Partner::findOrFail($request->target_partner_id);
        
        // 🔥 VALIDASI: Cek apakah customer memiliki sales order aktif
        $activeSOs = \App\Models\SalesOrder::where('pemesan', $customer->id)
            ->whereNotIn('status', ['completed', 'canceled', 'cancelled'])
            ->exists();
        
        if ($activeSOs) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat transfer customer. Customer masih memiliki Sales Order yang belum selesai atau dibatalkan.'
            ], 422);
        }
        
        // Validasi wilayah sama
        $currentPartner = $customer->partner;
        if ($currentPartner->kabupaten_id != $targetPartner->kabupaten_id) {
            return response()->json([
                'success' => false,
                'message' => 'Partner tujuan harus berada di wilayah yang sama!'
            ], 422);
        }
        
        // Update partner customer
        $customer->update([
            'partner_id' => $targetPartner->id
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Customer berhasil ditransfer'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
});
     Route::get('ajax/stakeholders-by-partner/{partnerId}', [PipelineController::class, 'getStakeholdersByPartner']);
 Route::get('/order-sales-tracking', [OrderSalesTrackingController::class, 'index'])
        ->name('order-sales-tracking.index');
    
    // Data untuk AJAX (filter + pagination)
    Route::get('/order-sales-tracking/data', [OrderSalesTrackingController::class, 'getData'])
        ->name('order-sales-tracking.data');
    
    // Export ke Excel
    Route::get('/order-sales-tracking/export', [OrderSalesTrackingController::class, 'export'])
        ->name('order-sales-tracking.export');
Route::get('/pipeline/activity/{id}/edit', [PipelineController::class, 'editActivity'])->name('pipeline.activity.edit');
Route::put('/pipeline/activity/{id}', [PipelineController::class, 'updateActivity'])->name('pipeline.activity.update');

Route::get('/sbu/dashboard-data', [App\Http\Controllers\Sbu\DashboardController::class, 'getData'])->name('sbu.dashboard.data')->middleware('auth');
    Route::get('ajax/customers-by-partner/{partnerId}', [PipelineController::class, 'getCustomersByPartner']);
    Route::put('/sales-order/{salesOrder}/update-rencana-pengiriman', [SalesOrderController::class, 'updateRencanaPengiriman'])
    ->name('sales-order.update-rencana-pengiriman');
    Route::get('/order-sales-tracking/detail/{slug}', [OrderSalesTrackingController::class, 'getDetail'])
    ->name('order-sales-tracking.detail');
    Route::get('/partner/laba-rugi-data', [PartnerDashboardController::class, 'getLabaRugiData'])->name('partner.laba-rugi-data');
Route::get('/admin/dashboard-data', [App\Http\Controllers\Admin\DashboardController::class, 'getDashboardData'])->name('admin.dashboard.data');
Route::post('/projectreg/request', [ProjectRegisterController::class, 'storeRequest'])
    ->name('projectreg.request.store');
    Route::get('/admin-proyek/projects/create-from-request/{requestId}', [ProjectRegisterController::class, 'createFromRequest'])
    ->name('admin-proyek.projects.create-from-request');


 Route::get('/perhitungan-luas', [PerhitunganLuasController::class, 'index'])->name('perhitungan-luas.index');
Route::post('/perhitungan-luas/hitung', [PerhitunganLuasController::class, 'hitung'])->name('perhitungan-luas.hitung');
Route::get('/get-products-by-brand/{brand}', [PerhitunganLuasController::class, 'getProductsByBrand']);
Route::get('/get-accessories/{productId}', [PerhitunganLuasController::class, 'getAccessoriesByProduct']);
Route::get('/hitung-qty-iko/{productId}', [PerhitunganLuasController::class, 'hitungQtyIko']);

Route::get('/documentation', [DocumentationController::class, 'index'])->name('documentation.index');