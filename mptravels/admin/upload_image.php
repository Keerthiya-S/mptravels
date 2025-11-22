<?php
// admin/upload_image.php
include __DIR__ . '/../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $uploads_dir = __DIR__ . '/../uploads/';
    if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0755, true);

    $tmp = $_FILES['image']['tmp_name'];
    $original = basename($_FILES['image']['name']);
    // create unique name
    $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $original);
    $target = $uploads_dir . $filename;

    // Basic validation: size & type
    $maxSize = 5 * 1024 * 1024; // 5MB
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $tmp);
    finfo_close($finfo);
    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];

    if ($_FILES['image']['size'] > $maxSize) {
        die("File too large. Max 5MB.");
    }
    if (!in_array($mime, $allowed)) {
        die("Invalid file type.");
    }

    if (move_uploaded_file($tmp, $target)) {
        $name_for_db = mysqli_real_escape_string($conn, $filename);
        $q = "INSERT INTO gallery (image_name) VALUES ('$name_for_db')";
        mysqli_query($conn, $q);
        header("Location: gallery.php");
        exit;
    } else {
        echo "Upload failed.";
    }
} else {
    header("Location: upload_form.php");
    exit;
}
