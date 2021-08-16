<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Address;

class AddressController extends Controller
{
    //
    function add(Request $req){
        // return $req;
        $rules = [
            'title' => 'required',
            'city' => 'required',
            'area' => 'required',
            'address' => 'required',
            'lat' => 'required',
            'long' => 'required',
        ];
        $validator = \Validator::make($req->all(),$rules);
        $customer = auth()->user();
        $address = new Address;
        $address->customer_id = $customer->id;
        $address->title = $req->title;
        $address->city = $req->city;
        $address->area = $req->area;
        $address->address = $req->address;
        $address->lat = $req->lat;
        $address->long = $req->long;
        if(!$req->pincode == null){
            $address->pincode = $req->pincode;
        }
        $result = $address->save();
        if($result){
            $response['result'] = true;
            $response['message'] = "address add successfully";
            return response()->json($response,200);
        }else{
            $response['result'] = false;
            $response['message'] = "address add fail";
            return response()->json($response,200);
        }
    }

    function edit(Request $req){
        // return $req;
        $customer = auth()->user();
        $address = Address::find($req->address_id);
        if($address == null){
            $response['result'] = false;
            $response['message'] = "address not available";
            return response()->json($response,200);   
        }
        if(!$address->customer_id == $customer->id){
            $response['result'] = false;
            $response['message'] = "address not edit by you";
            return response()->json($response,200); 
        }
        if(!$req->tittle == null){
            $address->tittle = $req->tittle;
        }
        if(!$req->city == null){
            $address->city = $req->city;
        }
        if(!$req->area == null){
            $address->area = $req->area;
        }
        if(!$req->address == null){
            $address->address = $req->address;
        }
        if(!$req->lat == null){
            $address->lat = $req->lat;
        }
        if(!$req->long == null){
            $address->long = $req->long;
        }
        if(!$req->pincode == null){
            $address->pincode = $req->pincode;
        }
        $result = $address->save();
        if($result){
            $response['result'] = true;
            $response['message'] = "address add successfully";
            return response()->json($response,200);
        }else{
            $response['result'] = false;
            $response['message'] = "address add fail";
            return response()->json($response,200);
        }
    }

    function delete(Request $req){
        // return $req;
        $customer = auth()->user();
        $address = Address::find($req->address_id);
        if($address == null){
            $response['result'] = false;
            $response['message'] = "address not available";
            return response()->json($response,200);   
        }
        if(!$address->customer_id == $customer->id){
            $response['result'] = false;
            $response['message'] = "address not edit by you";
            return response()->json($response,200); 
        }
        $result = $address->delete();
        if($result){
            $response['result'] = true;
            $response['message'] = "address delete successfully";
            return response()->json($response,200);
        }else{
            $response['result'] = false;
            $response['message'] = "address delete fail";
            return response()->json($response,200);
        }
    }

    function list(){
        $customer = auth()->user();
        // return $customer->addresses();
        $response['result'] = true;
        $response['message'] = "address list";
        $response['addresses'] = $customer->addresses;
        return response()->json($response,200);
    }
}
