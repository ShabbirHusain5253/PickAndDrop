<?php

namespace App\Http\Livewire\Admin;

use App\Models\AdminCategory;
use Livewire\Component;

class AdminEditCategoryComponent extends Component
{

    protected $cat_id;

    public function mount($cat_id)
    {
        $this->cat_id = $cat_id;
    }


    public function render()
    {
        $editCategory = AdminCategory::where('id','=',$this->cat_id)->first();
        return view('livewire.admin.admin-edit-category-component',['editCategory' => $editCategory])->layout('layouts.base');
    }
}
