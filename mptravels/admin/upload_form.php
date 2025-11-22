<?php
// admin/upload_form.php
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Upload Image</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h3>Upload New Gallery Image</h3>

    <form action="upload_image.php" method="post" enctype="multipart/form-data" class="mt-3">
      <div class="mb-3 w-50">
        <input type="file" name="image" class="form-control" accept="image/*" required>
      </div>
      <button type="submit" name="upload" class="btn btn-success">Upload</button>
      <a href="gallery.php" class="btn btn-secondary">Back</a>
    </form>
  </div>
</body>
</html>
