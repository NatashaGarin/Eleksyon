<?php 
include 'db.php';

// Check if ID exists
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // ✅ Delete user
    $conn->query("DELETE FROM users WHERE id=$id");

    // ✅ Reorder IDs
    $result = $conn->query("SELECT id FROM users ORDER BY id");

    $newId = 1;
    while($row = $result->fetch_assoc()){
        $oldId = $row['id'];
        $conn->query("UPDATE users SET id=$newId WHERE id=$oldId");
        $newId++;
    }

    // ✅ Reset AUTO_INCREMENT
    $conn->query("ALTER TABLE users AUTO_INCREMENT = 1");
}

// Redirect back
header("Location: dashboard.php");
exit;
?>