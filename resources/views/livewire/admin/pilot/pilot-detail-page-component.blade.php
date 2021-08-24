<style>
    .center-cropped {
  width: 100px;
  height: 100px;
  background-position: center center;
  background-repeat: no-repeat;
}

.bottom-align-text {
    position: relative;
    bottom: 0;
    left: 0;
}


.right-corner { position: relative; }
.right-corner a { display: block; }
.right-corner .btn-flat { position: absolute; bottom:0px; right:0px; }

.right-corner-left { position: relative; }
.right-corner-left a { display: block; }
.right-corner-left .btn-flat { position: absolute; bottom:0px; right:22%; }

</style>
 <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1>Detail View Profile</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Pilot Profile</li>
              </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-3">

              <!-- Profile Image -->
              <div class="card card-primary card-outline">
                <div class="card-body box-profile">
                  <div class="text-center">
                    <a href="#">
                      <img class="profile-user-img img-fluid img-circle center-cropped"
                          src="{{env('MEDIA_BASE_URL')}}/pilot_image/{{$pilotDetials->name}}/{{$pilotDetials->image}}"
                          alt="User profile picture">
                    </a>
                  </div>

                  <h3 class="profile-username text-center">{{$pilotDetials->name}}</h3>

                  <p class="text-muted text-center">{{$pilotDetials->email}}</p>

                  <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                      <b>City</b> <a class="float-right">{{$pilotDetials->city.'-'.$pilotDetials->pin_code}}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Vehicle Number</b> <a class="float-right">{{$pilotVehicle->vehicle_no}}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Vehicle Name</b> <a class="float-right">{{$pilotVehicle->vehicle_name}}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Vehicle Model</b> <a class="float-right">{{$pilotVehicle->vehicle_model}}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Vehicle Colour</b> <a class="float-right">{{$pilotVehicle->colour}}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Live Tracking</b> <a href="{{route('admin.liveTracking',['id' => $pilotDetials->id])}}" class="float-right"><i class="fas fa-street-view"></i> live Tracking</a>
                    </li>
                  </ul>
                </div>
                <!-- /.card-body -->
              </div>
              <!-- /.card -->
            </div>
            <!-- /.col -->
            <div class="col-md-9">
              <div class="card">
                <div class="card-header p-2">
                  <ul class="nav nav-pills">
                    <li class="nav-item"><a class="nav-link active" href="#driverLicense" data-toggle="tab">Driver License</a></li>
                    <li class="nav-item"><a class="nav-link" href="#vehicleDocument" data-toggle="tab">Vehicle Document</a></li>
                    <li class="nav-item"><a class="nav-link" href="#liveLocation" data-toggle="tab">Live Location</a></li>
                  </ul>
                </div><!-- /.card-header -->
                <div class="card-body">
                  <div class="tab-content">
                    <div class="active tab-pane" id="driverLicense">
                        {{-- <div class="post">
                            <a href="#" class="btn btn-primary btn-flat">Bulk Edit</a>
                        </div> --}}
                      <!-- Post -->
                      <table id="example2" class="table table-bordered table-hover">
                            <thead>
                            <tr>
                              <th>Id</th>
                              <th>Image</th>
                              <th>Pilot Name</th>
                              <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>



                                <td>{{'#1'}}</td>
                                <td><img src="{{env('MEDIA_BASE_URL')}}/pilot_image/{{$pilotDetials->name}}/{{$pilotDetials->driver_license}}" width="100px" alt="No Image"></td>
                                <td>{{$pilotDetials->name}}</td>
                                <td>
                                    <a  href="{{env('MEDIA_BASE_URL')}}/pilot_image/{{$pilotDetials->name}}/{{$pilotDetials->driver_license}}" class="btn btn-info btn-flat"><i class="fas fa-eye"></i> Preview</a>
                                    <a download="{{$pilotDetials->name}}_driverLicense.jpg" href="{{env('MEDIA_BASE_URL')}}/pilot_image/{{$pilotDetials->name}}/{{$pilotDetials->driver_license}}" class="btn btn-primary btn-flat"><i class="fas fa-download"></i> Download</a>
                                </td>
                            </tfoot>
                          </table>


                      <!-- /.post -->
                    </div>
                    <!-- /.tab-pane -->
                    <div class="tab-pane" id="vehicleDocument">
                        <div class="post">
                            <table id="example3" class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                  <th>Id</th>
                                  <th>Image</th>
                                  <th>Document Type</th>
                                  <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>


                                <tr>
                                    <td>{{'#1'}}</td>
                                    <td><img src="{{env('MEDIA_BASE_URL')}}/vehicle_image/{{$pilotVehicle->vehicle_no}}/{{$pilotVehicle->image}}" width="100px" alt="No Image"></td>
                                    <td>{{'Vehicle Image'}}</td>
                                    <td>
                                        <a  href="{{env('MEDIA_BASE_URL')}}/vehicle_image/{{$pilotVehicle->vehicle_no}}/{{$pilotVehicle->image}}" class="btn btn-info btn-flat"><i class="fas fa-eye"></i> Preview</a>
                                        <a download="{{$pilotVehicle->vehicle_no}}_img.jpg" href="{{env('MEDIA_BASE_URL')}}/vehicle_image/{{$pilotVehicle->vehicle_no}}/{{$pilotVehicle->image}}" class="btn btn-primary btn-flat"><i class="fas fa-download"></i> Download</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{'#1'}}</td>
                                    <td><img src="{{env('MEDIA_BASE_URL')}}/vehicle_image/{{$pilotVehicle->vehicle_no}}/{{$pilotVehicle->rc}}" width="100px" alt="No Image"></td>
                                    <td>{{'Registration Certificate'}}</td>
                                    <td>
                                        <a  href="{{env('MEDIA_BASE_URL')}}/vehicle_image/{{$pilotVehicle->vehicle_no}}/{{$pilotVehicle->rc}}" class="btn btn-info btn-flat"><i class="fas fa-eye"></i> Preview</a>
                                        <a download="{{$pilotVehicle->vehicle_no}}_RC.jpg" href="{{env('MEDIA_BASE_URL')}}/vehicle_image/{{$pilotVehicle->vehicle_no}}/{{$pilotVehicle->rc}}" class="btn btn-primary btn-flat"><i class="fas fa-download"></i> Download</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{'#1'}}</td>
                                    <td><img src="{{env('MEDIA_BASE_URL')}}/vehicle_image/{{$pilotVehicle->vehicle_no}}/{{$pilotVehicle->insurance_policy}}" width="100px" alt="No Image"></td>
                                    <td>{{'Insurance Policy'}}</td>
                                    <td>
                                        <a  href="{{env('MEDIA_BASE_URL')}}/vehicle_image/{{$pilotVehicle->vehicle_no}}/{{$pilotVehicle->insurance_policy}}" class="btn btn-info btn-flat"><i class="fas fa-eye"></i> Preview</a>
                                        <a download="{{$pilotVehicle->vehicle_no}}_insurance_policy.jpg" href="{{env('MEDIA_BASE_URL')}}/vehicle_image/{{$pilotVehicle->vehicle_no}}/{{$pilotVehicle->insurance_policy}}" class="btn btn-primary btn-flat"><i class="fas fa-download"></i> Download</a>
                                    </td>
                                </tr>

                              </table>
                        </div>
                    <!-- /.tab-pane -->

                    <!-- /.tab-pane -->
                  </div>
                  <!-- /.tab-content -->
                </div><!-- /.card-body -->
              </div>
              <!-- /.card -->
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </div><!-- /.container-fluid -->
      </section>
      <script>

      </script>

