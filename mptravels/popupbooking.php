<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Popup Booking - MP Travels</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
  <style>
    body {
      background: #f9f9f9;
    }
    .booking-section {
      margin-top: 10px;
    }
  </style>
</head>

<body>

<!-- Booking Form Section -->
<section class="booking-section py-5" id="booking">
  <div class="container">
    <h2 class="text-center mb-4">Book Your Trip</h2>

    <div class="row justify-content-center">
      <div class="col-md-8">

        <form action="booking_process.php" method="POST" class="booking-form p-4 shadow rounded bg-white">
          <div class="row g-3">

            <div class="col-md-6">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Destination</label>
              <select class="form-select" name="destination" required>
                <option selected disabled>Choose...</option>
                <option>India</option>
                <option>Switzerland</option>
                <option>Maldives</option>
                <option>Dubai</option>
                <option>Thailand</option>
                <option>Singapore</option>
                <option>Paris</option>
                <option>Italy</option>
                <option>London</option>
                <option>USA</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Travel Date</label>
              <input type="date" name="travel_date" class="form-control" required>
            </div>

            <div class="col-md-12">
              <label class="form-label">Number of People</label>
              <input type="number" name="people" class="form-control" min="1" placeholder="e.g. 2" required>
            </div>

          </div>

          <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary px-5">Book Now</button>
          </div>

        </form>

      </div>
    </div>

  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
