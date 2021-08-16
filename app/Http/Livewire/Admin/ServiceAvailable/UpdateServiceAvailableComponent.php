<?php

namespace App\Http\Livewire\Admin\ServiceAvailable;

use App\Models\ServiceAvailable;
use Livewire\Component;

class UpdateServiceAvailableComponent extends Component
{

    protected $city_id;

    public function mount($city_id)
    {
        $this->city_id = $city_id;
    }



    public function render()
    {
        $editCity = ServiceAvailable::where('id','=',$this->city_id)->first();
        return view('livewire.admin.service-available.update-service-available-component',['editCity' => $editCity])->layout('layouts.base');
    }
}
