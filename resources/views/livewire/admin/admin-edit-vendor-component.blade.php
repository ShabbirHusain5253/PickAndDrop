
<style>
    .card {
        margin: 0 auto; /* Added */
        float: none; /* Added */
        margin-bottom: 10px; /* Added */
}
</style>


<section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Update Vendor</h1>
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
                <h3 class="card-title">Edit Vendor Data</h3>
              </div>
              <div class="card-body">
                <form action="{{route('admin.updateVendor',['id' => $editVendor->id])}}" method="POST"  class="form-horizontal" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group row">
                        <label  class="col-sm-3 control-label">Name</label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control" name="name" value="{{$editVendor->name}}" placeholder="Insert Name">
                        @error('name')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label  class="col-sm-3 control-label">Email ID</label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control" name="email" value="{{$editVendor->email}}" placeholder="Insert Email">
                        @error('email')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label  class="col-sm-3 control-label">Password</label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control" name="password"  placeholder="Insert New password">
                        @error('password')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label  class="col-sm-3 control-label">Categories</label>
                        <div class="col-sm-8" wire:ignore >
                            <select class="sel_facilities form-control" name="categories[]" value="{{$editVendor->categories}}"  multiple="multiple" >
                                @foreach ($allCategory as $category)
                                    <option value="{{$category->id}}">{{$category->category_name}}</option>
                                @endforeach
                            </select>
                            @error('categories')
                            <p class="text-danger">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label  class="col-sm-3 control-label">Categories</label>
                        <div class="col-sm-8" wire:ignore >
                            <select class="form-control" name="city" value="{{$editVendor->city}}" >
                                @foreach ($allCity as $city)
                                    <option value="{{$city->id}}">{{$city->city.'-'.$city->pin_code}}</option>
                                @endforeach
                            </select>
                            @error('city')
                            <p class="text-danger">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label  class="col-sm-3 control-label">Commission Charge</label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control" name="commission" value="{{$editVendor->commission}}" placeholder="Insert Commission Charge">
                        @error('commission')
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
        </script>
    @endpush

