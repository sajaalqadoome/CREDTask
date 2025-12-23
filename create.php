<?php
require_once 'database.php';

$db = new Database();
$conn = $db->conn;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];

    // استخدام prepared statement مع PDO
    $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (:name, :email)");
    
    if ($stmt->execute([':name' => $name, ':email' => $email])) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error inserting user.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create User</title>
</head>
<body>
    <h2>Create New User</h2>
    <form action="create.php" method="post">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit">Add User</button>
    </form>
</body>
</html>
