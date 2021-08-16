<?php

namespace App\Http\Livewire\Admin;

use App\Models\AdminCategory;
use App\Models\ServiceAvailable;
use App\Models\User;
use App\Models\VendorCategory;
use App\Models\VendorClosedDay;
use Livewire\Component;

class AdminDetailViewVendorComponent extends Component
{
    protected $vendor_id;
    protected $vendor_details;
    protected $adminCategory;

    public function mount($vendor_id)
    {
        $this->vendor_id = $vendor_id;

        $this->vendor_details = User::where('id','=',$vendor_id)->first();

    }

    public function getCategoryById()
    {
        $vendor = User::where('id','=', $this->vendor_id)->first();

        $products_arr = array();


        if($vendor)
        {

            $category_str = $vendor->categories;

            $category_array = explode(',',$category_str);

            $num = count($category_array);

            for ($i=0; $i < $num ; $i++) {

                $category_names = AdminCategory::where('id','=',$category_array[$i])->first();

                array_push($products_arr, $category_names->category_name);

            }

            return $products_arr;


        }else{

            return $product_arr = [];



        }

    }

    public function get_closed_at()
    {

        $vendor = User::where('id','=', $this->vendor_id)->first();

        $products_arr = array();


        if($vendor && $vendor->closed_at)
        {

            $closed_at_str = $vendor->closed_at;

            $closed_at_array = explode(',',$closed_at_str);

            $num = count($closed_at_array);

            for ($i=0; $i < $num ; $i++) {

                $closed_days = VendorClosedDay::where('id','=',$closed_at_array[$i])->first();

                array_push($products_arr, $closed_days->day);

            }

            return $products_arr;


        }else{

            return $product_arr = [];



        }

    }

    public function render()
    {
        $vendorCategory = VendorCategory::where('vendor_id','=',$this->vendor_id)->get();
        $vendorCity = ServiceAvailable::where('id','=',$this->vendor_details->city)->first();
        return view('livewire.admin.admin-detail-view-vendor-component',['vendor_details' => $this->vendor_details,'vendorCategory' => $vendorCategory,'vendorCity' => $vendorCity])->layout('layouts.base');
    }
}
