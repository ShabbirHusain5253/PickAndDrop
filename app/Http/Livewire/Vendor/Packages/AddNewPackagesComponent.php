<?php

namespace App\Http\Livewire\Vendor\Packages;

use Livewire\Component;

class AddNewPackagesComponent extends Component
{

    protected $product_id;

    public function mount($p_id)
    {
        $this->product_id = $p_id;
    }

    public function render()
    {
        return view('livewire.vendor.packages.add-new-packages-component',['product_id' => $this->product_id])->layout('layouts.base');
    }
}
