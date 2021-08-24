<?php

namespace App\Http\Livewire\Admin\Pilot;

use App\Models\Pilots;
use Livewire\Component;

class EditPilotDetailComponent extends Component
{

    protected $pilot_id;

    public function mount($pilot_id)
    {

        $this->pilot_id = $pilot_id;

    }



    public function render()
    {

        $pilotDetail = Pilots::where('id','=',$this->pilot_id)->first();

        return view('livewire.admin.pilot.edit-pilot-detail-component',['pilotDetail' => $pilotDetail,'pilot_id' => $this->pilot_id])->layout('layouts.base');
    }
}
