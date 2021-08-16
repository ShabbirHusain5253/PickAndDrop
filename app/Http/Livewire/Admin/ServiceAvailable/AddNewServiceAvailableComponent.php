<?php

namespace App\Http\Livewire\Admin\ServiceAvailable;

use Livewire\Component;

class AddNewServiceAvailableComponent extends Component
{
    public function render()
    {
        return view('livewire.admin.service-available.add-new-service-available-component')->layout('layouts.base');
    }
}
