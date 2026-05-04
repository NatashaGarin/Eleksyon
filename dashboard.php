<?php 
include 'db.php'; 
session_start();

if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}

// ================= UPDATE USER =================
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE users SET name=?, lastname=?, email=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $lastname, $email, $id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}

// ================= ADD USER =================
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, lastname, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $lastname, $email, $pass);
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #e8f5fd;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

h2 {
    background: linear-gradient(90deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.table {
    background-color: #fff;
    border-radius: 12px;
    overflow: hidden;
}

.table thead {
    background-color: #667eea;
    color: white;
}
</style>
</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4">Student Dashboard</h2>

<!-- TOP BUTTONS -->
<div class="d-flex justify-content-between mb-3">
    <a href="logout.php" class="btn btn-danger">Logout</a>

    <!-- ONLY ONE BLUE ADD BUTTON -->
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        + Add Student
    </button>
</div>

<!-- SEARCH -->
<form method="GET" class="mb-4">
    <div class="input-group" style="max-width: 400px;">
        <input type="text" name="search" class="form-control" placeholder="Search name">
        <button class="btn btn-primary">Search</button>
    </div>
</form>

<?php
$search = $_GET['search'] ?? '';

$stmt = $conn->prepare("SELECT * FROM users WHERE name LIKE ? OR lastname LIKE ? OR email LIKE ?");
$searchParam = "%$search%";
$stmt->bind_param("sss", $searchParam, $searchParam, $searchParam);
$stmt->execute();
$result = $stmt->get_result();
?>

<table class="table table-striped table-bordered text-center">
<thead>
<tr>
<th>ID</th>
<th>First Name</th>
<th>Last Name</th>
<th>Email</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['lastname'] ?></td>
<td><?= $row['email'] ?></td>
<td>

<!-- EDIT -->
<button class="btn btn-warning btn-sm editBtn"
data-id="<?= $row['id'] ?>"
data-name="<?= $row['name'] ?>"
data-lastname="<?= $row['lastname'] ?>"
data-email="<?= $row['email'] ?>"
data-bs-toggle="modal"
data-bs-target="#editModal">
Edit
</button>

<!-- DELETE -->
<a class="btn btn-danger btn-sm" 
href="delete.php?id=<?= $row['id'] ?>" 
onclick="return confirm('Delete?')">
Delete
</a>

</td>
</tr>
<?php } ?>

</tbody>
</table>

</div>

<!-- ================= ADD MODAL ================= -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content p-3">

      <form method="POST">

        <div class="modal-header">
          <h5 class="modal-title">Add Student</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input class="form-control mb-2" type="text" name="name" placeholder="First Name" required>
          <input class="form-control mb-2" type="text" name="lastname" placeholder="Last Name" required>
          <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
        </div>

        <div class="modal-footer">
          <button class="btn btn-primary" name="add">Save</button>
        </div>

      </form>

    </div>
  </div>
</div>

<!-- ================= EDIT MODAL ================= -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content p-3">

      <form method="POST">

        <div class="modal-header">
          <h5 class="modal-title">Edit Student</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <input type="hidden" name="id" id="edit_id">

          <input class="form-control mb-2" type="text" name="name" id="edit_name" required>

          <input class="form-control mb-2" type="text" name="lastname" id="edit_lastname" required>

          <input class="form-control mb-2" type="email" name="email" id="edit_email" required>

        </div>

        <div class="modal-footer">
          <button class="btn btn-primary" name="update">Update</button>
        </div>

      </form>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.editBtn').forEach(button => {
    button.addEventListener('click', function () {
        document.getElementById('edit_id').value = this.dataset.id;
        document.getElementById('edit_name').value = this.dataset.name;
        document.getElementById('edit_lastname').value = this.dataset.lastname;
        document.getElementById('edit_email').value = this.dataset.email;
    });
});
</script>

</body>
</html>