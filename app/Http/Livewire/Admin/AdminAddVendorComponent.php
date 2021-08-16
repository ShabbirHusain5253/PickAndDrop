<?php

namespace App\Http\Livewire\Admin;

use App\Models\AdminCategory;
use App\Models\ServiceAvailable;
use Livewire\Component;

class AdminAddVendorComponent extends Component
{

    public $categories = [];

    public function render()
    {

        $allCategory = AdminCategory::all();
        $allCity     = ServiceAvailable::all();


        return view('livewire.admin.admin-add-vendor-component',['allCategory' => $allCategory,'allCity' => $allCity])->layout('layouts.base');
    }
}
