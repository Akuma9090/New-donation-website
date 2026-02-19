<?php
include('includes/db.php');
session_start();

if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.html");
    exit();
}

$id = $_GET['id'];
$action = $_GET['action'];

if($action == 'approve' || $action == 'reject'){
    $stmt = $conn->prepare("UPDATE donations SET status=? WHERE id=?");
    $stmt->bind_param("si", $action, $id);
    $stmt->execute();
    $stmt->close();
} elseif($action == 'delete'){
    $stmt = $conn->prepare("DELETE FROM donations WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: manage_donations.php");
exit();
?>
