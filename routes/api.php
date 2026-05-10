<?php

use App\Http\Controllers\Admin\AdminAccount\AccountsCtrl;
use App\Http\Controllers\Admin\AdminAccount\PermissionsCtrl;
use App\Http\Controllers\Admin\AiDrinks\AiDrinksCtrl;
use App\Http\Controllers\Admin\Invoice\InvoiceCtrl;
use App\Http\Controllers\Admin\Materials\MaterialsCtrl;
use App\Http\Controllers\Admin\Materials\MeasurementUnitCtrl;
use App\Http\Controllers\Admin\Menue\Category\CategoryCtrl;
use App\Http\Controllers\Admin\Menue\Products\ProductsCtrl;
use App\Http\Controllers\Admin\Order\OrderCtrl;
use App\Http\Controllers\Admin\OrderProcessingScreens\KitchenScreenCtrl;
use App\Http\Controllers\Admin\OrderProcessingScreens\PublicOrderScreenCtrl;
use App\Http\Controllers\Admin\Reportes\ReportesCtrl;
use App\Http\Controllers\Admin\Requests\DrinkNamedRequstesCtrl as RequestsDrinkNamedRequstesCtrl;
use App\Http\Controllers\Admin\SalesScreen\MenueCtrl;
use App\Http\Controllers\Admin\SalesScreen\OrderNeedCtrl;
use App\Http\Controllers\Admin\SalesScreen\OrdersCtrl;
use App\Http\Controllers\Admin\SalesScreen\TablesCtrl as SalesScreenTablesCtrl;
use App\Http\Controllers\Admin\Statistics\StatisticsCtrl;
use App\Http\Controllers\Admin\Tables\TablesCtrl;
use App\Http\Controllers\AiAgent\AgentCtrl;
use App\Http\Controllers\Auth\AdminCtrl;
use App\Http\Controllers\Auth\AuthCtrl;
use App\Http\Controllers\Auth\UserCtrl;
use App\Http\Controllers\User\Menu\MenuCtrl;
use App\Http\Controllers\User\Orders\MyOrdersCtrl;
use App\Http\Controllers\User\RateingDrinks\RateingCtrl;
use App\Http\Controllers\User\Requests\DrinkNamedRequstesCtrl;
use App\Http\Controllers\User\SharDrink\ShareDrinkCtrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['api','api_password','auth:api'], 'namespace' => 'Api'], function() {
    Route::get('/logout', [AuthCtrl::class, 'logout']);
    Route::get('/my/order',[MyOrdersCtrl::class,'myOrder']);
    Route::get('/my/drinks',[MenuCtrl::class,'myDrinks']);
    Route::post('/request/name/my/drink',[DrinkNamedRequstesCtrl::class,'requestNameMyDrink']);
    Route::get('/my/requests',[DrinkNamedRequstesCtrl::class,'getMyRequests']);
    Route::post('/rate/drink',[RateingCtrl::class,'rateDrink']);
                Route::post('/genrate-drink',[AgentCtrl::class,'chat']);



});
Route::group(['prefix' => 'admin','middleware' => ['api','api_password'], 'namespace' => 'Api'], function() {
        Route::post('/dashboard/login', [AdminCtrl::class, 'login']);


});
Route::group(['prefix' => 'user','middleware' => ['api','api_password'], 'namespace' => 'Api'], function() {
    Route::post('/login', [UserCtrl::class, 'login']);
    Route::get('/client/menus', [MenuCtrl::class, 'getProductsList']);
    Route::get('/shared/drink/{code}', [ShareDrinkCtrl::class, 'sharDrink']);
    Route::post('/create-order', [OrderCtrl::class, 'createOrder']);
    Route::get('/get-tables-list', [TablesCtrl::class, 'getTablesList']);



});
Route::group(['prefix' => 'user','middleware' => ['api'], 'namespace' => 'Api'], function() {
  
    Route::get('/shared/drink/{code}', [ShareDrinkCtrl::class, 'sharDrink']);




});
Route::group(['prefix' => 'agent','middleware' => ['api','api_password'], 'namespace' => 'Api'], function() {
    //===================================================Ai Agent===============================================================================
        //Route::post('/make-drink/{type}',[AgentCtrl::class,'makeDrink']);
                Route::post('/make-drink',[AgentCtrl::class,'chat']);

        Route::post('/approve-drink/{drinkId}',[AgentCtrl::class,'approveDrink']);
        Route::get('/make/drink/is/public/{drinkId}',[MenuCtrl::class,'makeDrinkPublic']);
    //==================================================End Ai Agent======================================================================
});

//admin routes
Route::group(['prefix' => 'admin','middleware' => ['api','api_password','admin','auth:api'], 'namespace' => 'Api'], function() {
    //==================================================Admin Accounts====================================================
        Route::post('/create-admin-account', [AccountsCtrl::class, 'addAdminAccount']);
        Route::post('/update-admin-account/{id}', [AccountsCtrl::class, 'updateAdminAccount']);
        Route::get('/change-admin-account-status/{id}', [AccountsCtrl::class, 'changeAdminAccountStatus']);
        Route::get('/get-admin-accounts-list', [AccountsCtrl::class, 'getAdminAccountsList']);
        Route::get('/get-admin-account-details/{id}', [AccountsCtrl::class, 'getAdminAccountDetails']);
        Route::post('/manage-admin-account-permissions/{userId}', [PermissionsCtrl::class, 'addOrUpdatePermissions']);
    //==================================================End Admin Accounts====================================================
    //================================================== Users Accounts====================================================
        Route::get('/get-users-accounts-list', [AccountsCtrl::class, 'getUsersAccountDetails']);
        Route::get('/active-users-account-status/{id}', [AccountsCtrl::class, 'activeUsersAccountStatus']);
    //==================================================End Users Accounts====================================================

    //================================================== Categoreis====================================================
        Route::post('/add-category', [CategoryCtrl::class, 'createCategory']);
        Route::post('/update-category/{id}', [CategoryCtrl::class, 'updateCategory']);
        Route::get('/get-categories-list', [CategoryCtrl::class, 'getCategoriesList']);
        Route::get('/get-category-details/{id}', [CategoryCtrl::class, 'getCategoryDetails']);
    //==================================================End Categoreis============================================================================
    //==================================================Products======================================================================================
        Route::post('/add-product', [ProductsCtrl::class, 'addProducts']);
        Route::post('/update-product/{id}', [ProductsCtrl::class, 'updateProduct']);
        Route::get('/get-products-list', [ProductsCtrl::class, 'getProductsList']);
        Route::get('/get-product-details/{id}', [ProductsCtrl::class, 'getProductDetails']);    
    //==================================================End Products======================================================================
    //====================================================Measurement Units=========================================================================
        Route::post('/add-measurement-unit', [MeasurementUnitCtrl::class, 'createMeasurementUnit']);
        Route::post('/update-measurement-unit/{id}', [MeasurementUnitCtrl::class, 'updateMeasurementUnit']);
        Route::get('/get-measurement-units-list', [MeasurementUnitCtrl::class, 'getMeasurementUnitsList']);    
    //==================================================End Measurement Units=================================================================
    //==================================================Materials=============================================================================
        Route::post('/add-material', [MaterialsCtrl::class, 'createMaterials']);
        Route::post('/update-material/{id}', [MaterialsCtrl::class, 'updateMaterial']);
        Route::get('/get-materials-list', [MaterialsCtrl::class, 'getMaterialsList']);    
    //==================================================End Materials===========================================================================
    //==================================================Tables======================================================================================
        Route::post('/create-tables', [TablesCtrl::class, 'createTables']);
        Route::post('/hide-tables', [TablesCtrl::class, 'hideLastTables']);
        Route::post('/change-tables-qr-code', [TablesCtrl::class, 'changeTablesQrCode']);
        Route::post('/show-hiden-tables', [TablesCtrl::class, 'showHideTable']);
    //==================================================End Tables======================================================================

    //==================================================Order======================================================================
        Route::post('/update-order/{id}', [OrderCtrl::class, 'updateOrder']);
        Route::post('/update-order-customer/{customerId}', [OrderCtrl::class, 'updateOrderCustomer']);
        Route::get('/delete-order/{id}', [OrderCtrl::class, 'deleteOrder']);
        Route::post('/add-order-items', [OrderCtrl::class, 'addNewItem']);
        Route::post('/update-order-item', [OrderCtrl::class, 'updateOrderItem']);
        Route::get('/delete-order-item/{itemId}', [OrderCtrl::class, 'deleteOrderItem']);
        Route::get('/close-order-item-time/{itemId}', [OrderCtrl::class, 'updateItemCloseTime']);
        Route::get('/get-active-orders', [OrderCtrl::class, 'getorders']);
        Route::get('/get-order-details/{id}', [OrderCtrl::class, 'getOrderDetails']);
        Route::get('/get-closed-orders', [OrderCtrl::class, 'getClosedOrders']);
    //==================================================End Order======================================================================

    //==================================================Sales Screen======================================================================
        Route::get('/get-menu', [MenueCtrl::class, 'menu']);
        Route::get('/get-tables-with-orders', [SalesScreenTablesCtrl::class, 'tablesWithOrders']);
        Route::get('/get-delivery-orders', [OrdersCtrl::class, 'deliveryOrder']);
        Route::get('/get-takeaway-orders', [OrdersCtrl::class, 'takeawayOrders']);

        Route::get('/get-captain-order-users', [OrderNeedCtrl::class, 'getCaptains']);
        Route::get('/get-delivery-users', [OrderNeedCtrl::class, 'getDeliveryUsers']);
    //==================================================End Sales Screen======================================================================
    //===================================================Invoice=======================================================================================
        Route::post('/create/invoice',[InvoiceCtrl::class,'createInvoice']);
        Route::post('/update/invoice/{id}',[InvoiceCtrl::class,'updateInvoice']);
        Route::get('/delete/invoice/{id}',[InvoiceCtrl::class,'deleteInvoice']);
        Route::get('/get/invoices',[InvoiceCtrl::class,'getInvocies']);
        Route::get('/get/invoice/{id}',[InvoiceCtrl::class,'getInvocieInfo']);
    //===================================================End Invoice=======================================================================================
    //==================================================get Ai Drinks=================================================================================================
        Route::get('/get/ai/drinks',[AiDrinksCtrl::class,'getAiDrinks']);
        Route::post('/update/ai/drink/{id}',[AiDrinksCtrl::class,'updateAiDrink']);

    //==================================================End get Ai Drinks=================================================================================================
    //==================================================Drink Name Requests=======================================================================================
        Route::post('/update/drink/request/status/{id}',[RequestsDrinkNamedRequstesCtrl::class,'updateRequestStatus']);
        Route::post('/delete/drink/requests',[RequestsDrinkNamedRequstesCtrl::class,'deleteRequest']);
        Route::get('/get/drink/request/details/{id}',[RequestsDrinkNamedRequstesCtrl::class,'getRequestDetails']);
        Route::get('/get/drink/requests',[RequestsDrinkNamedRequstesCtrl::class,'getAllRequests']);
        Route::get('/get/pending/drink/requests',[RequestsDrinkNamedRequstesCtrl::class,'getPendingRequests']);
    //==================================================End Drink Name Requests=======================================================================================
    //==================================================Statistics=======================================================================================
        Route::get('/statistics/drinks/conversation',[StatisticsCtrl::class,'drinksWithConversation']);
        Route::post('/statistics/material/usage',[StatisticsCtrl::class,'materialUsage']);
    //==================================================End Statistics=======================================================================================
    //==================================================Reports=======================================================================================
        Route::get('/reports/kitchen/logs',[ReportesCtrl::class,'getKitchenReports']);
        Route::get('/reports/logs',[ReportesCtrl::class,'getReports']);
    //==================================================End Reports=======================================================================================


});
//kitchen routes
Route::group(['prefix' => 'kitchen','middleware' => ['api','api_password','KitchenScreen','auth:api'], 'namespace' => 'Api'], function() {
        Route::get('/items/screen',[KitchenScreenCtrl::class,'orderItems']);
        Route::post('/change/items/status',[KitchenScreenCtrl::class,'changeStatus']);

});
//Public Order Screen routes
Route::group(['prefix' => 'public','middleware' => ['api','api_password'], 'namespace' => 'Api'], function() {
        Route::get('/orders/in/kitchen',[PublicOrderScreenCtrl::class,'orders']);

});


