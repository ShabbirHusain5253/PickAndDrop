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
              <h1>My Profile</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Vendor Profile</li>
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
                          src="{{env('MEDIA_BASE_URL')}}/vendor_image/{{$vendor_details->store_image}}"
                          alt="User profile picture">
                    </a>
                  </div>

                  <h3 class="profile-username text-center">{{$vendor_details->name}}</h3>

                  <p class="text-muted text-center">{{$vendor_details->address}}</p>

                  <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                      <b>City</b> <a class="float-right">{{$vendorCity->city.'-'.$vendorCity->pin_code}}</a>
                    </li>

                    <li class="list-group-item">
                      <b>Location</b> <a href="#" class="float-right">View On Map</a>
                    </li>

                    <li class="list-group-item">
                        <b>Opening Time</b> <a class="float-right">{{$vendor_details->opening_time}}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Closing Time</b> <a class="float-right">{{$vendor_details->closing_time}}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Main Category</b> <a class="float-right">{{implode(',',App\Http\Livewire\Vendor\VendorViewProfileComponent::getCategoryById())}}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Closed At</b> <a class="float-right">{{implode(',',App\Http\Livewire\Vendor\VendorViewProfileComponent::get_closed_at())}}</a>
                    </li>
                    <li class="list-group-item">
                      <b>Commission Charge</b> <a class="float-right">@if($vendor_details->commission)
                      {{$vendor_details->commission}} @else {{0}} @endif %</a>
                  </li>
                  </ul>

                  <a href="{{route('vendor.updateProfile',['vendor_id' => $vendor_details->id])}}" class="btn btn-primary btn-block"><b>Update Profile</b></a>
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
                    <li class="nav-item"><a class="nav-link active" href="#categories" data-toggle="tab">Sub Categories</a></li>
                    <li class="nav-item"><a class="nav-link" href="#products" data-toggle="tab">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="#location" data-toggle="tab">Locations</a></li>

                  </ul>
                </div><!-- /.card-header -->
                <div class="card-body">
                  <div class="tab-content">
                    <div class="active tab-pane" id="categories">
                        {{-- <div class="post">
                            <a href="#" class="btn btn-primary btn-flat">Bulk Edit</a>
                        </div> --}}
                      <!-- Post -->
                      <table id="example2" class="table table-bordered table-hover">
                            <thead>
                            <tr>
                              <th>Id</th>
                              <th>Image</th>
                              <th>Category Name</th>
                            </tr>
                            </thead>
                            <tbody>

                                 @php

                                // print_r($facility);

                                // exit;

                                $count = count($vendorCategory);

                                for ($i=0; $i < $count ; $i++) {

                                    echo'<tr>
                                            <td>'.($i+1).'</td>';

                                    echo'<td><img src="'.env('MEDIA_BASE_URL').'/vendor_image/category_img/'.$vendorCategory[$i]['image'].'" width="100px" alt="No Image"></td>';
                                    echo'
                                            <td>'.$vendorCategory[$i]['category_name'].'</td>
                                        </tr>';

                                }

                                @endphp
                            </tfoot>
                          </table>


                      <!-- /.post -->
                    </div>
                    <!-- /.tab-pane -->
                    <div class="tab-pane" id="products">
                        <div class="post">

                        </div>


                    <!-- /.tab-pane -->
                  </div>
                  <!-- /.tab-pane -->
                  <div class="tab-pane" id="location">
                    <div class="post">



  <style type="text/css">
    #map {
      width: 100%;
      height: 480px;
    }
  </style>
</head>

<body>
<div id="map"></div>
<br>
<form action="{{route('vendor.updateLocation',['id' => $vendor_details->id])}}" method="POST" class="form-horizontal" enctype="multipart/form-data">
    @csrf
    <div class="form-group row">
        <input type="hidden" class="form-control" name="lat" id="lat">
    </div>
    <div class="form-group row">
        <input type="hidden" class="form-control" name="lng" id="lng">
    </div>
    <div class="form-group ">
        <button type="submit" class="btn btn-primary btn-flat"  id="confirmPosition">Confirm Position</button>
    </div>
</form>
<br>
{{-- <p>On idle position: <span id="onIdlePositionView"></span></p> --}}





      <!-- /.card -->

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


