<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Customer\{
    RegisterController,
    LoginController,
    CustomerController,
    AddressController
};

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post("register",[RegisterController::class,'register'])->name('customer.register');
Route::post("login",[LoginController::class,'login'])->name('customer.login');
Route::post("login/otp",[LoginController::class,'login_otp'])->name('customer.login.otp');
Route::post("login/otp/verify",[LoginController::class,'login_otp_verify'])->name('customer.login.otp.verify');

Route::group(['middleware' => 'auth:sanctum'], function(){
    
    Route::post("logout",[LoginController::class,'logout'])->name('customer.logout');

    Route::group(['prefix' => 'customer'], function () {
        Route::get('/',[CustomerController::class,'detail'])->name('customer.detial');
        Route::post('detail/update',[CustomerController::class,'update'])->name('customer.detial.update');
    });

    Route::group(['prefix' => 'address'], function () {
        Route::get('list',[AddressController::class,'list'])->name('customer.address.list');
        Route::post('add',[AddressController::class,'add'])->name('customer.address.add');
        Route::post('edit',[AddressController::class,'edit'])->name('customer.address.edit');
        Route::post('delete',[AddressController::class,'delete'])->name('customer.address.delete');
    });
});

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
