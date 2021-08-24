<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use TJGazel\Toastr\Facades\Toastr;

class VendorController extends Controller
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
        $addVendor = new User();

        $request->validate([
            'name'           => 'required|unique:users,name',
            'email'          => 'required|unique:users,email',
            'password'       => 'required|min:6',
            'city'           => 'required',
            'categories'     => 'required',
            'commission'     => 'required|integer'
        ]);

        $addVendor->name = $request->name;
        $addVendor->email = $request->email;
        $addVendor->password = Hash::make($request->password);
        $addVendor->city     = $request->city;
        $addVendor->categories = implode(',',$request->categories);
        $addVendor->utype = 'VEN';
        $addVendor->commission = $request->commission;

        // dd($request->categories);

        // return $addVendor->save();


        if($addVendor->save())
        {

            Toastr::success('Vendor Added Successfully!','Success');

            return redirect()->route('admin.viewVendors');
        }
        else
        {
            Toastr::error('Vendor Cannot Be Saved Successfully!','Error');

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
    public function edit(Request $request,$id)
    {
        $editVendor = User::where('id','=',$id)->first();

        $request->validate([
            'name'           => 'required|string',
            'email'          => 'required|email',
            'password'       => 'required|min:6',
            'city'           => 'required',
            'categories'     => 'required',
            'commission'     => 'required|integer'
        ]);

        $editVendor->name = $request->name;
        $editVendor->email = $request->email;
        $editVendor->password = Hash::make($request->password);
        $editVendor->city     = $request->city;
        $editVendor->categories = implode(',',$request->categories);
        $editVendor->utype = 'VEN';
        $editVendor->commission = $request->commission;

        // dd($request->categories);

        // return $editVendor->save();


        if($editVendor->save())
        {

            Toastr::success('Vendor Updated Successfully!','Success');

            return redirect()->route('admin.viewVendors');
        }
        else
        {
            Toastr::error('Vendor Cannot Be Updated Successfully!','Error');

            return redirect()->back();
        }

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

        $updateProfile = User::where('id','=',$id)->first();

        $request->validate([
            'name' => 'required|string',
            'address' => 'required',
            'lat'     => 'required',
            'lng'     => 'required',
            'opening_time' => 'required',
            'closing_time' => 'required',
            'closed_at'    => 'required',
            'store_image'  => 'mimes:jpeg,jpg,png,gif|max:100000'
        ]);

        if($request->store_image)
        {

            $fileName = time().'.'.$request->store_image->extension();

            $request->store_image->move(public_path('assets/dist/img/vendor_image'), $fileName);

            $updateProfile->store_image = $fileName;

        }
        $updateProfile->name = $request->name;
        $updateProfile->address = $request->address;
        $updateProfile->lat     = $request->lat;
        $updateProfile->lng     = $request->lng;
        $updateProfile->opening_time = $request->opening_time;
        $updateProfile->closing_time = $request->closing_time;
        if($request->closed_at)
        {
        $updateProfile->closed_at    = implode(',',$request->closed_at);
        }

        if($updateProfile->save())
        {

            Toastr::success('Profile Data Updated Successfully!','Success');

            return redirect()->route('vendor.MyProfile',['vendor_id' => $id]);

        }
        else
        {

            Toastr::error('Profile Data Cannot Be Updated Successfully!','Error');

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
        $vendor_profile = User::where('id','=',$id)->first();

        $vendor_profile->vendorCategory()->delete();

        if($vendor_profile->delete())
        {
            Toastr::success('Vendor Deleted Successfully!','Success');

            return redirect()->back();
        }
        else
        {
            Toastr::error('Vendor Can,t Deleted Successfully!','Error');

            return redirect()->back();
        }
    }

    public function block($id)
    {
        $user_profile = User::where('id','=',$id)->first();

        $user_profile->is_block = '1';

        if($user_profile->save())
        {
            Toastr::success('User block Successfully!','Success');

            return redirect()->back();
        }
        else
        {
            Toastr::error('User Can,t block Successfully!','Error');

            return redirect()->back();
        }
    }

    public function unBlock($id)
    {
        $user_profile = User::where('id','=',$id)->first();

        $user_profile->is_block = '0';

        if($user_profile->save())
        {
            Toastr::success('User Unblock Successfully!','Success');

            return redirect()->back();
        }
        else
        {
            Toastr::error('User Can,t Unblock Successfully!','Error');

            return redirect()->back();
        }
    }

    public function locationPicker(Request $request,$id)
    {
        $updatelocation = User::where('id','=',$id)->first();

        // dd($request->lat);

        $updatelocation->lat = $request->lat;
        $updatelocation->lng = $request->lng;

        if($updatelocation->save())
        {
            Toastr::success('User Location Updated Successfully!','Success');

            return redirect()->back();
        }
        else
        {
            Toastr::error('User Can,t Update Location Successfully!','Error');

            return redirect()->back();
        }
    }
}
