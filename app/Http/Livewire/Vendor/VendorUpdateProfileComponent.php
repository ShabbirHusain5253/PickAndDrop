<?php

namespace App\Http\Livewire\Vendor;

use App\Models\AdminCategory;
use App\Models\User;
use App\Models\VendorClosedDay;
use Livewire\Component;

class VendorUpdateProfileComponent extends Component
{

    protected $vendor_detail;
    protected $vendor_id;
    protected $admin_category;
    protected $closed_days;

    public $categories = [];
    public $closed_at = [];

    public function mount($vendor_id)
    {

        $this->vendor_id = $vendor_id;

        // $this->vendor_detail = User::where('id','=',$vendor_id)->first();

        $this->admin_category = AdminCategory::all();

        $this->closed_days = VendorClosedDay::all();

    }



    public function render()
    {
        $vendor_detail = User::where('id','=',$this->vendor_id)->first();
        return view('livewire.vendor.vendor-update-profile-component',['vendor_detail' => $vendor_detail,'admin_category' => $this->admin_category,'closed_days' => $this->closed_days,'vendor_id' => $this->vendor_id])->layout('layouts.base');
    }
}
