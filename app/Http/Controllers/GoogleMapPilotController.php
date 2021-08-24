<?php

namespace App\Http\Controllers;

use App\Models\Pilots;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GoogleMapPilotController extends Controller
{
    public function gmaps($id)
    {
    	$locations = Pilots::where('id','=',$id)->get();
    	return view('google-map-pilot',compact('locations'));
    }
}
