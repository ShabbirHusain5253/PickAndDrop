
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
            <h1>Update Product Detail</h1>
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
                    <h3 class="card-title">Edit Product</h3>
                </div>
                <div class="card-body">
                    <form action="{{route('vendor.updateProduct',['id' => $p_id])}}" method="POST" class="form-horizontal"  enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Name</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="name" value="{{$productDetail->name}}"  placeholder="Insert Name">
                            @error('name')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Description</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="description"  value="{{$productDetail->description}}"  placeholder="Insert Description">
                            @error('description')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Categories</label>
                            <div class="col-sm-8" wire:ignore >
                                <select class="sel_categories form-control" value="{{$productDetail->category_id}}"  name="category_id">
                                    @foreach ($adminCategory as $category)
                                        <option value="{{$category->id}}">{{$category->category_name}}</option>
                                    @endforeach
                                </select>
                                @error('categories')
                                <p class="text-danger">{{$message}}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Sub Category</label>
                            <div class="col-sm-8" wire:ignore >
                                <select class="sel_sub_categories form-control"  name="sub_category_id" value="{{$productDetail->sub_category_id}}">
                                    @foreach ($vendorCategory as $v_category)
                                        <option value="{{$v_category->id}}">{{$v_category->category_name}}</option>
                                    @endforeach
                                </select>
                                @error('categories')
                                <p class="text-danger">{{$message}}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Company</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="company" value="{{$productDetail->company}}" placeholder="Insert Company Name">
                            @error('company')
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

        @push('scripts')
            <script>
                $(document).ready(function(){
                $('.sel_categories').select2();

            });
                $(document).ready(function(){
                $('.sel_sub_categories').select2();
            });
            </script>
        @endpush

