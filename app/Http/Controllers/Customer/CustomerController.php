<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    //
    public function detail(){
        $customer = auth()->user();
        $response['result'] = true;
        $response['message'] = "Customer detail";
        $response['customer'] = $customer;
        return response()->json($response,200);
    }
    
    public function update(Request $req){
        $customer = auth()->user();
        if($req->image == null){
            //image column null so image not delete
        }else {
            //image column not null so old image deleted
            File::delete($customer->image);
        }

        if($req->hasfile('image')){
            $img = $req->file('image')->store('customer');
            $customer->image = "storage/" . $img;
        }
        if(!$req->name == null){
            $customer->name = $req->name;
        }
        // if(!$req->email == null){
        //     if($customer->email == $req->email){
        //     }else{
        //         $customer->email = $req->email;
        //     }
        // }
        $result = $customer->save();

        if($result){
            $response['result'] = true;
            $response['message'] = "customer profile Update succesfully";
            $response['customer'] = Customer::where('id',$customer->id)->first();
            return response()->json($response,200);
        } else {
            $response['result'] = false;
            $response['message'] = "operation failed";
            return response()->json($response,400);
        }
    }
}
