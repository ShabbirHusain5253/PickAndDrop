<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PilotsController;
use App\Http\Controllers\Admin\ServiceAvailableController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\GoogleMapPilotController;
use App\Http\Controllers\Vendor\CategoryController as VendorCategoryController;
use App\Http\Controllers\Vendor\PackagesController;
use App\Http\Controllers\Vendor\ProductController;
use App\Http\Livewire\Admin\AdminAddCategoryComponent;
use App\Http\Livewire\Admin\AdminAddVendorComponent;
use App\Http\Livewire\Admin\AdminDetailViewVendorComponent;
use App\Http\Livewire\Admin\AdminEditCategoryComponent;
use App\Http\Livewire\Admin\AdminEditVendorComponent;
use App\Http\Livewire\Admin\AdminViewAllCategoryComponent;
use App\Http\Livewire\Admin\AdminViewAllVendorsComponent;
use App\Http\Livewire\Admin\Pilot\AddNewPilotComponent;
use App\Http\Livewire\Admin\Pilot\EditPilotDetailComponent;
use App\Http\Livewire\Admin\Pilot\PilotDetailPageComponent;
use App\Http\Livewire\Admin\Pilot\PilotLiveLocationComponent;
use App\Http\Livewire\Admin\Pilot\ViewAllPilotsComponent;
use App\Http\Livewire\Admin\ServiceAvailable\AddNewServiceAvailableComponent;
use App\Http\Livewire\Admin\ServiceAvailable\UpdateServiceAvailableComponent;
use App\Http\Livewire\Admin\ServiceAvailable\ViewServiceAvailableComponent;
use App\Http\Livewire\HomeComponent;
use App\Http\Livewire\Vendor\Packages\AddNewPackagesComponent;
use App\Http\Livewire\Vendor\Packages\EditPackageDetailComponent;
use App\Http\Livewire\Vendor\Packages\ViewAllPackagesComponent;
use App\Http\Livewire\Vendor\Products\AddNewProductComponent;
use App\Http\Livewire\Vendor\Products\UpdateProductDetailsComponent;
use App\Http\Livewire\Vendor\Products\ViewAllProductComponent;
use App\Http\Livewire\Vendor\VendorCategory\AddNewCategoryComponent;
use App\Http\Livewire\Vendor\VendorCategory\UpdateCategoryComponent;
use App\Http\Livewire\Vendor\VendorCategory\ViewAllCategoryComponent;
use App\Http\Livewire\Vendor\VendorUpdateProfileComponent;
use App\Http\Livewire\Vendor\VendorViewProfileComponent;
use App\Models\AdminCategory;
use App\Models\VendorCategory;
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

        /**
         * Admin C.R.U.D For Pilots Section...
         */
        // Route For View All Pilots...
        Route::get('/view/allPilots',ViewAllPilotsComponent::class)->name('admin.viewPilots');
        // Route For Add New Pilot...
        Route::get('/add/newPilot',AddNewPilotComponent::class)->name('admin.addPilot');
        // Route For Storing Pilot Data From Form...
        Route::post('/store/newPilot',[PilotsController::class,'store'])->name('admin.storePilot');
        // Route For Editing Pilots Details...
        Route::get('/edit/pilotDetails/{pilot_id}',EditPilotDetailComponent::class)->name('admin.editPilot');
        // Route For Updating Pilot Data of Form...
        Route::post('/update/pilot/{id}',[PilotsController::class,'update'])->name('admin.updatePilot');
        // Route For Approving Pilots...
        Route::get('/approve/pilot/{id}',[PilotsController::class,'approve_pilot'])->name('admin.approvePilot');
        // Route For Unapproving Pilots...
        Route::get('/unapprove/pilot/{id}',[PilotsController::class,'unapprove_pilot'])->name('admin.unapprovePilot');
        // Route For Viewing Details Of Pilot...
        Route::get('/pilot/details/{pilot_id}',PilotDetailPageComponent::class)->name('admin.pilotDetails');
        // Route For Pilot Latitude and Longitude...
    Route::get('/pilot/liveTracking/{id}',[GoogleMapPilotController::class,'gmaps'])->name('admin.liveTracking');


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
        // Route For Updating Form Data Of Location In Vendor...
         Route::post('/location/update/{id}',[VendorController::class,'locationPicker'])->name('vendor.updateLocation');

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


        /**
         * Vendor Store Product Management...
         */

        //  Route for View All Products of vendor...
        Route::get('/view/vendorProduct/{vendor_id}',ViewAllProductComponent::class)->name('vendor.viewProducts');
        // Route for Adding New Product By Vendor...
        Route::get('/add/newProduct/{vendor_id}',AddNewProductComponent::class)->name('vendor.addProducts');
        // Route for adding product vai form...
        Route::post('/store/product/{vendor_id}',[ProductController::class,'store'])->name('vendor.storeProduct');
        // Route For Editing Product Details By Vendor...
        Route::get('/edit/productDetail/{vendor_id}/{p_id}',UpdateProductDetailsComponent::class)->name('vendor.editProduct');
        // Route For Updating Product Details By Vendor...
        Route::post('/update/productDetail/{id}',[ProductController::class,'update'])->name('vendor.updateProduct');
        // Route For Deleted Product Details By Vendor...
        Route::get('/delete/product/{id}',[ProductController::class,'destroy'])->name('vendor.deleteProducts');

        /**
         * Vendor Store Products Packages...
         */

        // Route For Viewing all Packages of Particular Product...
        Route::get('/view/allPackages/{p_id}',ViewAllPackagesComponent::class)->name('vendor.viewPackages');
        // Route For Adding New Packages Of Particular Product...
        Route::get('/add/newPackage/{p_id}',AddNewPackagesComponent::class)->name('vendor.addPackages');
        // Route For Storing Data Of Package Of Particular Product...
        Route::post('/store/package/{product_id}',[PackagesController::class,'store'])->name('vendor.storePackage');
        // Route For Edit Data Of Package Of Particular Product...
        Route::get('/edit/packageDetails/{package_id}',EditPackageDetailComponent::class)->name('vendor.editPackage');
        // Route For Updated Form Data Of Package...
        Route::post('/update/packageDetails/{id}',[PackagesController::class,'update'])->name('vendor.updatePackage');
        // Route For Deleted Data Of Package Of Particular Product...
        Route::get('/delete/package/{id}',[PackagesController::class,'delete'])->name('vendor.deletePackage');
        // Route For Out Of Stock Of Package Of Particular Product...
        Route::get('/outOfStock/package/{id}',[PackagesController::class,'outOfStock'])->name('vendor.outOfStock');
        // Route For In Stock Of Package Of Particular Product...
        Route::get('/inStock/package/{id}',[PackagesController::class,'inStock'])->name('vendor.inStock');



         });



    });





// Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
//     return view('dashboard');
// })->name('dashboard');
