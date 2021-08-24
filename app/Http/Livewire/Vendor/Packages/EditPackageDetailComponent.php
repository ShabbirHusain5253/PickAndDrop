<?php

namespace App\Http\Livewire\Vendor\Packages;

use App\Models\Package;
use Livewire\Component;

class EditPackageDetailComponent extends Component
{

    protected $package_id;

    public function mount($package_id)
    {
        $this->package_id = $package_id;
    }

    public function render()
    {
        $packageDetails = Package::where('id','=',$this->package_id)->first();

        return view('livewire.vendor.packages.edit-package-detail-component',['packageDetails' => $packageDetails,'package_id' => $this->package_id])->layout('layouts.base');
    }
}
