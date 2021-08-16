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
          <h1>Edit Vendor Category</h1>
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
                <h3 class="card-title">Update Category</h3>
              </div>
              <div class="card-body">
              <form action="{{route('vendor.updateCategory',['id' => $editCategory->id])}}" method="POST" class="form-horizontal" enctype="multipart/form-data">
                @csrf
                  <div class="form-group row">
                    <label  class="col-sm-3 control-label">Category Name</label>
                    <div class="col-sm-8">
                      <input type="text" class="form-control" name="category_name" value="{{$editCategory->category_name}}" placeholder="Insert Category Name">
                      @error('category_name')
                        <p class="text-danger">{{$message}}</p>
                      @enderror
                    </div>
                  </div>
                  <div class="form-group row">
                    <label  class="col-sm-3 control-label">Image</label>
                    <div class="col-sm-8">
                      <input type="file" class="form-control" name="image" value="{{$editCategory->image}}" placeholder="Insert Image">
                      @error('image')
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

