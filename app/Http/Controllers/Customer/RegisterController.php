<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use validator;
// use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    //
    function register(Request $req){
        $rules = [
            'name' => 'required',
            'email' => 'required|email|regex:/(.+)@(.+)\.(.+)/i',
            'number' => 'required|min:10|max:10',
            'password' => 'required',
        ];

        $validator = \Validator::make($req->all(),$rules);

        if($validator->fails()){
            $response['result'] = false;
            $response['message'] = $validator->getMessageBag()->toArray();
            return Response()->json($response, 200);
        }

        $Customers = Customer::where('number',$req->number)->first();
        if($Customers){
            $response['result'] = false;
            $response['message'] = "mobile number allready register";
            return response()->json($response,200);
        }
        $Customers = Customer::where('email',$req->email)->first();
        if($Customers){
            $response['result'] = false;
            $response['message'] = "email allready register";
            return response()->json($response,200);
        }

        $Customer = new Customer;
        $Customer->name = $req->name;
        $Customer->number = $req->number;
        $Customer->email = $req->email;
        $Customer->password = Hash::make($req->password);
        $result = $Customer->save();

        $token = $Customer->createToken('my-app-token')->plainTextToken;

        if($result){
            $Customer = Customer::where('number',$req->number)->first();
            $response['result'] = true;
            $response['token'] = $token;
            $response['message'] = "Register successfully";
            return response()->json($response,200);
        }
        else{
            $response['result'] = false;
            $response['message'] = "operation failed";
            return response()->json($response,200);
        }
    }

}
