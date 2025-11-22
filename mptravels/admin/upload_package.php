<?php
include '../db_connect.php';

$desc = $_POST['description'];
$image = $_FILES['image']['name'];
$path = "../uploads/" . $image;

move_uploaded_file($_FILES['image']['tmp_name'], $path);

mysqli_query($conn, "INSERT INTO packages_popup (image, description) VALUES ('$image', '$desc')");

echo "<script>alert('Popup content added!'); window.location='admin_manage_packages.php';</script>";
?>
