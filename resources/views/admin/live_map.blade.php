@extends('admin.templates.layout')
@section('head')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.awesome-markers/2.0.4/leaflet.awesome-markers.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    

@endsection
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card" id="orderList">
                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">{{$page_heading}}</h5>
                        </div>
                        
                    </div>
                </div>
                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <div id="map_live" style="width: 100%; height: 500px;"></div>
                </div>
               
            </div>

        </div>
        <!--end col-->
    </div>
@stop

@section('script')
    
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.awesome-markers/2.0.4/leaflet.awesome-markers.min.js"></script>
    <script>
      var customIcon = L.icon({
        iconUrl: '{{url("map-icon.png")}}', // Path to the custom icon image
        iconSize: [32, 32], // Size of the icon [width, height]
        iconAnchor: [16, 32], // Anchor point of the icon [x, y]
        popupAnchor: [0, -32] // Anchor point of the popup [x, y]
        });
  // Initialize the map
  var map_live = L.map('map_live').setView([25.2048, 55.2708], 4); // Default center (latitude, longitude) and zoom level
      //  L.marker({ icon: customIcon }).addTo(map_live);
  // Set up the OpenStreetMap tile layer
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  }).addTo(map_live);
//L.marker([25.2048, 55.2708],{ icon: customIcon }).addTo(map_live);

  // Example driver data (you should fetch this dynamically from your backend)
//   var drivers = [
//     { id: 1, name: 'Driver 1', lat: 25.2048, lng: 55.2708 },
//     { id: 2, name: 'Driver 2', lat: 25.2248, lng: 55.2708 },
//     { id: 3, name: 'Driver 3', lat: 25.2038, lng: 55.2708 }
//   ];

var drivers = <?php echo json_encode($drivers); ?>;

  // Add markers for each driver
  drivers.forEach(function(driver) {
    L.marker([driver.lat, driver.lng])
      .addTo(map_live)
      .bindPopup(driver.name); // You can customize the popup content here
  });
</script>

<script>
    let markers = [];
  // Fetch driver data from your server (e.g., Laravel API)
  let fetchDrivers = ()=>{
    fetch('{{route("admin.get_driver_list")}}')
    .then(response => response.json())
    .then(drivers => {
        
      // Remove old markers from the map
      markers.forEach(marker => {
        map_live.removeLayer(marker);
      });
      markers = []; // Clear the array of markers

      // Add new markers
      drivers.forEach(function(driver) {
        console.log(driver.name);
        let marker = L.marker([driver.lat, driver.lng],{ icon: customIcon })
          .addTo(map_live)
          .bindPopup(driver.name);

        // Push the new marker to the array
        markers.push(marker);
      });
    })
    .catch(error => console.log('Error fetching drivers:', error));
  }
  
  setInterval(fetchDrivers,5000);
</script>

@stop
