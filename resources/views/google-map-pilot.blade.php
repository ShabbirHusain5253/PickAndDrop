<!DOCTYPE html>
<html>
<head>
	<title>Pilot Live Tracking</title>
      <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('assets/dist/css/adminlte.min.css')}}">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
	<script src="http://maps.google.com/maps/api/js"></script>
  	<script src="https://cdnjs.cloudflare.com/ajax/libs/gmaps.js/0.4.24/gmaps.js"></script>


  	<style type="text/css">
    	#mymap {
      		width: 100%;
      		height: 700px;
    	}
  	</style>


</head>
<body>
  <div id="mymap"></div>


  <script type="text/javascript">

    var lat;
    var lng;

    var locations = <?php print_r(json_encode($locations)) ?>;

    // console.log(locations);





    $.each( locations, function( index, value ){

        var mymap = new GMaps({
        el: '#mymap',
        lat: value.lat,
        lng: value.lng,
        zoom:20
        });

	    mymap.addMarker({
	      lat: value.lat,
	      lng: value.lng,
	    });

   });


  </script>


</body>
<footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <b>Version</b> 1.1.0
    </div>
    <strong style="margin-right: 40px">Copyright &copy; 2014-2020 <a href="#">Pick & Drop AdminLTE</a>.</strong> All rights reserved.
  </footer>

</html>
