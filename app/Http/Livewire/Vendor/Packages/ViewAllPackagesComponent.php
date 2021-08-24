<?php

namespace App\Http\Livewire\Vendor\Packages;

use App\Models\AdminCategory;
use App\Models\Package;
use App\Models\Product;
use App\Models\VendorCategory;
use Livewire\Component;

class ViewAllPackagesComponent extends Component
{
    protected $product_id;

    public function mount($p_id)
    {
        $this->product_id = $p_id;
    }

    public function render()
    {
        $productDetails = Product::where('id','=',$this->product_id)->first();
        $category       = AdminCategory::where('id','=',$productDetails->category_id)->first();
        $subCategory    = VendorCategory::where('id','=',$productDetails->sub_category_id)->first();
        $allPackages    = Package::where('product_id','=',$this->product_id)->get();
        return view('livewire.vendor.packages.view-all-packages-component',['productDetails' => $productDetails,'allPackages' => $allPackages,'product_id' => $this->product_id,'category' => $category,'subCategory' => $subCategory])->layout('layouts.base');
    }
}
