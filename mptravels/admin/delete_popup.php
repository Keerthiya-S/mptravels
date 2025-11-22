<?php
include '../db_connect.php';

$id = $_GET['id'];

// Fetch image name
$res = mysqli_query($conn, "SELECT image FROM packages_popup WHERE id=$id");
$row = mysqli_fetch_assoc($res);

$image = $row['image'];
$path = "../uploads/$image";

// Delete from database
mysqli_query($conn, "DELETE FROM packages_popup WHERE id=$id");

// Delete file from folder
if (file_exists($path)) {
    unlink($path);
}

header("Location: admin_manage_packages.php");
exit;
?>
