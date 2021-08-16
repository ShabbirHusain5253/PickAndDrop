<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceAvailable;
use Illuminate\Http\Request;
use TJGazel\Toastr\Facades\Toastr;

class ServiceAvailableController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $addCity = new ServiceAvailable();

        $request->validate([
            'city'     => 'required|string|unique:service_availables,city',
            'pin_code' => 'required|integer',
            'status'   => 'required'
        ]);

        $addCity->city = $request->city;
        $addCity->pin_code = $request->pin_code;
        $addCity->status = $request->status;

        if($addCity->save())
        {
            Toastr::success('City Added Successfully!','Success');

            return redirect()->route('admin.serviceAvialable');

        }
        else
        {
            Toastr::error('City Cannot Be Saved Successfully!','Error');

            return redirect()->back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $editCity = ServiceAvailable::where('id','=',$id)->first();

        $request->validate([
            'city'     => 'required|string',
            'pin_code' => 'required|integer',
            'status'   => 'required'
        ]);

        $editCity->city = $request->city;
        $editCity->pin_code = $request->pin_code;
        $editCity->status = $request->status;

        if($editCity->save())
        {
            Toastr::success('City Updated Successfully!','Success');

            return redirect()->route('admin.serviceAvialable');

        }
        else
        {
            Toastr::error('City Cannot Be Updated Successfully!','Error');

            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
