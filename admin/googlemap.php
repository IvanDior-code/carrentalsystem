<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Google Map with Marker</title>
    <style>
        #map {
            height: 400px;
            width: 100%;
            border: 2px solid #ccc;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <h1>Our Location</h1>
    <p>Here is where you can find us:</p>

    <!-- Map Container -->
    <div id="map"></div>

    <p>Feel free to visit us anytime!</p>

    <!-- Google Maps JavaScript API -->
    <script>
        function initMap() {
            // Define the location (latitude and longitude)
            const location = { lat: -37.816279, lng: 144.953735 }; // Example: Flinders Street Station, Melbourne

            // Create a map centered at the location
            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 15,
                center: location,
            });

            // Add a marker at the location
            new google.maps.Marker({
                position: location,
                map: map,
                title: "Our Location", // Tooltip text
            });
        }
    </script>
    <!-- Load the Google Maps API with your API key -->
    <script
        src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap"
        async defer>
    </script>
</body>
</html>