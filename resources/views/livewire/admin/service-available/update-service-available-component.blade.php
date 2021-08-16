<div>
    {{-- Close your eyes. Count to one. That is how long forever feels. --}}
</div>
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
          <h1>Update City</h1>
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
                <h3 class="card-title">Edit City</h3>
              </div>
              <div class="card-body">
              <form action="{{route('admin.updateService',['id' => $editCity->id])}}" method="POST" class="form-horizontal" enctype="multipart/form-data">
                @csrf
                  <div class="form-group row">
                    <label  class="col-sm-3 control-label">City Name</label>
                    <div class="col-sm-8">
                      <input type="text" class="form-control" name="city" value="{{$editCity->city}}" placeholder="Insert City Name">
                      @error('city')
                        <p class="text-danger">{{$message}}</p>
                      @enderror
                    </div>
                  </div>
                  <div class="form-group row">
                    <label  class="col-sm-3 control-label">Pin Code</label>
                    <div class="col-sm-8">
                      <input type="text" class="form-control" name="pin_code" value="{{$editCity->pin_code}}" placeholder="Insert Pin Code">
                      @error('pin_code')
                        <p class="text-danger">{{$message}}</p>
                      @enderror
                    </div>
                  </div>
                  <div class="form-group row">
                    <label  class="col-sm-3 control-label">Status</label>
                    <div class="col-sm-8">
                     <select name="status" class="form-control" value="{{$editCity->status}}" id="">
                         <option value="0">Active</option>
                         <option value="1">Inactive</option>
                     </select>
                      @error('status')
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

