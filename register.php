<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- ONLY BLUE ADD STUDENT BUTTON -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#studentModal">
        + Add Student
    </button>

    <?php
    if(isset($_POST['register'])){
        $name = $_POST['name'];
        $lastname = $_POST['lastname'];
        $email = $_POST['email'];
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $conn->query("INSERT INTO users (name, lastname, email, password) 
                      VALUES ('$name','$lastname','$email','$pass')");

        echo "<div class='alert alert-success'>Student Added Successfully!</div>";
    }
    ?>

</div>

<!-- ================= POPUP MODAL ================= -->
<div class="modal fade" id="studentModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content p-4 shadow">

      <h4 class="text-primary mb-3">Add Student</h4>

      <form method="POST">

        <input class="form-control mb-2" type="text" name="name" placeholder="First Name" required>

        <input class="form-control mb-2" type="text" name="lastname" placeholder="Last Name" required>

        <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>

        <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>

        <button class="btn btn-primary w-100" name="register">Save Student</button>

      </form>

    </div>
  </div>
</div>

<!-- Bootstrap JS (IMPORTANT FOR POPUP) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>