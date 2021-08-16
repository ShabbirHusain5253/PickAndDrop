<?php

namespace App\Http\Livewire\Vendor\VendorCategory;

use App\Http\Controllers\Vendor\CategoryController;
use App\Models\VendorCategory;
use Livewire\Component;

class UpdateCategoryComponent extends Component
{
    protected $cat_id;

    public function mount($cat_id)
    {
        $this->cat_id = $cat_id;
    }




    public function render()
    {
        $editCategory = VendorCategory::where('id','=',$this->cat_id)->first();

        return view('livewire.vendor.vendor-category.update-category-component',['editCategory' => $editCategory])->layout('layouts.base');
    }
}
