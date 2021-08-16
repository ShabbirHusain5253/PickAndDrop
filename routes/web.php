<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ServiceAvailableController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Vendor\CategoryController as VendorCategoryController;
use App\Http\Livewire\Admin\AdminAddCategoryComponent;
use App\Http\Livewire\Admin\AdminAddVendorComponent;
use App\Http\Livewire\Admin\AdminDetailViewVendorComponent;
use App\Http\Livewire\Admin\AdminEditCategoryComponent;
use App\Http\Livewire\Admin\AdminEditVendorComponent;
use App\Http\Livewire\Admin\AdminViewAllCategoryComponent;
use App\Http\Livewire\Admin\AdminViewAllVendorsComponent;
use App\Http\Livewire\Admin\ServiceAvailable\AddNewServiceAvailableComponent;
use App\Http\Livewire\Admin\ServiceAvailable\UpdateServiceAvailableComponent;
use App\Http\Livewire\Admin\ServiceAvailable\ViewServiceAvailableComponent;
use App\Http\Livewire\HomeComponent;
use App\Http\Livewire\Vendor\VendorCategory\AddNewCategoryComponent;
use App\Http\Livewire\Vendor\VendorCategory\UpdateCategoryComponent;
use App\Http\Livewire\Vendor\VendorCategory\ViewAllCategoryComponent;
use App\Http\Livewire\Vendor\VendorUpdateProfileComponent;
use App\Http\Livewire\Vendor\VendorViewProfileComponent;
use App\Models\AdminCategory;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard',HomeComponent::class);



 Route::middleware(['authadmin'])->group(function(){


    Route::prefix('admin')->group(function () {

        /**
        * Route For Admin Category Management ...
        */

        // Route For View All Categories...
        Route::get('/viewCategory',AdminViewAllCategoryComponent::class)->name('admin.category');
        // Route For Adding Category...
        Route::get('/addCategory',AdminAddCategoryComponent::class)->name('admin.addCategory');
        Route::post('/category/store',[CategoryController::class,'store'])->name('admin.storeCategory');
        // Route For Edit Category...
        Route::get('/category/edit/{cat_id}',AdminEditCategoryComponent::class)->name('admin.editCategory');
        // Route For Update Category Data...
        Route::post('/category/update/{id}',[CategoryController::class,'update'])->name('admin.updateCategory');
        // Route For Deleting Category...
        // Route::get('/category/destroy/{id}',[CategoryController::class,'destroy'])->name('admin.deleteCategory');

        /**
         * Admin Service Available...
         */
        // Route For View All Service Available...
        Route::get('/serviceAvailable',ViewServiceAvailableComponent::class)->name('admin.serviceAvialable');
        // Route For Adding New Service/City ...
        Route::get('/add/newCity',AddNewServiceAvailableComponent::class)->name('admin.addService');
        // Route For Storing Service/City...
        Route::post('/store/city',[ServiceAvailableController::class,'store'])->name('admin.storeService');
        // Route Fro Editing Details For Service/City...
        Route::get('/edit/city/{city_id}',UpdateServiceAvailableComponent::class)->name('admin.editService');
        // Route For Updating Service/City Details...
        Route::post('/update/city/{id}',[ServiceAvailableController::class,'update'])->name('admin.updateService');
        /**
        * Routes For Admin Vendor Management ...
        */

        // Route For View All Vendors...
        Route::get('/viewVendor',AdminViewAllVendorsComponent::class)->name('admin.viewVendors');
        // Route For Add New Vendor...
        Route::get('/add/Vendor',AdminAddVendorComponent::class)->name('admin.addVendor');
        // Route For Storing New Vendor...
        Route::post('/store/Vendor',[VendorController::class,'store'])->name('admin.storeVendor');
        // Route For Detail View Vendor...
        Route::get('/detailViewVendor/{vendor_id}',AdminDetailViewVendorComponent::class)->name('admin.detailVendor');
        // Route For Block Vendor...
        Route::get('/block/Vendor/{id}',[VendorController::class,'block'])->name('admin.blockVendor');
        // Route For Unblock Vendor...
        Route::get('/unblock/Vendor/{id}',[VendorController::class,'unblock'])->name('admin.unblockVendor');
        // Route For Edit Vendor Data From Admin...
        Route::get('/edit/VendorData/{vendor_id}',AdminEditVendorComponent::class)->name('admin.editVendor');
        // Route For Update Form Data Of Vendor...
        Route::post('/update/VendorData/{id}',[VendorController::class,'edit'])->name('admin.updateVendor');
        // Route For Deleting Vendor By Admin...
         Route::get('/delete/Vendor/{id}',[VendorController::class,'destroy'])->name('admin.deleteVendor');
    });


    Route::prefix('vendor')->group(function(){

        /**
         * Vendor Profile Route...
         */

        // Route For Vendor View Profile...
         Route::get('/view/MyProfile/{vendor_id}',VendorViewProfileComponent::class)->name('vendor.MyProfile');
        // Route For Update Vendor Profile...
         Route::get('/update/MyProfile/{vendor_id}',VendorUpdateProfileComponent::class)->name('vendor.updateProfile');
        //  Route For Updating From Data Of Vendor Profile...
         Route::post('/edit/MyProfile/{id}',[VendorController::class,'update'])->name('vendor.editProfile');

         /**
          * Vendor Store Category Management...
          */
        // Route For View All Store Category...
         Route::get('/view/vendorCategory/{vendor_id}',ViewAllCategoryComponent::class)->name('vendor.viewCategory');
        // Route For Add New Vendor Category...
         Route::get('/add/vendorCategory/{vendor_id}',AddNewCategoryComponent::class)->name('vendor.addCategory');
        // Route For Store Vendor Category Data...
         Route::post('/store/category/{vendor_id}',[VendorCategoryController::class,'store'])->name('vendor.storeCategory');
        //  Route For Edit Vendor Category...
         Route::get('/edit/VendorCategory/{cat_id}',UpdateCategoryComponent::class)->name('vendor.editCategory');
        // Route For Update Vendor Category...
         Route::post('/update/category/{id}',[VendorCategoryController::class,'update'])->name('vendor.updateCategory');
         });



    });





// Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
//     return view('dashboard');
// })->name('dashboard');
