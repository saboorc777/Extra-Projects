<?php session_start(); if(!isset($_SESSION['admin'])) header('Location: login.php'); include '../config.php'; ?>
<link rel="stylesheet" href="../css/styles.css">
<div class="container">
<h2>Contact / Booking Messages</h2>
<a href="dashboard.php" class="btn">Back to Dashboard</a>
<table class="table">
<tr><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr>
<?php $res=$conn->query("SELECT * FROM inquiries ORDER BY created_at DESC"); while($row=$res->fetch_assoc()): ?>
<tr>
  <td><?php echo $row['name']; ?></td>
  <td><?php echo $row['email']; ?></td>
  <td><?php echo $row['message']; ?></td>
  <td><?php echo $row['created_at']; ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
