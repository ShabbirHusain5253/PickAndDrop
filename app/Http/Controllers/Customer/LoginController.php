<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\AuthenticateUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Customer;
use App\Models\CustomerOtp;

class LoginController extends Controller
{

    function login(Request $req){
        $rules = [
            // 'number' => 'required|min:10|max:10',
            'password' => 'required',
        ];
        $validator = \Validator::make($req->all(),$rules);
        if($validator->fails()){
            $response['result'] = false;
            $response['message'] = $validator->getMessageBag()->toArray();
            return Response()->json($response, 200);
        }
        if(isset($req->number)){
            $customer = Customer::where('number' , $req->number)->first();
            if(!$customer){
                $response['result'] = false;
                // $response['error_keys'] = ['message'];
                $response['message'] = "Mobile number does not match";
                return response()->json($response,200);
            }

            if($customer->number == $req->number && Hash::Check($req->password , $customer->password)){
                $response['result'] = true;
                $response['token'] = $customer->createToken('my-app-token')->plainTextToken;
                $response['message'] = "Login success";
                return response()->json($response,200);
            }else{
                $response['result'] = false;
                $response['message'] = "password not match";
                return response()->json($response,200);
            }
        }
        if(isset($req->email)){
            $customer = Customer::where('email' , $req->email)->first();
            if(!$customer){
                $response['result'] = false;
                $response['message'] = "Email does not match";
                return response()->json($response,200);
            }

            if($customer->email == $req->email && Hash::Check($req->password , $customer->password)){
                $response['result'] = true;
                $response['token'] = $customer->createToken('my-app-token')->plainTextToken;
                $response['message'] = "Login success";
                return response()->json($response,200);
            }else{
                $response['result'] = false;
                $response['message'] = "password not match";
                return response()->json($response,200);
            }
        }
    }

    function login_otp(Request $req){
        $rules = [
            'number' => 'required|min:10|max:10',
        ];
        $validator = \Validator::make($req->all(),$rules);
        if($validator->fails()){
            $response['result'] = false;
            $response['message'] = $validator->getMessageBag()->toArray();
            return Response()->json($response, 200);
        }
        //check customer exist
        $customer = Customer::where('number' , $req->number)->first();
        if(!$customer){
            $response['result'] = false;
            $response['message'] = "Mobile number does not match";
            return response()->json($response,200);
        }

        // old otp delted
        $old_otp = CustomerOtp::where('customer_id',$customer->id)->delete();

        // random otp genrator
        $generator = "1357902468";
        $otp = "";
        for ($i = 1; $i <= 6; $i++) {
            $otp .= substr($generator, (rand()%(strlen($generator))), 1);
        }

        $customer_otp = new CustomerOtp;
        $customer_otp->customer_id = $customer->id;
        $customer_otp->otp = $otp;
        $customer_otp->time = time() + 1800; //30 minute validation for otp verify
        $result = $customer_otp->save();

        if($result){
            $response['result'] = true;
            $response['message'] = "otp generate successfully";
            return response()->json($response,200);
        }else{
            $response['result'] = false;
            $response['message'] = "otp generate fail";
            return response()->json($response,200);
        }
    }

    function login_otp_verify(Request $req){
        $rules = [
            'number' => 'required|min:10|max:10',
            'otp' => 'required',
        ];
        $validator = \Validator::make($req->all(),$rules);
        if($validator->fails()){
            $response['result'] = false;
            $response['message'] = $validator->getMessageBag()->toArray();
            return Response()->json($response, 200);
        }  
        $customer = Customer::where('number' , $req->number)->first();
        if(!$customer){
            $response['result'] = false;
            $response['message'] = "Mobile number does not match";
            return response()->json($response,200);
        }

        $customerotp = CustomerOtp::where('customer_id',$customer->id)->OrderBy('id','Desc')->first();

        if($customerotp->time <= time()){
            $response['result'] = false;
            $response['message'] = "Otp expired";
            return response()->json($response,200);
        }

        if($customerotp->otp == $req->otp){
            $response['result'] = true;
            $response['token'] = $customer->createToken('my-app-token')->plainTextToken;
            $response['message'] = "Login success";
            return response()->json($response,200);
        }else{
            $response['result'] = false;
            $response['message'] = "otp does not match";
            return response()->json($response,200);
        }
    }

    function logout(){
        if(Auth::customer()->tokens()->delete()){
            $response['result'] = true;
            $response['message'] = "Loged Out successfully";
            return response()->json($response,200);
        }
    }
}
