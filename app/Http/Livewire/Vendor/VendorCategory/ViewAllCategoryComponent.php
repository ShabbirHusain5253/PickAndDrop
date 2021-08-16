<?php

namespace App\Http\Livewire\Vendor\VendorCategory;

use App\Models\VendorCategory;
use Livewire\Component;

class ViewAllCategoryComponent extends Component
{

    protected $vendor_id;

    public function mount($vendor_id)
    {
        $this->vendor_id = $vendor_id;
    }




    public function render()
    {
        $vendorCategory =  VendorCategory::where('vendor_id','=',$this->vendor_id)->get();
        return view('livewire.vendor.vendor-category.view-all-category-component',['vendorCategory' => $vendorCategory,'vendor_id' => $this->vendor_id])->layout('layouts.base');
    }
}
