<?php

namespace App\Http\Livewire\Admin;

use App\Models\AdminCategory;
use Livewire\Component;

class AdminViewAllCategoryComponent extends Component
{

    public function render()
    {
        $allCategory = AdminCategory::all();


        return view('livewire.admin.admin-view-all-category-component',['allCategory' => $allCategory])->layout('layouts.base');
    }
}
