<script>
    const apiKey = '{API_KEY}';
const location = 'New York';

fetch(`https://api.mapbox.com/geocoding/v5/mapbox.places/${location}.json?access_token=${apiKey}`)
  .then(response => response.json())
  .then(data => {
    console.log(`Location: ${data.features[0].place_name}`);
    console.log(`Coordinates: ${data.features[0].geometry.coordinates}`);
  })
  .catch(error => console.error('Error:', error));
  
  
  
  function initMap() {
  const map = new google.maps.Map(document.getElementById("map"), {
    zoom: 8,
    center: { lat: -34.397, lng: 150.644 },
  });
}



const map = L.map('map').setView([51.505, -0.09], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 19,
}).addTo(map);





const platform = new H.service.Platform({
  'apikey': 'YOUR_HERE_API_KEY'
});
const defaultLayers = platform.createDefaultLayers();
const map = new H.Map(
  document.getElementById('map'),
  defaultLayers.vector.normal.map,
  {
    zoom: 10,
    center: { lat: 52.5, lng: 13.4 }
  });



const clientId = 'YOUR_CLIENT_ID';
const clientSecret = 'YOUR_CLIENT_SECRET';
const url = 'https://api.foursquare.com/v2/venues/search?near=Paris&client_id=' + clientId + '&client_secret=' + clientSecret + '&v=20230101';

fetch(url)
  .then(response => response.json())
  .then(data => {
    console.log(data.response.venues);
  })
  .catch(error => console.error('Error:', error));




const map = tomtom.L.map('map', {
  key: 'YOUR_TOMTOM_API_KEY',
  center: [0, 0],
  zoom: 2
});





const apiKey = 'YOUR_OPENCAGE_API_KEY';
const query = '1600 Amphitheatre Parkway, Mountain View, CA';

fetch(`https://api.opencagedata.com/geocode/v1/json?q=${encodeURIComponent(query)}&key=${apiKey}`)
  .then(response => response.json())
  .then(data => {
    console.log(data.results[0].geometry);
  })
  .catch(error => console.error('Error:', error));

</script>