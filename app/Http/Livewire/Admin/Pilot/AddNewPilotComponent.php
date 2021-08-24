<?php

namespace App\Http\Livewire\Admin\Pilot;

use Livewire\Component;

class AddNewPilotComponent extends Component
{
    public function render()
    {
        return view('livewire.admin.pilot.add-new-pilot-component')->layout('layouts.base');
    }
}
