<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Dashboard\AccountingReportController;
use App\Http\Controllers\Dashboard\AppointmentController;
use App\Http\Controllers\Dashboard\ClaimController;
use App\Http\Controllers\Dashboard\CollectionController;
use App\Http\Controllers\Dashboard\CouponController;
use App\Http\Controllers\Dashboard\ManagementReportController;
use App\Http\Controllers\Dashboard\OrderController;
use App\Http\Controllers\Dashboard\ProductCategoryController;
use App\Http\Controllers\Dashboard\ProductCountryController;
use App\Http\Controllers\Dashboard\ProductMasterController;
use App\Http\Controllers\Dashboard\ProductPerformanceReportController;
use App\Http\Controllers\Dashboard\PromotionController;
use App\Http\Controllers\Dashboard\PushNotificationController;
use App\Http\Controllers\Dashboard\SalesController;
use App\Http\Controllers\Dashboard\StandaloneAssetController;
use App\Http\Controllers\Dashboard\StoreReportController;
use App\Http\Controllers\Dashboard\SubscriberController;
use App\Http\Controllers\Dashboard\UserCountryAccessController;
use App\Http\Middleware\EnsureCasAuthenticated;
use App\Support\DashboardAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::get('/Login', [LoginController::class, 'callback'])->name('login.callback');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::middleware(EnsureCasAuthenticated::class)->group(function () {
    Route::get('/', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::get('/dashboard-api/collections', [CollectionController::class, 'index'])
        ->name('dashboard-api.collections.index');
    Route::post('/dashboard-api/collections', [CollectionController::class, 'store'])
        ->name('dashboard-api.collections.store');
    Route::post('/dashboard-api/collections/{collection}', [CollectionController::class, 'update'])
        ->name('dashboard-api.collections.update');
    Route::get('/dashboard-api/collections/{collection}/assets', [CollectionController::class, 'assets'])
        ->name('dashboard-api.collections.assets.index');
    Route::post('/dashboard-api/collections/{collection}/assets', [CollectionController::class, 'storeAsset'])
        ->name('dashboard-api.collections.assets.store');
    Route::get('/dashboard-api/promotions', [PromotionController::class, 'index'])
        ->name('dashboard-api.promotions.index');
    Route::get('/dashboard-api/promotions/stores', [PromotionController::class, 'stores'])
        ->name('dashboard-api.promotions.stores');
    Route::post('/dashboard-api/promotions', [PromotionController::class, 'store'])
        ->name('dashboard-api.promotions.store');
    Route::post('/dashboard-api/promotions/{promotion}/schedule', [PromotionController::class, 'updateSchedule'])
        ->name('dashboard-api.promotions.schedule.update');
    Route::post('/dashboard-api/promotions/{promotion}/reactivate', [PromotionController::class, 'reactivate'])
        ->name('dashboard-api.promotions.reactivate');
    Route::post('/dashboard-api/promotions/{promotion}/cancel', [PromotionController::class, 'cancel'])
        ->name('dashboard-api.promotions.cancel');
    Route::post('/dashboard-api/promotions/{promotion}/activate', [PromotionController::class, 'activate'])
        ->name('dashboard-api.promotions.activate');
    Route::post('/dashboard-api/promotions/{promotion}/stores', [PromotionController::class, 'updateStores'])
        ->name('dashboard-api.promotions.stores.update');
    Route::post('/dashboard-api/promotions/{promotion}/products', [PromotionController::class, 'replaceProducts'])
        ->name('dashboard-api.promotions.products.replace');
    Route::get('/dashboard-api/promotions/{promotion}/assets', [PromotionController::class, 'assets'])
        ->name('dashboard-api.promotions.assets.index');
    Route::post('/dashboard-api/promotions/{promotion}/assets', [PromotionController::class, 'storeAsset'])
        ->name('dashboard-api.promotions.assets.store');
    Route::post('/dashboard-api/promotions/assets/{asset}', [PromotionController::class, 'updateAsset'])
        ->name('dashboard-api.promotions.assets.update');
    Route::delete('/dashboard-api/promotions/assets/{asset}', [PromotionController::class, 'destroyAsset'])
        ->name('dashboard-api.promotions.assets.destroy');
    Route::post('/dashboard-api/promotions/{promotion}/header', [PromotionController::class, 'updateHeader'])
        ->name('dashboard-api.promotions.header.update');
    Route::get('/dashboard-api/assets', [StandaloneAssetController::class, 'index'])->name('dashboard-api.assets.index');
    Route::post('/dashboard-api/assets', [StandaloneAssetController::class, 'store'])->name('dashboard-api.assets.store');
    Route::post('/dashboard-api/assets/{asset}', [StandaloneAssetController::class, 'update'])->name('dashboard-api.assets.update');
    Route::get('/dashboard-api/product-categories', [ProductCategoryController::class, 'index'])
        ->name('dashboard-api.product-categories.index');
    Route::post('/dashboard-api/product-categories', [ProductCategoryController::class, 'store'])
        ->name('dashboard-api.product-categories.store');
    Route::post('/dashboard-api/product-categories/{category}', [ProductCategoryController::class, 'update'])
        ->name('dashboard-api.product-categories.update');
    Route::delete('/dashboard-api/product-categories/{category}', [ProductCategoryController::class, 'destroy'])
        ->name('dashboard-api.product-categories.destroy');
    Route::get('/dashboard-api/products/master', [ProductMasterController::class, 'index'])
        ->name('dashboard-api.products.master.index');
    Route::post('/dashboard-api/products/master/import', [ProductMasterController::class, 'import'])
        ->name('dashboard-api.products.master.import');
    Route::post('/dashboard-api/products/master/photos/import', [ProductMasterController::class, 'importPhotos'])
        ->name('dashboard-api.products.master.photos.import');
    Route::get('/dashboard-api/products/master/{product}', [ProductMasterController::class, 'show'])
        ->name('dashboard-api.products.master.show');
    Route::get('/dashboard-api/products/master/{product}/photos', [ProductMasterController::class, 'photos'])
        ->name('dashboard-api.products.master.photos');
    Route::get('/dashboard-api/products/master/{product}/countries', [ProductMasterController::class, 'countries'])
        ->name('dashboard-api.products.master.countries');
    Route::get('/dashboard-api/products/country/countries', [ProductCountryController::class, 'countries'])
        ->name('dashboard-api.products.country.countries');
    Route::post('/dashboard-api/products/country/import', [ProductCountryController::class, 'import'])
        ->name('dashboard-api.products.country.import');
    Route::post('/dashboard-api/products/country/deactivate', [ProductCountryController::class, 'deactivate'])
        ->name('dashboard-api.products.country.deactivate');
    Route::get('/dashboard-api/sales/kpi', [SalesController::class, 'kpi'])
        ->name('dashboard-api.sales.kpi');
    Route::get('/dashboard-api/sales/catalog', [SalesController::class, 'catalog'])
        ->name('dashboard-api.sales.catalog');
    Route::get('/dashboard-api/sales/regional-chart', [SalesController::class, 'regionalChart'])
        ->name('dashboard-api.sales.regional-chart');
    Route::get('/dashboard-api/sales/conversion', [SalesController::class, 'conversion'])
        ->name('dashboard-api.sales.conversion');
    Route::get('/dashboard-api/sales/visits', [SalesController::class, 'visits'])
        ->name('dashboard-api.sales.visits');
    Route::get('/dashboard-api/sales/satisfaction', [SalesController::class, 'satisfaction'])
        ->name('dashboard-api.sales.satisfaction');
    Route::get('/dashboard-api/sales/categories', [SalesController::class, 'categories'])
        ->name('dashboard-api.sales.categories');
    Route::get('/dashboard-api/sales/segments', [SalesController::class, 'segments'])
        ->name('dashboard-api.sales.segments');
    Route::get('/dashboard-api/sales/payment-forms', [SalesController::class, 'paymentForms'])
        ->name('dashboard-api.sales.payment-forms');
    Route::get('/dashboard-api/sales/geographic', [SalesController::class, 'geographic'])
        ->name('dashboard-api.sales.geographic');
    Route::get('/dashboard-api/sales/app', [SalesController::class, 'app'])
        ->name('dashboard-api.sales.app');
    Route::get('/dashboard-api/sales/app/export', [SalesController::class, 'appExport'])
        ->name('dashboard-api.sales.app.export');
    Route::get('/dashboard-api/sales/orders', [SalesController::class, 'orders'])
        ->name('dashboard-api.sales.orders');
    Route::get('/dashboard-api/appointments/catalog', [AppointmentController::class, 'catalog'])
        ->name('dashboard-api.appointments.catalog');
    Route::get('/dashboard-api/appointments', [AppointmentController::class, 'index'])
        ->name('dashboard-api.appointments.index');
    Route::get('/dashboard-api/appointments/export', [AppointmentController::class, 'export'])
        ->name('dashboard-api.appointments.export');
    Route::get('/dashboard-api/claims', [ClaimController::class, 'index'])
        ->name('dashboard-api.claims.index');
    Route::get('/dashboard-api/claims/export', [ClaimController::class, 'export'])
        ->name('dashboard-api.claims.export');
    Route::post('/dashboard-api/claims', [ClaimController::class, 'store'])
        ->name('dashboard-api.claims.store');
    Route::post('/dashboard-api/claims/{claim}', [ClaimController::class, 'update'])
        ->name('dashboard-api.claims.update');
    Route::delete('/dashboard-api/claims/{claim}', [ClaimController::class, 'destroy'])
        ->name('dashboard-api.claims.destroy');
    Route::get('/dashboard-api/subscribers', [SubscriberController::class, 'index'])
        ->name('dashboard-api.subscribers.index');
    Route::post('/dashboard-api/subscribers', [SubscriberController::class, 'store'])
        ->name('dashboard-api.subscribers.store');
    Route::post('/dashboard-api/subscribers/{subscriber}', [SubscriberController::class, 'update'])
        ->name('dashboard-api.subscribers.update');
    Route::delete('/dashboard-api/subscribers/{subscriber}', [SubscriberController::class, 'destroy'])
        ->name('dashboard-api.subscribers.destroy');
    Route::get('/dashboard-api/push-notifications', [PushNotificationController::class, 'index'])
        ->name('dashboard-api.push-notifications.index');
    Route::post('/dashboard-api/push-notifications', [PushNotificationController::class, 'store'])
        ->name('dashboard-api.push-notifications.store');
    Route::delete('/dashboard-api/push-notifications/{notification}', [PushNotificationController::class, 'destroy'])
        ->name('dashboard-api.push-notifications.destroy');
    Route::get('/dashboard-api/user-country-access', [UserCountryAccessController::class, 'index'])
        ->name('dashboard-api.user-country-access.index');
    Route::get('/dashboard-api/user-country-access/users', [UserCountryAccessController::class, 'users'])
        ->name('dashboard-api.user-country-access.users');
    Route::post('/dashboard-api/user-country-access', [UserCountryAccessController::class, 'store'])
        ->name('dashboard-api.user-country-access.store');
    Route::delete('/dashboard-api/user-country-access/{assignment}', [UserCountryAccessController::class, 'destroy'])
        ->name('dashboard-api.user-country-access.destroy');
    Route::get('/dashboard-api/orders/reference', [OrderController::class, 'showByReference'])
        ->name('dashboard-api.orders.reference');
    Route::get('/dashboard-api/orders/search', [OrderController::class, 'search'])
        ->name('dashboard-api.orders.search');
    Route::get('/dashboard-api/orders/payment-attempts', [OrderController::class, 'paymentAttempts'])
        ->name('dashboard-api.orders.payment-attempts');
    Route::get('/dashboard-api/orders/abandoned', [OrderController::class, 'abandoned'])
        ->name('dashboard-api.orders.abandoned');
    Route::get('/dashboard-api/orders/refunds', [OrderController::class, 'refunds'])
        ->name('dashboard-api.orders.refunds');
    Route::get('/dashboard-api/orders/refunds/{order}/pdf', [OrderController::class, 'refundPdf'])
        ->name('dashboard-api.orders.refunds.pdf');
    Route::get('/dashboard-api/orders/processed-pdf', [OrderController::class, 'processedPdf'])
        ->name('dashboard-api.orders.processed-pdf');
    Route::get('/dashboard-api/reports/store/catalog', [StoreReportController::class, 'catalog'])
        ->name('dashboard-api.reports.store.catalog');
    Route::get('/dashboard-api/reports/product-performance', ProductPerformanceReportController::class)
        ->name('dashboard-api.reports.product-performance');
    Route::get('/dashboard-api/reports/product-performance/export', [ProductPerformanceReportController::class, 'export'])
        ->name('dashboard-api.reports.product-performance.export');
    Route::get('/dashboard-api/reports/store/virtual-cut', [StoreReportController::class, 'virtualCut'])
        ->name('dashboard-api.reports.store.virtual-cut');
    Route::get('/dashboard-api/reports/store/virtual-cut/pdf', [StoreReportController::class, 'virtualCutPdf'])
        ->name('dashboard-api.reports.store.virtual-cut.pdf');
    Route::get('/dashboard-api/reports/store/pending-items', [StoreReportController::class, 'pendingItems'])
        ->name('dashboard-api.reports.store.pending-items');
    Route::get('/dashboard-api/reports/store/pending-items-by-order', [StoreReportController::class, 'pendingItemsByOrder'])
        ->name('dashboard-api.reports.store.pending-items-by-order');
    Route::get('/dashboard-api/reports/store/home-delivery', [StoreReportController::class, 'homeDelivery'])
        ->name('dashboard-api.reports.store.home-delivery');
    Route::get('/dashboard-api/reports/store/home-delivery/export', [StoreReportController::class, 'homeDeliveryExport'])
        ->name('dashboard-api.reports.store.home-delivery.export');
    Route::get('/dashboard-api/reports/accounting/3/count', [AccountingReportController::class, 'count3'])
        ->name('dashboard-api.reports.accounting.3.count');
    Route::get('/dashboard-api/reports/accounting/3/export', [AccountingReportController::class, 'export3'])
        ->name('dashboard-api.reports.accounting.3.export');
    Route::get('/dashboard-api/reports/management/daily-sales', [ManagementReportController::class, 'dailySales'])
        ->name('dashboard-api.reports.management.daily-sales');
    Route::get('/dashboard-api/reports/management/daily-sales/export', [ManagementReportController::class, 'dailySalesExport'])
        ->name('dashboard-api.reports.management.daily-sales.export');
    Route::get('/dashboard-api/reports/management/monthly-sales', [ManagementReportController::class, 'monthlySales'])
        ->name('dashboard-api.reports.management.monthly-sales');
    Route::get('/dashboard-api/reports/management/monthly-sales/export', [ManagementReportController::class, 'monthlySalesExport'])
        ->name('dashboard-api.reports.management.monthly-sales.export');
    Route::get('/dashboard-api/reports/management/cyber-monday', [ManagementReportController::class, 'cyberMonday'])
        ->name('dashboard-api.reports.management.cyber-monday');
    Route::get('/dashboard-api/reports/management/cyber-monday/export', [ManagementReportController::class, 'cyberMondayExport'])
        ->name('dashboard-api.reports.management.cyber-monday.export');
    Route::get('/dashboard-api/reports/management/platform-sales', [ManagementReportController::class, 'platformSales']);
    Route::get('/dashboard-api/reports/management/platform-sales/orders', [ManagementReportController::class, 'platformSalesOrders']);
    Route::get('/dashboard-api/reports/management/visit-details', [ManagementReportController::class, 'visitDetails']);
    Route::get('/dashboard-api/reports/management/visit-details/export', [ManagementReportController::class, 'visitDetailsExport']);
    Route::get('/dashboard-api/reports/accounting/sales-by-store/pdf', [AccountingReportController::class, 'salesByStorePdf'])
        ->name('dashboard-api.reports.accounting.sales-by-store.pdf');
    Route::get('/dashboard-api/orders/product', [OrderController::class, 'product'])
        ->name('dashboard-api.orders.product');
    Route::post('/dashboard-api/orders/data', [OrderController::class, 'updateData'])
        ->name('dashboard-api.orders.data.update');
    Route::post('/dashboard-api/orders/shipping-management/lookup', [OrderController::class, 'shippingManagement'])
        ->name('dashboard-api.orders.shipping-management.lookup');
    Route::post('/dashboard-api/orders/shipping-management', [OrderController::class, 'updateShippingManagement'])
        ->name('dashboard-api.orders.shipping-management.update');
    Route::post('/dashboard-api/orders/status-management/lookup', [OrderController::class, 'statusManagement']);
    Route::post('/dashboard-api/orders/status-management', [OrderController::class, 'updateStatusManagement']);
    Route::post('/dashboard-api/orders/product-management', [OrderController::class, 'addProductManagement']);
    Route::post('/dashboard-api/orders/lines/{line}', [OrderController::class, 'updateLine'])
        ->name('dashboard-api.orders.lines.update');
    Route::post('/dashboard-api/orders/process', [OrderController::class, 'process'])
        ->name('dashboard-api.orders.process');
    Route::post('/dashboard-api/orders/packed-pickup', [OrderController::class, 'markPackedForPickup'])
        ->name('dashboard-api.orders.packed-pickup');
    Route::post('/dashboard-api/orders/route', [OrderController::class, 'markInRoute'])
        ->name('dashboard-api.orders.route');
    Route::post('/dashboard-api/orders/deliver', [OrderController::class, 'deliver'])
        ->name('dashboard-api.orders.deliver');

    Route::get('/colecciones', fn () => Inertia::render('Collections/Index'))
        ->name('collections.index');
    Route::get('/promociones', fn () => Inertia::render('Promotions/Index'))
        ->name('promotions.index');
    Route::get('/assets', function (Request $request) {
        abort_unless(in_array('ROOT', DashboardAccess::permissions($request->session()->get('stj.user')), true), 403, 'Solo un usuario ROOT puede acceder a esta gestion.');

        return Inertia::render('Assets/Index');
    })->name('assets.index');
    Route::get('/cupones/mantenimiento', fn () => Inertia::render('Coupons/Index'))->name('coupons.index');
    Route::get('/cupones/reportes', fn () => Inertia::render('Coupons/Reports'))->name('coupons.reports');
    Route::get('/dashboard-api/coupons', [CouponController::class, 'index'])->name('dashboard-api.coupons.index');
    Route::get('/dashboard-api/coupons/catalogs', [CouponController::class, 'catalogs'])->name('dashboard-api.coupons.catalogs');
    Route::post('/dashboard-api/coupons', [CouponController::class, 'store'])->name('dashboard-api.coupons.store');
    Route::put('/dashboard-api/coupons/{coupon}', [CouponController::class, 'update'])->name('dashboard-api.coupons.update');
    Route::patch('/dashboard-api/coupons/{coupon}/status', [CouponController::class, 'status'])->name('dashboard-api.coupons.status');
    Route::get('/dashboard-api/coupons/usage-report', [CouponController::class, 'usageReport'])->name('dashboard-api.coupons.usage-report');
    Route::get('/productos/categorias', fn () => Inertia::render('Products/Categories'))
        ->name('products.categories');
    Route::get('/productos/catalogo', fn () => Inertia::render('Products/Master'))
        ->name('products.master');
    Route::get('/productos/pais', fn () => Inertia::render('Products/Country'))
        ->name('products.country');
    Route::get('/venta', fn () => Inertia::render('Sales/Index'))
        ->name('sales.index');
    Route::get('/citas', fn () => Inertia::render('Appointments/Index'))
        ->name('appointments.index');
    Route::get('/pedidos/pendientes', fn () => Inertia::render('Orders/Pending'))
        ->name('orders.pending');
    Route::get('/pedidos/procesados', fn () => Inertia::render('Orders/Processed'))
        ->name('orders.processed');
    Route::get('/pedidos/abandonados', function (Request $request) {
        abort_unless(DashboardAccess::can($request->session()->get('stj.user'), 'PEDIDOS_ABANDONADOS'), 403);

        return Inertia::render('Orders/Abandoned');
    })->name('orders.abandoned');
    Route::get('/pedidos/devoluciones', fn () => Inertia::render('Orders/Refunds'))
        ->name('orders.refunds');
    Route::get('/pedidos/reclamos', fn () => Inertia::render('Orders/Claims'))
        ->name('orders.claims');
    Route::get('/pedidos/busqueda', fn () => Inertia::render('Orders/Search'))
        ->name('orders.search');
    Route::get('/pedidos/consulta', fn (Request $request) => Inertia::render('Orders/Reference', [
        'initialCountry' => $request->string('country')->toString(),
        'initialReference' => $request->string('id')->toString(),
    ]))->name('orders.reference');
    Route::get('/pedidos/gestiones', function (Request $request) {
        abort_unless(
            in_array('ROOT', DashboardAccess::permissions($request->session()->get('stj.user')), true),
            403,
            'Solo un usuario ROOT puede acceder a esta gestion.'
        );

        return Inertia::render('Orders/Management');
    })->name('orders.management');
    Route::get('/reportes/corte-virtual', fn () => Inertia::render('Reports/StoreVirtualCut'))
        ->name('reports.store.virtual-cut');
    Route::get('/reportes/catalogo', fn () => Inertia::render('Reports/Catalog'))
        ->name('reports.catalog');
    Route::get('/reportes/rendimiento-productos', fn () => Inertia::render('Reports/ProductPerformance'))
        ->name('reports.product-performance');
    Route::get('/reportes/articulos-pendientes', fn () => Inertia::render('Reports/PendingItems'))
        ->name('reports.pending-items');
    Route::get('/reportes/articulos-pendientes-pedido', fn () => Inertia::render('Reports/PendingItemsByOrder'))
        ->name('reports.pending-items-by-order');
    Route::get('/reportes/domicilio', fn () => Inertia::render('Reports/HomeDelivery'))
        ->name('reports.home-delivery');
    Route::get('/reportes/contabilidad/venta-general-3', fn () => Inertia::render('Reports/Accounting3'))
        ->name('reports.accounting.3');
    Route::get('/reportes/contabilidad/venta-general', fn () => Inertia::render('Reports/AccountingSalesByStore'))
        ->name('reports.accounting.sales-by-store');
    Route::get('/reportes/suscriptores', fn () => Inertia::render('Reports/Subscribers'))
        ->name('reports.subscribers');
    Route::get('/reportes/gerencias/venta-dia', function (Request $request) {
        abort_unless(DashboardAccess::can($request->session()->get('stj.user'), 'MENU_REPO_VENTA_GERE'), 403);

        return Inertia::render('Reports/ManagementDailySales');
    })->name('reports.management.daily-sales');
    Route::get('/reportes/gerencias/venta-mes', function (Request $request) {
        abort_unless(DashboardAccess::can($request->session()->get('stj.user'), 'MENU_REPO_VENTA_GERE'), 403);

        return Inertia::render('Reports/ManagementMonthlySales');
    });
    Route::get('/reportes/gerencias/cyber-monday', function (Request $request) {
        abort_unless(DashboardAccess::can($request->session()->get('stj.user'), 'MENU_REPO_VENTA_GERE'), 403);

        return Inertia::render('Reports/ManagementCyberMonday');
    });
    Route::get('/reportes/gerencias/venta-plataforma', function (Request $request) {
        abort_unless(DashboardAccess::can($request->session()->get('stj.user'), 'MENU_REPO_VENTA_GERE'), 403);

        return Inertia::render('Reports/ManagementPlatformSales');
    });
    Route::get('/reportes/gerencias/visitas-detalles', function (Request $request) {
        abort_unless(DashboardAccess::can($request->session()->get('stj.user'), 'MENU_REPO_VENTA_GERE'), 403);

        return Inertia::render('Reports/ManagementVisitDetails');
    });
    Route::get('/configuracion/usuarios-paises', fn () => Inertia::render('Settings/UserCountryAccess'))
        ->name('settings.user-country-access');
    Route::get('/configuracion/push', fn () => Inertia::render('Settings/PushNotifications'))
        ->name('settings.push-notifications');

    foreach ([
        '/reportes/im/venta' => 'Reportes / IM Venta',
        '/reportes/contabilidad/venta-general-2' => 'Reportes / Contabilidad 2',
        '/configuracion/log' => 'Configuracion / LOG',
        '/configuracion/slides' => 'Configuracion / Slides',
        '/configuracion/imagenes' => 'Configuracion / Imagenes',
    ] as $uri => $title) {
        Route::get($uri, fn () => Inertia::render('Modules/Placeholder', [
            'title' => $title,
        ]));
    }
});
