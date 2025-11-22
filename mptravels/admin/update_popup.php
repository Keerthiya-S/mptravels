<?php
include '../db_connect.php';

$id = $_POST['id'];
$desc = $_POST['description'];

$updateImage = "";

if (!empty($_FILES['image']['name'])) {

    // Fetch old image
    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM packages_popup WHERE id=$id"));
    $oldImage = "../uploads/" . $old['image'];

    if (file_exists($oldImage)) {
        unlink($oldImage);
    }

    // Upload new image
    $newName = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/$newName");

    $updateImage = ", image='$newName'";
}

mysqli_query($conn, "UPDATE packages_popup SET description='$desc' $updateImage WHERE id=$id");

header("Location: admin_manage_packages.php");
exit;
?>
