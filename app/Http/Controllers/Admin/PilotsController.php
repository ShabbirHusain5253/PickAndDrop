<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pilots;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use TJGazel\Toastr\Facades\Toastr;

class PilotsController extends Controller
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
        $addPilot = new Pilots();

        $request->validate([
            'name'      => 'required|string',
            'email'     => 'required|unique:pilots,email',
            'password'  => 'required|min:6',
            'phone'     => 'required|unique:pilots,phone|integer|min:10'
        ]);

        $addPilot->name = $request->name;
        $addPilot->email = $request->email;
        $addPilot->password = Hash::make($request->password);
        $addPilot->phone = $request->phone;

        if($addPilot->save())
        {

            Toastr::success('Pilot Added Successfully!','Success');

            return redirect()->route('admin.viewPilots');
        }
        else
        {
            Toastr::error('Pilot Cannot Be Saved Successfully!','Error');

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
        $editPilot = Pilots::where('id','=',$id)->first();

        $request->validate([
            'name'      => 'required|string',
            'email'     => 'required',
            'password'  => 'required|min:6',
            'phone'     => 'required|integer|min:10'
        ]);

        $editPilot->name = $request->name;
        $editPilot->email = $request->email;
        $editPilot->password = Hash::make($request->password);
        $editPilot->phone = $request->phone;

        if($editPilot->save())
        {

            Toastr::success('Pilot Detials Updated Successfully!','Success');

            return redirect()->route('admin.viewPilots');
        }
        else
        {
            Toastr::error('Pilot Detials Cannot Be Updated Successfully!','Error');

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

    /**
     * To Make The Pilot Approved...
     *
     * @param int $id
     */

    public function approve_pilot($id)
    {
        $approve = Pilots::where('id','=',$id)->first();

        $approve->is_approved = 1;

        if($approve->save())
        {

            Toastr::success('Pilot Is Approved Successfully!','Success');

            return redirect()->route('admin.viewPilots');
        }
        else
        {
            Toastr::error('Pilot Cannot Be Approved Successfully!','Error');

            return redirect()->back();
        }

    }

    public function unapprove_pilot($id)
    {
        $approve = Pilots::where('id','=',$id)->first();

        $approve->is_approved = 0;

        if($approve->save())
        {

            Toastr::success('Pilot Is Unapproved Successfully!','Success');

            return redirect()->route('admin.viewPilots');
        }
        else
        {
            Toastr::error('Pilot Cannot Be Unapproved Successfully!','Error');

            return redirect()->back();
        }

    }


}
