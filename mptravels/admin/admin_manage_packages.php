<?php include '../db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Packages Popup</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
  <h2 class="mb-4">Manage Packages Popup</h2>

  <!-- Upload Form -->
  <form action="upload_package.php" method="POST" enctype="multipart/form-data" class="p-4 shadow rounded bg-white mb-5">
    <h4>Add Popup Content</h4>

    <label class="mt-3">Package Image</label>
    <input type="file" name="image" class="form-control" required>

    <label class="mt-3">Description</label>
    <textarea name="description" class="form-control" rows="4" required></textarea>

    <button class="btn btn-primary mt-3">Upload</button>
  </form>

  <h4 class="mb-3">Uploaded Popups</h4>

  <!-- Show Existing Records -->
  <div class="row">
    <?php
      $res = mysqli_query($conn, "SELECT * FROM packages_popup ORDER BY id DESC");
      while($row = mysqli_fetch_assoc($res)) {
    ?>
    <div class="col-md-4 mb-4">
      <div class="card shadow-sm">
        <img src="../uploads/<?php echo $row['image']; ?>" class="card-img-top" style="height:200px;object-fit:cover;">
        <div class="card-body">
          <p><?php echo $row['description']; ?></p>

          <!-- EDIT & DELETE BUTTONS -->
          <div class="d-flex justify-content-between mt-3">

            <!-- Edit -->
            <a href="edit_popup.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

            <!-- Delete -->
            <a href="delete_popup.php?id=<?php echo $row['id']; ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Are you sure you want to delete this popup?');">
               Delete
            </a>

          </div>
        </div>
      </div>
    </div>
    <?php } ?>
  </div>

</div>

</body>
</html>
