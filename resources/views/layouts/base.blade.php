

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pick & Drop Admin</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('assets/plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('assets/dist/css/adminlte.min.css')}}">
    <!-- DataTables -->
  <link rel="stylesheet" href="{{asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <!-- Toastr -->
  <link rel="stylesheet" href="{{asset('assets/plugins/toastr/toastr.min.css')}}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{asset('assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
  <!-- TimePicker -->
  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
  <!-- Livewire style -->
  @livewireStyles

  @stack('style')
</head>
<body class="hold-transition sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="/" class="nav-link">Home</a>
      </li>
      {{-- <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li> --}}
      @if (Auth::user()->utype === 'VEN')
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{route('vendor.MyProfile',['vendor_id' => Auth::user()->id])}}" class="nav-link">My Profile</a>
      </li>
      @endif
    </ul>

    <!-- SEARCH FORM -->
    <form class="form-inline ml-3">
      <div class="input-group input-group-sm">
        <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-navbar" type="submit">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </div>
    </form>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Messages Dropdown Menu -->
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      {{-- <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li> --}}
      <li class="nav-item">
            <li class="user-body">
                <div>
                    {{-- <a href="logout"  > Logout </a> --}}


                    <a class="btn btn-block btn-secondary btn-flat" href="{{ route('logout') }}"
                    onclick="event.preventDefault();
                                  document.getElementById('logout-form').submit();">
                     {{ __('Logout') }}
                    </a>

                 <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                     @csrf
                 </form>
                </div>
            </li>
      </li>

    </ul>



  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="{{asset('assets/dist/img/AdminLTELogo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Pick & Drop</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{asset('assets/dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block" style="font-size: 20px"><b>{{empty(Auth::user()) ? '' : Auth::user()->name}}</b></a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->


                      {{-- ADMIN --}}
                      @if (Route::has('login'))
                      @auth
                       @if (Auth::user()->utype === 'ADM')
                         {{-- ADMIN --}}
                         <li class="nav-item">
                           <a href="/dashboard" class="nav-link">
                             <i class="nav-icon fas fa-tachometer-alt"></i>
                             <p>
                               Dashboard
                             </p>
                           </a>
                         </li>
                         <li class="nav-item">
                            <a href="{{route('admin.category')}}" class="nav-link">
                              {{-- <i class="nav-icon fas fa-tachometer-alt"></i> --}}
                              <i class="nav-icon fas fa-layer-group"></i>
                              <p>
                                Category Management
                              </p>
                            </a>
                          </li>
                          <li class="nav-item">
                          <a href="{{route('admin.serviceAvialable')}}" class="nav-link">

                           <i class="nav-icon fas fa-map-marked-alt"></i>
                            <p>
                               Service Available
                            </p>
                          </a>
                        </li>
                          <li class="nav-item">
                            <a href="{{route('admin.viewVendors')}}" class="nav-link">
                              <i class="nav-icon  fas fa-user-plus"></i>
                              <p>
                               Vendor Management
                              </p>
                            </a>
                          </li>
                          <li class="nav-item">
                            <a href="{{route('admin.viewPilots')}}" class="nav-link">
                              <i class="nav-icon  fas fa-biking"></i>
                              <p>
                               Pilots Management
                              </p>
                            </a>
                          </li>
                       @else
                         {{-- Vendor --}}
                         <li class="nav-item">
                            <a href="/dashboard" class="nav-link">
                              <i class="nav-icon fas fa-tachometer-alt"></i>
                              <p>
                                Dashboard
                              </p>
                            </a>
                          </li>
                          <li class="nav-item">
                            <a href="{{route('vendor.viewCategory',['vendor_id' => Auth::user()->id])}}" class="nav-link">
                                <i class="nav-icon  fas fa-layer-group"></i>
                              <p>
                                Store Category Management
                              </p>
                            </a>
                          </li>
                          <li class="nav-item">
                            <a href="{{route('vendor.viewProducts',['vendor_id' =>
                            Auth::user()->id])}}" class="nav-link">
                                <i class="nav-icon  fas fa-box"></i>
                              <p>
                                Store Product Management
                              </p>
                            </a>
                          </li>

                       @endif
                       @endauth
                  @endif

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->

    {{$slot}}

    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <b>Version</b> 1.1.0
    </div>
    <strong>Copyright &copy; 2014-2020 <a href="#">Pick & Drop AdminLTE</a>.</strong> All rights reserved.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">

  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="{{asset('assets/plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('assets/dist/js/adminlte.min.js')}}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{asset('assets/dist/js/demo.js')}}"></script>
<!-- DataTables  & Plugins -->
<script src="{{asset('assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- overlayScrollbars -->
<script src="{{asset('assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>

<script src="{{asset('assets/plugins/toastr/toastr.min.js')}}"></script>
<!-- TimePicker -->
<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
<!-- Location Picker --->
<script type="text/javascript"
src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBCwM1U_sfLN-qj04Q9tOElD4_nqskWXwg"></script>
<script src="https://unpkg.com/location-picker/dist/location-picker.min.js"></script>
{!! toastr()->render() !!}

<!-- Livewire Script -->
<script>

$(document).ready(function(){
       $('#timepicker').timepicker({});
    });


    $(document).ready(function(){
       $('#timepicker2').timepicker({});
    });

  $(function () {
  $('#example2').DataTable({
      "paging": true,
      "pageLength" :5,
      "lengthChange": false,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });

  $(function () {
  $('#example3').DataTable({
      "paging": true,
      "pageLength" :5,
      "lengthChange": false,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });

  // Get element references
  var confirmBtn = document.getElementById('confirmPosition');
  var onClickPositionView = document.getElementById('onClickPositionView');
  var onIdlePositionView = document.getElementById('onIdlePositionView');

  // Initialize locationPicker plugin
  var lp = new locationPicker('map', {
    setCurrentPosition: true, // You can omit this, defaults to true
  }, {
    zoom: 20 // You can set any google map options here, zoom defaults to 15
  });



  // Listen to button onclick event
  confirmBtn.onclick = function () {
    // Get current location and show it in HTML
    var location = lp.getMarkerPosition();
    // onClickPositionView.innerHTML =   location.lat + ',' + location.lng;
  };





  // Listen to map idle event, listening to idle event more accurate than listening to ondrag event
  google.maps.event.addListener(lp.map, 'idle', function (event) {
    // Get current location and show it in HTML
    var location = lp.getMarkerPosition();
    // onIdlePositionView.innerHTML =  location.lat + ',' + location.lng;
    document.getElementById('lat').value = location.lat;
    document.getElementById('lng').value = location.lng;

  });

//   var map = new locationPicker('map2', {
//     setCurrentPosition: true, // You can omit this, defaults to true
//   }, {
//     zoom: 20 // You can set any google map options here, zoom defaults to 15
//   });

</script>



@stack('scripts')

</body>
</html>
