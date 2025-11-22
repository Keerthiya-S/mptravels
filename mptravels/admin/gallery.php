<?php
// admin/gallery.php
include __DIR__ . '/../db_connect.php';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Gallery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .top-right { display:flex; justify-content:flex-end; margin-bottom:20px; }
    .card-img { height:180px; object-fit:cover; }
  </style>
</head>
<body class="p-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Gallery Management</h3>
      <div>
        <a href="upload_form.php" class="btn btn-success">+ Upload New</a>
      </div>
    </div>

    <div class="row">
      <?php
      $sql = "SELECT * FROM gallery ORDER BY id DESC";
      $res = mysqli_query($conn, $sql);
      if($res && mysqli_num_rows($res) > 0) {
        while($row = mysqli_fetch_assoc($res)) {
          $id = (int)$row['id'];
          $img = 'uploads/' . $row['image_name'];
      ?>
      <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
          <img src="../<?php echo htmlentities($img); ?>" class="card-img-top card-img" alt="">
          <div class="card-body text-center">
            <!-- Edit can be added later -->
            <!-- <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-sm btn-primary">Edit</a> -->
            <form action="delete_image.php" method="post" style="display:inline-block" onsubmit="return confirm('Delete this image?');">
              <input type="hidden" name="id" value="<?php echo $id; ?>">
              <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
          </div>
        </div>
      </div>
      <?php
        }
      } else {
        echo '<div class="col-12"><p>No images found.</p></div>';
      }
      ?>
    </div>
  </div>
</body>
</html>
