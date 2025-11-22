<?php
include '../db_connect.php';

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM packages_popup WHERE id=$id");
$data = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Popup</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
  <h2>Edit Popup</h2>

  <form action="update_popup.php" method="POST" enctype="multipart/form-data" class="p-4 shadow bg-white rounded">
  
    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

    <label>Current Image</label><br>
    <img src="../uploads/<?php echo $data['image']; ?>" width="200" class="mb-3">

    <label>Change Image (optional)</label>
    <input type="file" name="image" class="form-control">

    <label class="mt-3">Description</label>
    <textarea name="description" class="form-control" rows="4" required><?php echo $data['description']; ?></textarea>

    <button class="btn btn-primary mt-3">Update</button>

  </form>
</div>

</body>
</html>
