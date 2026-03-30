<?php
include '../config.php';

$id = $_GET['id'];
$b = $conn->query("SELECT * FROM bookings WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Invoice</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<div class="auth-box">
  <h2 class="center">Booking Invoice</h2>

  <p><strong>Invoice ID:</strong> INV-<?= $b['id'] ?></p>
  <p><strong>Customer:</strong> <?= $b['customer_name'] ?></p>
  <p><strong>Email:</strong> <?= $b['email'] ?></p>
  <p><strong>Car:</strong> <?= $b['car_name'] ?></p>
  <p><strong>Date:</strong> <?= $b['booking_date'] ?></p>

  <hr>

  <p><strong>Status:</strong> Confirmed</p>
  <p><strong>Total:</strong> Contact showroom</p>

  <br>
  <button onclick="window.print()" class="btn primary">Print Invoice</button>
</div>

</body>
</html>
