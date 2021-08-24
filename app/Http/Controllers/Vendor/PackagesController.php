<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use TJGazel\Toastr\Facades\Toastr;

class PackagesController extends Controller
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
    public function store(Request $request,$product_id)
    {

        $add_package = new Package();

        $request->validate([
            'image'       => 'required|image|mimes:jpeg,jpg,png,gif|max:100000',
            'pack'        => 'required|integer',
            'scale'       => 'required|string',
            'mrp'         => 'required|integer',
            'price'       => 'required|integer',
            'is_available'=> 'required'
        ]);

        $fileName = time().'.'.$request->image->extension();

        $request->image->move(public_path('assets/dist/img/vendor_image/packages_img'), $fileName);

        $add_package->product_id   = $product_id;
        $add_package->image        = $fileName;
        $add_package->pack         = $request->pack;
        $add_package->scale        = $request->scale;
        $add_package->mrp          = $request->mrp;
        $add_package->price        = $request->price;
        $add_package->is_available = $request->is_available;


        if($add_package->save())
        {
            Toastr::success('Package Created Successfully!','Success');

            return redirect()->route('vendor.viewPackages',['p_id' => $product_id]);
        }
        else
        {
            Toastr::error('Package Cannot Be Created Successfully!','Error');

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
        $edit_package = Package::where('id','=',$id)->first();

        $request->validate([
            'image'       => 'mimes:jpeg,jpg,png,gif|max:100000',
            'pack'        => 'required|integer',
            'scale'       => 'required|string',
            'mrp'         => 'required|integer',
            'price'       => 'required|integer',
        ]);

        if($request->image)
        {

            $fileName = time().'.'.$request->image->extension();

            $request->image->move(public_path('assets/dist/img/vendor_image/packages_img'), $fileName);


            $edit_package->image = $fileName;

        }


        $file_path_1 = public_path().'/assets/dist/img/vendor_image/packages_img/'.$edit_package->image;

        //You can also check existance of the file in storage.
        if(Storage::exists($file_path_1)) {
               unlink($file_path_1); //delete from storage
                // Storage::delete($file_path_1); //Or you can do it as well
            }

        $edit_package->pack         = $request->pack;
        $edit_package->scale        = $request->scale;
        $edit_package->mrp          = $request->mrp;
        $edit_package->price        = $request->price;



        if($edit_package->save())
        {
            Toastr::success('Package Updated Successfully!','Success');

            return redirect()->route('vendor.viewPackages',['p_id' => $edit_package->product_id]);
        }
        else
        {
            Toastr::error('Package Cannot Be Updated Successfully!','Error');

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
        $deletePackage = Package::where('id','=',$id)->first();

        $file_path_1 = public_path().'/assets/dist/img/vendor_image/packages_img/'.$deletePackage->image;

        //You can also check existance of the file in storage.
        if(Storage::exists($file_path_1)) {
               unlink($file_path_1); //delete from storage
                // Storage::delete($file_path_1); //Or you can do it as well
            }

        if($deletePackage->delete())
        {
            Toastr::success('Package Deleted Successfully!','Success');

            return redirect()->back();
        }
        else
        {
            Toastr::error('Package Cannot Be Deleted Successfully!','Error');

            return redirect()->back();
        }


    }

    public function outOfStock($id)
    {
        $packageDetail = Package::where('id','=',$id)->first();

        $packageDetail->is_available = 0;

        if($packageDetail->save())
        {
            Toastr::success('Package Status Change Out Of Stock Successfully!','Success');

            return redirect()->back();
        }
        else
        {
            Toastr::error('Package Status Cannot Be Change Successfully!','Error');

            return redirect()->back();
        }

    }

    public function inStock($id)
    {
        $packageDetail = Package::where('id','=',$id)->first();

        $packageDetail->is_available = 1;

        if($packageDetail->save())
        {
            Toastr::success('Package Status Change In Stock Successfully!','Success');

            return redirect()->back();
        }
        else
        {
            Toastr::error('Package Status Cannot Be Change Successfully!','Error');

            return redirect()->back();
        }


    }
}
