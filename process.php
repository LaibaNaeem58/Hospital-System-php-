<?php
$name = trim($_POST['name']);
$age = trim($_POST['age']);
$gender = $_POST['gender'];
$doctor = strtoupper($_POST['doctor']);
$date = $_POST['date'];
$symptoms = htmlspecialchars($_POST['symptoms']);

if(empty($name) || empty($age) || empty($doctor) || empty($date)){
    echo "<h3 style='color:red;text-align:center'>All fields required</h3>";
    echo "<center><a href='appointment.php'>Go Back</a></center>";
    exit();
}

$formattedDate = date("l, d F Y", strtotime($date));
$bookingID = "APPT-" . rand(1000,9999);
$time = date("Y-m-d H:i:s");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

<div class="card p-4 shadow">

<h3 class="text-success text-center">Appointment Confirmed</h3>

<table class="table table-bordered mt-3">
<tr><th>Name</th><td><?= $name ?></td></tr>
<tr><th>Age</th><td><?= $age ?></td></tr>
<tr><th>Gender</th><td><?= $gender ?></td></tr>
<tr><th>Doctor</th><td><?= $doctor ?></td></tr>
<tr><th>Date</th><td><?= $formattedDate ?></td></tr>
<tr><th>Symptoms</th><td><?= $symptoms ?></td></tr>
<tr><th>Booking ID</th><td><?= $bookingID ?></td></tr>
<tr><th>Booked At</th><td><?= $time ?></td></tr>
</table>

<a href="appointment.php" class="btn btn-primary w-100">New Appointment</a>

</div>

</div>