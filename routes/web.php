<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\TermsAndConditionsController;
use App\Http\Controllers\CKEditorController;
use App\Http\Controllers\Api\ApiController;

use App\Http\Controllers\ProductManagementController;

Route::middleware(['guest'])->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('loginstore', [AuthController::class, 'Loginstore'])->name('loginstore');
});

Route::middleware(['auth'])->group(function () {
    # Dashboard Route
    Route::get('/', [MasterController::class, 'index'])->name('dashboard');
    
    # Auth Controller
    Route::post('sessions-change', [AuthController::class, 'sessionsChange'])->name('sessions.change');

Route::get('products/delete/{id}', [ProductManagementController::class, 'deleteProducts'])->name('productas.delete');

    // API Routes for React Native
    Route::prefix('api')->group(function () {
        Route::get('/categories-with-icons', [ProductManagementController::class, 'getCategoriesWithIcons'])->name('api.categories.icons');
        // Alternative route in ApiController
        Route::get('/categories-icons', [\App\Http\Controllers\Api\ApiController::class, 'getCategoriesWithIcons'])->name('api.categories.icons.alt');
    });

    // Debug route to check mockup_id values
    Route::get('/check-mockup-data', function() {
        $items = \App\Models\OrderItem::with('order')
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get(['id', 'order_id', 'product_id', 'mockup_id', 'created_at']);

        return response()->json([
            'status' => true,
            'message' => 'Order items with mockup_id - last 20 records',
            'data' => $items,
        ]);
    });

    // Test endpoint to verify mockup_id receiving
    Route::post('/test-order-mockup', function(\Illuminate\Http\Request $request) {
        try {
            $orderData = $request->all();

            Log::info('[Test Order] Received data:', [
                'mockup_id' => $orderData['mockup_id'] ?? 'MISSING',
                'all_keys' => array_keys($orderData),
                'full_payload' => json_encode($orderData),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Test order received',
                'received_mockup_id' => $orderData['mockup_id'] ?? null,
                'debug' => [
                    'mockup_id_isset' => isset($orderData['mockup_id']),
                    'mockup_id_value' => $orderData['mockup_id'] ?? 'NOT PROVIDED',
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });
    Route::put('users/{id}', [MasterController::class, 'userupdate'])->name('users.update');
    Route::get('users/{id}', [MasterController::class, 'userdestroy'])->name('users.destroy');


Route::get('users/profile/{id}', [MasterController::class, 'viewProfile'])->name('users.profile');
// routes/web.php
Route::post('/delivery-addresses/{id}/toggle-status', [MasterController::class, 'toggleStatus'])
    ->name('delivery-addresses.toggle-status');



    // AJAX endpoints for country/state/city
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

    // Product Management Routes - Clean RESTful Structure
    Route::prefix('products')->group(function () {
        Route::get('/', [ProductManagementController::class, 'index'])->name('products.index');
        Route::get('/create', [ProductManagementController::class, 'create'])->name('products.create');
        Route::post('/', [ProductManagementController::class, 'store'])->name('products.store');
        Route::get('/{id}/edit', [ProductManagementController::class, 'edit'])->name('products.edit');
        Route::put('/{id}', [ProductManagementController::class, 'update'])->name('products.update');
        Route::delete('/{id}', [ProductManagementController::class, 'destroy'])->name('products.destroy');

        // Variation management
        Route::delete('/variations/{id}', [ProductManagementController::class, 'deleteVariation'])->name('products.variations.delete');
    });

    // Legacy routes for backward compatibility (will be removed later)
    Route::match(['get', 'post'], 'products', [ProductManagementController::class, 'products'])->name('products');
    Route::match(['get', 'post'], 'product-add/{id?}', [ProductManagementController::class, 'productadd'])->name('product.add');
    Route::match(['get', 'post'], 'product-edit/{id}', [ProductManagementController::class, 'productedit'])->name('product.edit');

    // AJAX endpoints
    Route::get('/get-subcategories/{category_id}', [ProductManagementController::class, 'getSubcategories'])->name('get-subcategories');
    Route::delete('/product-image/{imageId}', [ProductManagementController::class, 'deleteProductImage'])->name('product-image.delete');

    // Product Configuration Routes
    Route::get('/product-configuration/{productId}', [ProductManagementController::class, 'productConfiguration'])->name('product.configuration');
    Route::post('/product-configuration/{productId}', [ProductManagementController::class, 'saveProductConfiguration'])->name('product.configuration.save');

    // Mockup Generation Routes
    Route::get('/mockup-preview/{productId}/{imageId}', [ProductManagementController::class, 'mockupPreview'])->name('mockup.preview');
    Route::post('/generate-mockup', [ProductManagementController::class, 'generateMockup'])->name('generate.mockup');



Route::match(['get', 'post'], 'categories', [ProductManagementController::class, 'categories'])->name('categories');

Route::match(['get', 'post'], 'categories-add/{id?}', [ProductManagementController::class, 'categoriesadd'])->name('categories.add');
// Show only list
// Route::get('categories-add', [MasterController::class, 'categoriesadd'])->name('categories.add');

// Delete
Route::get('category/delete/{id}', [ProductManagementController::class, 'categoryDelete'])->name('category.delete');



    Route::match(['get', 'post'], 'order_list', [ProductManagementController::class, 'order_list'])->name('order_list');
Route::get('/order-items/{order_id}', [ProductManagementController::class, 'getOrderItems']);
Route::match(['get', 'post'], '/getOrderDetail/{orderId}', [ProductManagementController::class, 'getOrderDetail'])->name('order.detail');

    Route::post('orders/{id}/update-status', [ProductManagementController::class, 'updateOrderStatus'])->name('orders.update.status');

    Route::match(['get', 'post'], '/orders/update-status/{id}', [ProductManagementController::class, 'updateStatus'])->name('orders.updateStatus');


    Route::match(['get', 'post'], 'sub-categories', [ProductManagementController::class, 'subcategories'])->name('subcategories');

Route::match(['get', 'post'], 'subcategories-add/{id?}', [ProductManagementController::class, 'subcategoriesadd'])->name('subcategories.add');
Route::get('subcategories/delete/{id}', [ProductManagementController::class, 'subcategoriesDelete'])->name('sub.category.delete');

    Route::match(['get', 'post'], 'sub-sub-categories', [ProductManagementController::class, 'subSubcategories'])->name('subsubcategories');
    Route::match(['get', 'post'], 'subsubcategories-add/{id?}', [ProductManagementController::class, 'subSubcategoriesAdd'])->name('subsubcategories.add');
    Route::get('subsubcategories/delete/{id}', [ProductManagementController::class, 'subSubcategoriesDelete'])->name('subsubcategories.delete');
    Route::get('/get-sub-subcategories/{subcategory_id}', [ProductManagementController::class, 'getSubSubcategories'])->name('get-sub-subcategories');


   Route::match(['get', 'post'], 'size/{id?}', [ProductManagementController::class, 'size'])->name('size');
    Route::get('size/delete/{id}', [ProductManagementController::class, 'sizeDelete'])->name('size.delete');


      Route::match(['get', 'post'], 'color/{id?}', [ProductManagementController::class, 'color'])->name('color');
    Route::get('color/delete/{id}', [ProductManagementController::class, 'colorDelete'])->name('color.delete');


      Route::match(['get', 'post'], 'brand/{id?}', [ProductManagementController::class, 'brand'])->name('brand');
    Route::get('brand/delete/{id}', [ProductManagementController::class, 'brandDelete'])->name('brand.delete');

Route::match(['get', 'post'], 'terms_and_conditions', [TermsAndConditionsController::class, 'index'])->name('terms_and_conditions');
Route::post('ckeditor/upload', [CKEditorController::class, 'upload'])->name('ckeditor.upload');

// Debug endpoint - test mockup_id receiving
Route::post('/test-order-mockup', function(\Illuminate\Http\Request $request) {
    try {
        $orderData = $request->all();

        Log::info('[Test Order] Received data:', [
            'mockup_id' => $orderData['mockup_id'] ?? 'MISSING',
            'all_keys' => array_keys($orderData),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Test order received',
            'received_mockup_id' => $orderData['mockup_id'] ?? null,
            'mockup_id_isset' => isset($orderData['mockup_id']),
        ]);
    } catch (\Exception $e) {
        return response()->json(['status' => false, 'error' => $e->getMessage()], 500);
    }
});

    //     Route::match(['get', 'post'], 'sub-categories/{id?}', [MasterController::class, 'subcategories'])->name('subcategories');
    // Route::get('sub/category/delete/{id}', [MasterController::class, 'subcategoryDelete'])->name('sub.category.delete');

    Route::match(['get', 'post'], 'settings', [MasterController::class, 'settings'])->name('settings');



});
 // Mockup Editor Routes
    Route::get('/mockup-editor/{productId}', [ProductManagementController::class, 'mockupEditor'])->name('mockup.editor');
    Route::get('/mockup-editor/{productId}/{variationId}/{imageId}', [ProductManagementController::class, 'mockupEditor'])->name('mockup.editor.image');
    Route::match(['get', 'post'], '/save-mockup-design', [ProductManagementController::class, 'saveMockupImages'])->name('mockup.save');
    Route::get('/mockup-variants/{mockupId}', [ProductManagementController::class, 'getMockupVariants'])->name('mockup.variants');


