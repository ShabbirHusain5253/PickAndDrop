<?php

namespace App\Http\Livewire\Admin;

use App\Models\User;
use Livewire\Component;

class AdminViewAllVendorsComponent extends Component
{
    public function render()
    {

        $allVendors = User::where('utype','=','VEN')->get();

        return view('livewire.admin.admin-view-all-vendors-component',['allVendors' => $allVendors])->layout('layouts.base');
    }
}
