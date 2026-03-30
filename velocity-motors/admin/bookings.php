<?php
include '../config.php';

/* Fetch all bookings */
$result = $conn->query("SELECT * FROM bookings ORDER BY booking_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin | Bookings</title>
<link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<div class="container">
  <h2 class="center">Car Bookings</h2>

  <table class="table">
    <tr>
      <th>ID</th>
      <th>Car</th>
      <th>Customer</th>
      <th>Dates</th>
      <th>Days</th>
      <th>Rent / Day</th>
      <th>Total</th>
      <th>Payment</th>
      <th>Slip</th>
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>

      <td><?= htmlspecialchars($row['car_name']) ?></td>

      <td>
        <?= htmlspecialchars($row['customer_name']) ?><br>
        <small><?= htmlspecialchars($row['email']) ?></small><br>
        <small><?= htmlspecialchars($row['phone']) ?></small>
      </td>

      <td>
        <?= $row['start_date'] ?? '-' ?>
        <br> to <br>
        <?= $row['end_date'] ?? '-' ?>
      </td>

      <td><?= $row['days'] ?? '-' ?></td>

      <td>
        Rs <?= isset($row['rent_per_day']) ? number_format($row['rent_per_day']) : 0 ?>
      </td>

      <td>
        <strong>
          Rs <?= isset($row['total_amount']) ? number_format($row['total_amount']) : 0 ?>
        </strong>
      </td>

      <td>
        <?= $row['payment_method'] ?? 'N/A' ?><br>
        <small><?= $row['payment_status'] ?? 'Unpaid' ?></small>
      </td>

      <td>
        <?php if (!empty($row['payment_slip'])): ?>
          <a class="btn"
             href="../uploads/<?= $row['payment_slip'] ?>"
             target="_blank">
             View Slip
          </a>
        <?php else: ?>
          —
        <?php endif; ?>
      </td>

      <td>
        <strong><?= $row['booking_status'] ?? 'Pending' ?></strong>
      </td>

      <td>
        <?php if (($row['booking_status'] ?? 'Pending') === 'Pending'): ?>
          <a class="btn primary"
             href="confirm_booking.php?id=<?= $row['id'] ?>"
             onclick="return confirm('Confirm this booking?')">
             Confirm
          </a>
        <?php else: ?>
          <a class="btn"
             href="invoice.php?id=<?= $row['id'] ?>">
             Invoice
          </a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

</body>
</html>
