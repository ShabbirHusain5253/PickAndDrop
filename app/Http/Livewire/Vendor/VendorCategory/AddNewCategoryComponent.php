<?php

namespace App\Http\Livewire\Vendor\VendorCategory;

use Livewire\Component;

class AddNewCategoryComponent extends Component
{
    protected $vendor_id;

    public function mount($vendor_id)
    {
        $this->vendor_id = $vendor_id;
    }

    public function render()
    {
        return view('livewire.vendor.vendor-category.add-new-category-component',['vendor_id' => $this->vendor_id])->layout('layouts.base');
    }
}
