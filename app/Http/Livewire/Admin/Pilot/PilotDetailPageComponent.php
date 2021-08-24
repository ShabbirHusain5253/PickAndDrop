<?php

namespace App\Http\Livewire\Admin\Pilot;

use App\Models\Pilots;
use App\Models\PilotVehicles;
use Livewire\Component;

class PilotDetailPageComponent extends Component
{

    protected $pilot_id;

    public function mount($pilot_id)
    {
        $this->pilot_id = $pilot_id;
    }


    public function render()
    {

        $pilotDetials = Pilots::where('id','=',$this->pilot_id)->first();

        $pilotVehicle = PilotVehicles::where('pilot_id','=',$pilotDetials->id)->first();


        return view('livewire.admin.pilot.pilot-detail-page-component',['pilotDetials' => $pilotDetials,'pilotVehicle' => $pilotVehicle,'pilot_id' => $this->pilot_id])->layout('layouts.base');
    }
}
