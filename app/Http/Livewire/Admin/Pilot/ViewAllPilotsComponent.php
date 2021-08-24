<?php

namespace App\Http\Livewire\Admin\Pilot;

use App\Models\Pilots;
use Livewire\Component;

class ViewAllPilotsComponent extends Component
{
    public function render()
    {
        $allPilots = Pilots::all();

        return view('livewire.admin.pilot.view-all-pilots-component',['allPilots' => $allPilots])->layout('layouts.base');
    }
}
