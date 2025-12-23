<?php
require_once 'database.php';

$db = new Database();
$conn = $db->conn;
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$id = $_GET['id'];
$stmt =$conn->prepare("DELETE FROM users WHERE id= :id");
if($stmt->execute([':id'=>$id])){
    header("location :index.php");
    exit();
}
else{
    echo "Error deleting user .";

}
?>