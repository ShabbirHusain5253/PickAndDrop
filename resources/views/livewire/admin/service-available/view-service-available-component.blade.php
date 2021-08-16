<section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Admin Service Available</h1>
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
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
                <a href="{{route('admin.addService')}}"  class="btn btn-primary btn-flat">Add</a>
              {{-- <h3 class="card-title">Title</h3> --}}

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>Id</th>
                  <th>City Name</th>
                  <th>Pin Code</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($all_cities as $key => $city)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>{{$city->city}}</td>
                            <td>{{$city->pin_code}}</td>
                            <td>
                                <a href="{{route('admin.editService',['city_id' => $city->id])}}" class="btn btn-warning btn-flat">Edit</a>
                                {{-- <a href="{{route('admin.deleteCategory',['id' => $category->id])}}" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-flat"><i class="fa fa-times"></i></a> --}}
                            </td>
                        </tr>
                    @endforeach
                </tfoot>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>
