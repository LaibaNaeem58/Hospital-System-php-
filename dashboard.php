<?php
session_start();

if(!isset($_SESSION['name'])){
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['visits'])){
    $_SESSION['visits'] = 0;
}
$_SESSION['visits']++;
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    background: linear-gradient(135deg,#e0f2fe,#f1f5f9);
}

.card{
    width:420px;
    margin:100px auto;
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 15px rgba(0,0,0,0.2);
    text-align:center;
}

h2{
    color:#0d6efd;
}

.btn-custom{
    width:100%;
    margin-top:10px;
}
</style>
</head>

<body>

<div class="card">

<h2><i class="fa-solid fa-user"></i> Dashboard</h2>

<h4>Welcome, <?php echo $_SESSION['name']; ?></h4>

<!-- 🔵 VISIT SECTION FIXED -->
<p style="margin-top:15px;">
<i class="fa-solid fa-eye"></i> Visits:<br>
<b><?php echo $_SESSION['visits']; ?></b>
</p>

<hr>

<!-- Appointment Button -->
<a href="appointment.php" class="btn btn-primary btn-custom">
<i class="fa-solid fa-calendar-check"></i> Book Appointment
</a>

<!-- Logout Button -->
<a href="logout.php" class="btn btn-danger btn-custom">
<i class="fa-solid fa-right-from-bracket"></i> Logout
</a>

</div>

</body>
</html>