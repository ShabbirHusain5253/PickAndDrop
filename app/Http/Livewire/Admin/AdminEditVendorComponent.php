<?php

namespace App\Http\Livewire\Admin;

use App\Models\AdminCategory;
use App\Models\ServiceAvailable;
use App\Models\User;
use Livewire\Component;

class AdminEditVendorComponent extends Component
{

    protected $vendor_id;

    public function mount($vendor_id)
    {
        $this->vendor_id = $vendor_id;
    }



    public function render()
    {
        $allCategory = AdminCategory::all();
        $allCity     = ServiceAvailable::all();
        $editVendor = User::where('id','=',$this->vendor_id)->first();
        return view('livewire.admin.admin-edit-vendor-component',['editVendor' => $editVendor,'allCategory' => $allCategory,'allCity' => $allCity])->layout('layouts.base');
    }
}
