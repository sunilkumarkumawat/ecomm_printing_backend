<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TestApiController;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\ApiController;

Route::get('/test', [TestApiController::class, 'index']);

Route::post('register', [AuthController::class, 'register']);
Route::post('/send-otp', [AuthController::class, 'sendOtp']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/getCategory', [ApiController::class, 'getCategory']);
Route::post('/getProduct', [ApiController::class, 'getProduct']);
Route::post('/getProductDetail', [ApiController::class, 'getProductDetail']);
Route::post('/editProfile', [ApiController::class, 'editProfile']);
Route::post('/addCart', [ApiController::class, 'addCart']);
Route::post('/addToCart', [ApiController::class, 'addToCart']);
Route::post('/getQrImage', [ApiController::class, 'getQrImage']);
Route::post('/review', [ApiController::class, 'prooductReview']);
Route::post('/cartRemove', [ApiController::class, 'cartRemove']);
Route::post('/placeOrder', [ApiController::class, 'placeQrOrder']);
Route::post('/showCart/{id}', [ApiController::class, 'showCart']);
Route::get('/subcategories/{id}', [ApiController::class, 'getSubcategories']);
Route::get('/sub-subcategories/{id}', [ApiController::class, 'getSubSubcategories']);
Route::post('/orders/{user_id}', [ApiController::class, 'getUserOrders']);
Route::post('/add-address', [ApiController::class, 'addAddress']);
Route::get('/get-addresses/{user_id}', [ApiController::class, 'getUserAddresses']);
Route::post('/getOrderDetail/{orderId}', [ApiController::class, 'getOrderDetail']);
Route::get('/getTermCondition', [ApiController::class, 'getTermCondition']);
Route::get('/product/{id}/reviews', [ApiController::class, 'productReviews']);
Route::get('/categoryProduct/{id}', [ApiController::class, 'getProductsByCategory']);
Route::post('/getMockupDetails', [ApiController::class, 'getMockupDetails']);

// Mockup Editor API
Route::get('/mockup-editor/{productId}', [\App\Http\Controllers\ProductManagementController::class, 'getMockupEditorData']);

// Route::middleware('auth:sanctum')->group(function () {
//  Route::post('/getProductDetail', [ApiController::class, 'getProductDetail']);
// });
