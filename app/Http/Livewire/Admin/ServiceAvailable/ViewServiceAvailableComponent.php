<?php

namespace App\Http\Livewire\Admin\ServiceAvailable;

use App\Models\ServiceAvailable;
use Livewire\Component;

class ViewServiceAvailableComponent extends Component
{
    public function render()
    {
        $all_cities = ServiceAvailable::all();
        return view('livewire.admin.service-available.view-service-available-component',['all_cities' => $all_cities])->layout('layouts.base');
    }
}
