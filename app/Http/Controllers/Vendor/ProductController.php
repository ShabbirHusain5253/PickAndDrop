<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use TJGazel\Toastr\Facades\Toastr;

class ProductController extends Controller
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
    public function store(Request $request,$vendor_id)
    {
        $addProduct = new Product();

        $request->validate([
            'name' => 'required|string|unique:products,name',
            'description' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'company'         => 'required'
        ]);

        $addProduct->name = $request->name;
        $addProduct->description = $request->description;
        $addProduct->category_id = $request->category_id;
        $addProduct->sub_category_id = $request->sub_category_id;
        $addProduct->company         = $request->company;
        $addProduct->vendor_id       = $vendor_id;

        if($addProduct->save())
        {
            Toastr::success('Product Added Successfully!','Success');

            return redirect()->route('vendor.viewProducts',['vendor_id' => $vendor_id]);
        }
        else
        {
            Toastr::error('Product Cannot Be Saved Successfully!','Error');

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
        $editProduct =  Product::where('id','=',$id)->first();

        $request->validate([
            'name' => 'required|string',
            'description' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'company'         => 'required'
        ]);

        $editProduct->name = $request->name;
        $editProduct->description = $request->description;
        $editProduct->category_id = $request->category_id;
        $editProduct->sub_category_id = $request->sub_category_id;
        $editProduct->company         = $request->company;

        if($editProduct->save())
        {
            Toastr::success('Product Update Successfully!','Success');

            return redirect()->route('vendor.viewProducts',['vendor_id' => $editProduct->vendor_id]);
        }
        else
        {
            Toastr::error('Product Cannot Be Update Successfully!','Error');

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
        $deleteProduct = Product::where('id','=',$id)->first();

        $deleteProduct->deletePackages()->delete();


        if($deleteProduct->delete())
        {
            Toastr::success('Product & Packages Deleted Successfully!','Success');

            return redirect()->back();
        }
        else
        {
            Toastr::error('Product & Packages Can,t Deleted Successfully!','Error');

            return redirect()->back();
        }

    }
}
