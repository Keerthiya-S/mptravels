<?php 
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TravelMate - Gallery</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="packages.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="gallery.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
  
</head>

<body>
<?php include 'popup_loader.php'; ?>


  <!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <div>
        <img src="images/mp-logo.png" alt="TravelMate Logo" class="logo img-fluid me-2">
        <a class="navbar-brand" href="#">MP Travels</a>
      </div>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>

          <!-- Dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link" href="packages.php">Packages</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="india.html">India</a></li>
              <li><a class="dropdown-item" href="switzerland.html">Switzerland</a></li>
              <li><a class="dropdown-item" href="maldives.html">Maldives</a></li>
              <li><a class="dropdown-item" href="dubai.html">Dubai</a></li>
              <li><a class="dropdown-item" href="thailand.html">Thailand</a></li>
              <li><a class="dropdown-item" href="singapore.html">Singapore</a></li>
              <li><a class="dropdown-item" href="paris.html">Paris</a></li>
              <li><a class="dropdown-item" href="italy.html">Italy</a></li>
              <li><a class="dropdown-item" href="london">London</a></li>
              <li><a class="dropdown-item" href="usa.html">USA</a></li>
            </ul>
          </li>

          <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
          <li class="nav-item"><a class="nav-link active" href="gallery.php">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- Hero Section -->
  <header class="packages-hero text-white text-center d-flex align-items-center" style="background-image:url('images/gallery-hero.jpeg');">
    <canvas id="canvas"></canvas>
    <div class="container">
      <h1 class="display-4" data-aos="fade-up">Explore Our Gallery</h1>
      <p class="lead" data-aos="fade-up">Choose your dream destination and start your journey today!</p>
      <a href="#gallery" class="btn btn-primary btn-lg" data-aos="fade-up">Explore Now</a>
    </div>
  </header>

  <!-- ======= Dynamic Gallery Section ======= -->
  <div class="gallery" id="gallery">
    <?php
    $res = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($res)) {
      $img = "uploads/" . $row['image_name'];
      echo "<img src='$img' alt='' data-aos='zoom-in'>";
    }
    ?>
  </div>
  <!-- ======= End Gallery Section ======= -->

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-row">
        <div class="footer-col" data-aos="fade-right">
          <img src="images/mp-logo.png" alt="mp Travels" class="footer-logo">
          <p>Best Travel, Tours and Car Services in South India. We offer special packages.</p>
          <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-whatsapp"></i></a>
          </div>
        </div>

        <div class="footer-col" data-aos="fade-right">
          <h4>Information</h4>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="packages.php">Packages</a></li>
            <li><a href="contact.php">Contact</a></li>
          </ul>
        </div>

        <div class="footer-col" data-aos="fade-right">
          <h4>Popular Packages</h4>
          <ul>
            <li><a href="maldives.html">Maldives</a></li>
            <li><a href="paris.html">Paris</a></li>
            <li><a href="dubai.html">Dubai</a></li>
            <li><a href="india.html">India</a></li>
          </ul>
        </div>

        <div class="footer-col" data-aos="fade-right">
          <h4>Official Info</h4>
          <p><strong>Head Office:</strong> 28 Muthuramalingapuram, 2nd Street, K. Pudur, Madurai-7.</p>
          <p><strong>Email:</strong> mptravelsmadurai@gmail.com</p>
          <p><strong>Phone:</strong> +91 9677519253, 6382073734</p>
        </div>
      </div>

      <hr>
      <div class="footer-bottom text-center">
        <p>&copy; <span id="year"></span> MP Travels. All Rights Reserved.</p>
      </div>
    </div>
  </footer>
<!-- ✅ WhatsApp Floating Button -->
  <a href="https://wa.me/919677519253" class="whatsapp-float" target="_blank" title="Chat with us on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>
  <!-- Scripts same as yours (not touched) -->
  <script>
    document.getElementById("year").textContent = new Date().getFullYear();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/index.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000,
      offset: 100,
      once: true,
    });
  </script>
  
  <script src="js/index.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000, // animation duration in ms
      offset: 100, // offset (in px) from the original trigger point
      once: true, // whether animation should happen only once
    });
  </script>
  
</body>

</html>
