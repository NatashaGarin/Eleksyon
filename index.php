<?php include 'db.php'; session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card p-4 shadow" style="max-width:400px;margin:auto;">

<h3 class="text-center text-primary">Login</h3>

<form method="POST">
<input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>

<button class="btn btn-success w-100" name="login">Login</button>
</form>

<!-- MESSAGE -->
<p class="mt-3 text-center">
Don't have an account? 
<a href="register.php">Register here</a>
</p>

<?php
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        if(password_verify($pass, $row['password'])){
            $_SESSION['user'] = $row['id'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<div class='alert alert-danger mt-2'>Wrong password!</div>";
        }
    } else {
        echo "<div class='alert alert-danger mt-2'>User not found!</div>";
    }
}
?>

</div>
</div>

</body>
</html>