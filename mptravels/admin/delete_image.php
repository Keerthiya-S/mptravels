<?php
// admin/delete_image.php
include __DIR__ . '/../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    // get filename
    $q = "SELECT image_name FROM gallery WHERE id = $id LIMIT 1";
    $res = mysqli_query($conn, $q);
    if ($res && mysqli_num_rows($res) === 1) {
        $row = mysqli_fetch_assoc($res);
        $filename = $row['image_name'];
        $path = __DIR__ . '/../uploads/' . $filename;

        if (file_exists($path)) {
            unlink($path);
        }

        mysqli_query($conn, "DELETE FROM gallery WHERE id = $id");
    }
}
header("Location: gallery.php");
exit;
