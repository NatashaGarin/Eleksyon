<?php
include 'db.php';

$id = $_GET['id'] ?? 0; // default 0 if not set

// Fetch existing user data
$result = $conn->query("SELECT * FROM users WHERE id=$id");
$row = $result->fetch_assoc();

if (!$row) {
    echo "User not found!";
    exit;
}

// Handle form submission
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];

    $conn->query("UPDATE users SET name='$name', lastname='$lastname', email='$email' WHERE id=$id");
    header("Location: dashboard.php");
    exit;
}
?>

<div class="container mt-5">
    <h2>Edit User</h2>

    <form method="POST">
    <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
    <input type="text" name="lastname" value="<?= htmlspecialchars($row['lastname']) ?>" required>
    <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>
    <button type="submit" name="update">Update</button>
</form>
</div>