<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Insights | DrainSense</title>
  <link rel="stylesheet" href="css/dashboard.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>
  <style>
    .navbar {
      position: fixed;
      top: 0;
      left: 0;  
      width: 100%;
      height: 50px;
      background-color: #ffffffff;
      color: #fff;
      display: flex;
      align-items: center;
      padding: 0 20px;
      z-index: 1000;
      box-sizing: border-box;
    }

    .navbar img {
      height: 80px;
      margin-top:25px ;
      margin-right: 10px;
    }

    .navbar span {
      font-size: 18px;
      font-weight: bold;
    }

    .main-content {
      margin-top: 70px;
      margin-left: 350px; 
      position: relative;
    }

    #map { 
      height: 545px; 
      width: 101.5%; 
      border-radius: 10px; 
    }

    /* Timeline panel */
   .timeline {
  position: fixed;       /* stay fixed when scrolling */
  top: 90px;             /* below the navbar */
  left: 100px;           /* right next to the sidebar */
  width: 270px;
  background-color: rgba(255, 255, 255, 0.95);
  
  padding: 10px 15px;
  
  z-index: 1001;
  font-size: 14px;
}

    .timeline div {
      display: flex;
      align-items: center;
      margin-bottom: 5px;
      
    }
    .timeline span.color {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      display: inline-block;
      margin-right: 8px;
    }

    /* Footer styles */
    .footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 30px;
      background-color: black;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 15px;
      z-index: 1001;
      font-size: 12px;
      color: white;
    }
    .footer div {
      display: flex;
      align-items: center;
      gap: 5px;
    }
    .footer span.circle {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      display: inline-block;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <div class="navbar">
    <img src="DrainSense_Image/DrainSense_Logo.png" alt="Logo" />
    <span>DrainSense</span>
  </div>

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="nav-links">
      <a href="dashboard.php"><i class="fas fa-th-large"></i>Dashboard</a>
      <a href="insights.php"><i class="fas fa-chart-line"></i>Insight</a>
      <a href="history.php"><i class="fas fa-calendar-alt"></i>History</a>
      <a href="contacts.php"><i class="fas fa-user-friends"></i>Contact Personnels</a>
      <a href="index.php"><i class="fas fa-arrow-left"></i>Back</a>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Timeline Panel -->
    <div class="timeline">
      <div><span class="color" style="background-color: purple;"></span> Flooding</div>
      <div><span class="color" style="background-color: red;"></span> Water Flow</div>
      <div><span class="color" style="background-color: green;"></span> Normal</div>
      <div><span class="color" style="background-color: orange;"></span> Water Level</div>
      <div style="margin-top:10px;">Time: <span id="current-time"></span></div>
      <div>Date: <span id="current-date"></span></div>
    </div>

    <div id="map"></div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <div><span class="circle" style="background-color: purple;"></span> Flooding</div>
    <div><span class="circle" style="background-color: red;"></span> Water Flow</div>
    <div><span class="circle" style="background-color: green;"></span> Normal</div>
    <div><span class="circle" style="background-color: orange;"></span> Water Level</div>
  </div>

  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>

  <script>
    var map = L.map('map').setView([7.1240, 125.6575], 17);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var streets = [
      {name: "Sardonyx St.", lat: 7.123527, lng: 125.658177},
      {name: "Sardius St.",  lat: 7.123601, lng: 125.657743},
      {name: "Emerald St.",  lat: 7.123761, lng: 125.657464},
      {name: "Sapphire St.", lat: 7.124022, lng: 125.657158},
      {name: "Jasper St.",   lat: 7.124240, lng: 125.656911}
    ];

    streets.forEach(function(street) {
      L.marker([street.lat, street.lng])
        .addTo(map)
        .bindPopup("<b>" + street.name + "</b>");
    });

    // Update current time and date
    function updateDateTime() {
      const now = new Date();
      document.getElementById('current-time').textContent = now.toLocaleTimeString();
      document.getElementById('current-date').textContent = now.toLocaleDateString();
    }
    updateDateTime();
    setInterval(updateDateTime, 1000);
  </script>

</body>
</html>
