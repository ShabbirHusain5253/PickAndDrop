<?php

namespace App\Http\Livewire\Vendor\Products;

use App\Models\AdminCategory;
use App\Models\Product;
use App\Models\VendorCategory;
use Livewire\Component;

class ViewAllProductComponent extends Component
{

    protected $vendor_id;

    public function mount($vendor_id)
    {
        $this->vendor_id = $vendor_id;
    }

    public function get_category_name($cat_id)
    {
        $categoryName = AdminCategory::where('id','=',$cat_id)->first();

        return $categoryName->category_name;
    }

    public function get_sub_category_name($s_cat_id)
    {
         $subCategoryName = VendorCategory::where('vendor_id','=',$this->vendor_id)->where('id','=',$s_cat_id)->first();

         return $subCategoryName->category_name;
    }


    public function render()
    {
        $allProducts = Product::where('vendor_id','=',$this->vendor_id)->get();
        return view('livewire.vendor.products.view-all-product-component',['allProducts' => $allProducts,'vendor_id' => $this->vendor_id])->layout('layouts.base');
    }
}
