<?php

require_once(
"../middleware/admin.php"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>
Admin Dashboard
</title>

<link rel="stylesheet"
href="../style.css">


</head>

<body>

<div class="dashboard">

<div class="dashboard-header">
  <h1>Admin Dashboard</h1>
  <a href="../api/logout.php" class="btn btn-outline">Logout</a>
</div>

<div class="dashboard-grid">

<a href="bookings.php"
class="dashboard-card">

Manage Bookings

</a>

<a href="vehicles.php"
class="dashboard-card">

Manage Vehicles

</a>

<a href="../dashboard/corporate.html"
class="dashboard-card">

Corporate Page

</a>

<a href="drivers.php"
class="dashboard-card">

Manage Drivers

</a>

<a href="reports.php"
class="dashboard-card">

Reports

</a>

<a href="logistics.php"
class="dashboard-card">

Logistics

</a>

</div>

</div>
<div id="calendar"></div>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css">

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

</body>

</html>