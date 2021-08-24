<?php

namespace App\Http\Livewire\Vendor\Products;

use App\Models\AdminCategory;
use App\Models\VendorCategory;
use Livewire\Component;

class AddNewProductComponent extends Component
{

    protected $vendor_id;

    public function mount($vendor_id)
    {
        $this->vendor_id = $vendor_id;
    }



    public function render()
    {
        $adminCategory = AdminCategory::all();
        $vendorCategory = VendorCategory::where('vendor_id','=',$this->vendor_id)->get();
        return view('livewire.vendor.products.add-new-product-component',['adminCategory' => $adminCategory,'vendorCategory' => $vendorCategory,'vendor_id' => $this->vendor_id])->layout('layouts.base');
    }
}
