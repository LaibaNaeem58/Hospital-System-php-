<!DOCTYPE html>
<html>
<head>
<title>Hospital Appointment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    background: linear-gradient(135deg,#dbeafe,#f0f9ff);
}

.card{
    max-width:600px;
    margin:40px auto;
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 15px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

label{
    font-weight:bold;
}

.btn-primary{
    background:#0d6efd;
}

.btn-danger{
    background:#dc3545;
}

.table th{
    background:#0d6efd;
    color:white;
}
</style>
</head>

<body>

<div class="card">

<h2><i class="fa-solid fa-hospital"></i> Appointment Form</h2>

<form action="process.php" method="POST">

<div class="mb-2">
<label><i class="fa-solid fa-user"></i> Patient Name</label>
<input type="text" name="name" class="form-control">
</div>

<div class="mb-2">
<label><i class="fa-solid fa-calendar"></i> Age</label>
<input type="number" name="age" class="form-control" min="1" max="120">
</div>

<div class="mb-2">
<label><i class="fa-solid fa-venus-mars"></i> Gender</label><br>
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
</div>

<div class="mb-2">
<label><i class="fa-solid fa-user-doctor"></i> Doctor</label>
<select name="doctor" class="form-control">
<option value="">Select</option>
<option>General Physician</option>
<option>Dentist</option>
<option>Cardiologist</option>
<option>Dermatologist</option>
</select>
</div>

<div class="mb-2">
<label><i class="fa-solid fa-calendar-days"></i> Date</label>
<input type="date" name="date" class="form-control">
</div>

<div class="mb-2">
<label><i class="fa-solid fa-notes-medical"></i> Symptoms</label>
<textarea name="symptoms" class="form-control"></textarea>
</div>

<button class="btn btn-primary w-100 mt-2"><i class="fa-solid fa-check"></i> Book Appointment</button>
<button type="reset" class="btn btn-danger w-100 mt-2"><i class="fa-solid fa-rotate"></i> Clear</button>

</form>

<hr>

<h5 class="text-center">Our Doctors</h5>

<table class="table table-bordered text-center">
<tr>
<th>Name</th><th>Specialization</th><th>Days</th>
</tr>
<tr><td>Dr. Ali</td><td>General Physician</td><td>Mon-Fri</td></tr>
<tr><td>Dr. Sara</td><td>Dentist</td><td>Tue-Thu</td></tr>
<tr><td>Dr. Ahmed</td><td>Cardiologist</td><td>Mon-Sat</td></tr>
</table>

</div>

</body>
</html>