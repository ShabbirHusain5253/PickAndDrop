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
              <h1>Product Details & Packages</h1>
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

                  <h3 class="profile-username text-center">{{$productDetails->name}}</h3>

                  <p class="text-muted"><b>Description:-</b> {{$productDetails->description}}</p>

                  <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                      <b>Category</b> <a class="float-right">{{$category->category_name}}</a>
                    </li>

                    <li class="list-group-item">
                      <b>Sub Category</b> <a href="#" class="float-right">{{$subCategory->category_name}}</a>
                    </li>

                    <li class="list-group-item">
                        <b>Company</b> <a class="float-right">{{$productDetails->company}}</a>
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
                    <li class="nav-item"><a class="nav-link" href="#packages" data-toggle="tab">All Packges</a></li>


                  </ul>
                </div><!-- /.card-header -->
                <div class="card-body">
                  <div class="tab-content">
                    <div class="active tab-pane" id="packages">
                        {{-- <div class="post">
                            <a href="#" class="btn btn-primary btn-flat">Add Package</a>
                        </div> --}}
                      <!-- Post -->
                      <table id="example2" class="table table-bordered table-hover">
                        <a href="{{route('vendor.addPackages',['p_id' => $product_id])}}" class="btn btn-primary btn-flat">Add Package</a>
                            <thead>
                            <tr>
                              <th>Id</th>
                              <th>Package Quantity</th>
                              <th>Image</th>
                              <th>Mrp</th>
                              <th>Price</th>
                              <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>

                                @foreach ($allPackages as $key => $package)
                                <td>{{($key+1)}}</td>
                                <td>{{$package->pack. $package->scale}}</td>
                                <td><img src={{env('MEDIA_BASE_URL').'/vendor_image/packages_img/'.$package->image}} width="60px" alt="No Image"></td>
                                <td>{{$package->mrp}}</td>
                                <td>{{$package->price}}</td>
                                <td>
                                    @if ($package->is_available == 1)
                                        <a href="{{route('vendor.outOfStock',['id' => $package->id])}}" class="btn btn-danger btn-flat">Out Of Stock</a>
                                    @else
                                        <a href="{{route('vendor.inStock',['id' => $package->id])}}" class="btn btn-success btn-flat">In Stock</a>
                                    @endif
                                    <a href="{{route('vendor.editPackage',['package_id' => $package->id])}}" class="btn btn-warning btn-flat"><i class="fas fa-pencil-alt"></i></a>
                                    <a href="{{route('vendor.deletePackage',['id' => $package->id])}}" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-flat" ><i class="fas fa-times"></i></a>
                                </td>
                                @endforeach

                                 {{-- @php

                                // print_r($facility);

                                // exit;

                                $count = count($allPackages);

                                for ($i=0; $i < $count ; $i++) {

                                    echo'<tr>
                                            <td>'.($i+1).'</td>';

                                    echo'<td>'$allPackages[$i]['pack'].$allPackages[$i]['scale']'</td>';
                                    echo'<td><img src="'.env('MEDIA_BASE_URL').'/vendor_image/packages_img/'.$allPackages[$i]['image'].'" width="100px" alt="No Image"></td>';
                                    echo'<td>'.$allPackages[$i]['mrp'].'</td>';
                                    echo'<td>'.$allPackages[$i]['price'].'</td>';
                                    echo'<td>'if($allPackages[$i]['is_available'])<a href="#" class="btn btn-danger btn-flat">Out Of Stock</a>'</td>';


                                    echo    '</tr>';

                                }

                                @endphp --}}

                            </tbody>
                          </table>


                      <!-- /.post -->
                    </div>
                    <!-- /.tab-pane -->

                  <!-- /.tab-pane -->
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


