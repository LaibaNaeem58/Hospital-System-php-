<?php
session_start();

$users = [
    ['username'=>'patient1','password'=>'pass123','name'=>'Ahmad Ali'],
    ['username'=>'patient2','password'=>'pass456','name'=>'Sara Noor']
];

$error = "";

if(isset($_POST['login'])){

    $u = $_POST['username'];
    $p = $_POST['password'];

    foreach($users as $user){
        if($user['username'] == $u && $user['password'] == $p){

            $_SESSION['name'] = $user['name'];
            $_SESSION['visits'] = 0;

            header("Location: dashboard.php");
            exit();
        }
    }

    $error = "Invalid username or password!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(120deg,#dbeafe,#e0f2fe);
}
.card{
    width:350px;
    margin:120px auto;
    padding:20px;
    border-radius:15px;
    box-shadow:0 0 10px gray;
}
</style>
</head>

<body>

<div class="card">

<h3 class="text-center">🔐 Login</h3>

<?php if($error) echo "<p class='text-danger text-center'>$error</p>"; ?>

<form method="POST">

<input type="text" name="username" class="form-control mb-2" placeholder="Username">

<input type="password" name="password" class="form-control mb-2" placeholder="Password">

<button class="btn btn-primary w-100" name="login">Login</button>

</form>

</div>

</body>
</html>