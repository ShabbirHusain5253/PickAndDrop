<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use TJGazel\Toastr\Facades\Toastr;

class CategoryController extends Controller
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
        $addCategory = new AdminCategory();

        $request->validate([
            'category_name' => 'required|string|unique:admin_categories,category_name',
            'image'         => 'required|mimes:jpeg,jpg,png,gif|max:100000'
        ]);

        $fileName = time().'.'.$request->image->extension();

        $request->image->move(public_path('assets/dist/img/category_image'), $fileName);

        $addCategory->category_name = $request->category_name;
        $addCategory->image         = $fileName;

        if($addCategory->save())
        {

            Toastr::success('Category Added Successfully!','Success');

            return redirect()->route('admin.category');


        }
        else
        {
            Toastr::error('Category Cannot Be Saved Successfully!','Error');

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
        $editCategory = AdminCategory::where('id','=',$id)->first();

        $request->validate([
            'category_name' => 'required|string',
            'image'         => 'mimes:jpeg,jpg,png,gif|max:100000'
        ]);

        $fileName = time().'.'.$request->image->extension();

        $request->image->move(public_path('assets/dist/img/category_image'), $fileName);

        $file_path_1 = public_path().'/assets/dist/img/category_image/'.$editCategory->image;

        //You can also check existance of the file in storage.
        if(Storage::exists($file_path_1)) {
               unlink($file_path_1); //delete from storage
                // Storage::delete($file_path_1); //Or you can do it as well
            }

        $editCategory->category_name = $request->category_name;
        $editCategory->image         = $fileName;

        if($editCategory->save())
        {

            Toastr::success('Category Updated Successfully!','Success');

            return redirect()->route('admin.category');


        }
        else
        {
            Toastr::error('Category Cannot Be Update Successfully!','Error');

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
        $deleteCategory = AdminCategory::where('id','=',$id)->first();

        $file_path_1 = public_path().'/assets/dist/img/category_image/'.$deleteCategory->image;

        //You can also check existance of the file in storage.
        if(Storage::exists($file_path_1)) {
            //    unlink($file_path_1); //delete from storage
                Storage::delete($file_path_1); //Or you can do it as well
            }

        if($deleteCategory->delete())
        {

            Toastr::success('Category Deleted Successfully!','Success');

            return redirect()->route('admin.category');


        }
        else
        {

            Toastr::error('Category Cannot Be Deleted Successfully!','Error');

            return redirect()->back();

        }


    }
}
