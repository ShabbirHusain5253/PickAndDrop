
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
            <h1>Update Vendor Profile</h1>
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
                    <h3 class="card-title">Edit Details</h3>
                </div>
                <div class="card-body">
                    <form action="/vendor/edit/MyProfile/{{$vendor_id}}" method="POST" class="form-horizontal"  enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Name</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="name"  value="{{$vendor_detail->name}}" placeholder="Insert Name">
                            @error('name')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Store Image</label>
                            <div class="col-sm-8">
                              <input type="file" class="form-control" name="store_image" placeholder="Insert Image">
                              @error('store_image')
                                <p class="text-danger">{{$message}}</p>
                              @enderror
                            </div>
                          </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Address</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="address"  value="{{$vendor_detail->address}}" placeholder="Insert Address">
                            @error('address')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div>
                        {{-- <div class="form-group row">
                            <label  class="col-sm-3 control-label">City</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="city" value="{{$vendor_detail->city}}" placeholder="Insert City">
                            @error('city')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div> --}}
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Latitude</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="lat"  value="{{$vendor_detail->lat}}" placeholder="Insert Latitude">
                            @error('lat')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Longitude</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="lng"  value="{{$vendor_detail->lng}}" placeholder="Insert Longitude">
                            @error('lng')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div>
                        {{-- <div class="form-group row">
                            <label  class="col-sm-3 control-label">Categories</label>
                            <div class="col-sm-8" wire:ignore >
                                <select class="sel_facilities form-control" value="{{$vendor_detail->categories}}" name="categories[]"  multiple="multiple" >
                                    @foreach ($admin_category as $category)
                                        <option value="{{$category->id}}">{{$category->category_name}}</option>
                                    @endforeach
                                </select>
                                @error('categories')
                                <p class="text-danger">{{$message}}</p>
                                @enderror
                            </div>
                        </div> --}}
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Opening Time</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="opening_time" value="{{$vendor_detail->opening_time}}" id="timepicker" placeholder="Insert Opening Time">
                            @error('opening_time')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Closing Time</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" name="closing_time" id="timepicker2" value="{{$vendor_detail->opening_time}}" placeholder="Insert Closing Time">
                            @error('check_out')
                                <p class="text-danger">{{$message}}</p>
                            @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label  class="col-sm-3 control-label">Closed At</label>
                            <div class="col-sm-8" wire:ignore >
                                <select class="sel_closed_at form-control" value="{{$vendor_detail->closed_at}}" name="closed_at[]" multiple="multiple">
                                    @foreach ($closed_days as $day)
                                        <option value="{{$day->id}}">{{$day->day}}</option>
                                    @endforeach
                                </select>
                                @error('closed_at')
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
                $('.sel_facilities').select2();
                $('.sel_facilities').on('change',function(e){
                    var data = $('.sel_facilities').select2("val");
                    @this.set('categories',data);
                });
            });
                $(document).ready(function(){
                $('.sel_closed_at').select2();
                $('.sel_closed_at').on('change',function(e){
                    var data = $('.sel_closed_at').select2("val");
                    @this.set('closed_at',data);
                });
            });
            </script>
        @endpush

