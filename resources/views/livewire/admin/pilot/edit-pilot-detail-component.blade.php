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
          <h1>Update Pilot Details</h1>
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
                <h3 class="card-title">Edit Pilot</h3>
              </div>
              <div class="card-body">
              <form action="{{route('admin.updatePilot',['id' => $pilot_id])}}" method="POST" class="form-horizontal" enctype="multipart/form-data">
                @csrf
                  <div class="form-group row">
                    <label  class="col-sm-3 control-label">Name</label>
                    <div class="col-sm-8">
                      <input type="text" class="form-control" name="name" value="{{$pilotDetail->name}}" placeholder="Insert Name">
                      @error('name')
                        <p class="text-danger">{{$message}}</p>
                      @enderror
                    </div>
                  </div>
                  <div class="form-group row">
                    <label  class="col-sm-3 control-label">Email</label>
                    <div class="col-sm-8">
                      <input type="text" class="form-control" name="email" value="{{$pilotDetail->email}}" placeholder="Insert Email">
                      @error('email')
                        <p class="text-danger">{{$message}}</p>
                      @enderror
                    </div>
                  </div>
                  <div class="form-group row">
                    <label  class="col-sm-3 control-label">Password</label>
                    <div class="col-sm-8">
                      <input type="text" class="form-control" name="password" placeholder="Insert New Password">
                      @error('password')
                        <p class="text-danger">{{$message}}</p>
                      @enderror
                    </div>
                  </div>
                  <div class="form-group row">
                    <label  class="col-sm-3 control-label">Mobile No.</label>
                    <div class="col-sm-8">
                      <input type="text" class="form-control" name="phone" value="{{$pilotDetail->phone}}" placeholder="Insert Mobile No">
                      @error('phone')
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

