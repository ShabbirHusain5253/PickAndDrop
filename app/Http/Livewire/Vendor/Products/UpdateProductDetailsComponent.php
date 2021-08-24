<?php

namespace App\Http\Livewire\Vendor\Products;

use App\Models\AdminCategory;
use App\Models\Product;
use App\Models\VendorCategory;
use Livewire\Component;

class UpdateProductDetailsComponent extends Component
{

    protected $product_id;
    protected $vendor_id;

    public  function mount($p_id,$vendor_id)
    {
        $this->product_id = $p_id;
        $this->vendor_id  = $vendor_id;
    }



    public function render()
    {

        $adminCategory = AdminCategory::all();
        $vendorCategory = VendorCategory::where('vendor_id','=',$this->vendor_id)->get();
        $productDetail = Product::where('id','=',$this->product_id)->first();
        return view('livewire.vendor.products.update-product-details-component',['productDetail' => $productDetail,'p_id' => $this->product_id,'adminCategory' => $adminCategory,'vendorCategory' => $vendorCategory,'p_id' => $this->product_id])->layout('layouts.base');
    }
}
