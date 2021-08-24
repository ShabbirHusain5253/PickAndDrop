
    <style>
        .card {
            margin: 0 auto; /* Added */
            float: none; /* Added */
            margin-bottom: 10px; /* Added */
    }
    </style>

    {{-- {{dd($name)}} --}}

    <section class="content-header">
        <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
            <h1>Add New Package</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Blank Page</li>
            </ol>
            </div>
        </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content">

                <div class="card card-info w-50" >
                <div class="card-header">
                    <h3 class="card-title">Add Package</h3>
                </div>
                <div class="card-body">
                    <form action="{{route('vendor.storePackage',['product_id' => $product_id])}}" method="POST" class="form-horizontal"  enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Package Image</label>
                            <div class="col-sm-8">
                              <input type="file" class="form-control" name="image" placeholder="Insert Image">
                              @error('image')
                                <p class="text-danger">{{$message}}</p>
                              @enderror
                            </div>
                          </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Package Weight</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="pack" placeholder="Insert Pack Weight Value">
                            @error('pack')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Package Scale</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="scale" placeholder="Insert Pack Scale Unit">
                            @error('scale')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Package Mrp</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="mrp" placeholder="Insert Pack Mrp">
                            @error('mrp')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Price</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="price" placeholder="Insert Price">
                            @error('price')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Stock Availablity</label>
                            <div class="col-sm-8">
                                <select class="form-control"  name="is_available" >
                                    <option value="1">In Stock</option>
                                    <option value="0">Out Of Stock</option>
                                </select>
                                @error('is_available')
                                <p class="text-danger">{{$message}}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group ">
                                <button type="submit"  class="btn btn-info float-right">Submit</button>
                        </div>
                    </form>
                </div>
            </div>

        <!-- /.card -->
        </section>


