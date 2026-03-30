<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Velocity Motors</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<nav class="navbar">
  <div class="container nav-inner">
    <div class="logo">Velocity<span>Motors</span></div>
    <div class="nav-links">
      <a href="#home">Home</a>
      <a href="#cars">Cars</a>
      <a href="#contact">Contact</a>
      <a href="admin/login.php">Admin</a>
    </div>
  </div>
</nav>

<section id="home" class="hero">
  <div class="container">
    <h1>Drive the <span>Future</span></h1>
    <p>Discover premium cars with performance, luxury, and innovation.</p>
    <a href="#cars" class="btn primary">Explore Cars</a>
  </div>
</section>

<section id="cars" class="section">
  <div class="container">
    <h2 class="center">Featured Cars</h2>

    <div class="grid-3">
      <?php
      $result = $conn->query("SELECT * FROM cars");
      while($row = $result->fetch_assoc()):
      ?>
      <div class="car-card">

        <img src="<?= $row['image']; ?>" alt="<?= $row['name']; ?>">

        <h3><?= $row['name']; ?></h3>
        <p class="type"><?= $row['type']; ?></p>

        <ul>
          <li><strong>Engine:</strong> <?= $row['engine']; ?></li>
          <li><strong>Power:</strong> <?= $row['power']; ?></li>
          <li><strong>Performance:</strong> <?= $row['acceleration']; ?></li>
          <li><strong>Fuel:</strong> <?= $row['fuel']; ?></li>
        </ul>

        <!-- ACTION BUTTONS -->
       <div class="car-actions">

  <a href="book.php?car_id=<?= $row['id']; ?>&car_name=<?= urlencode($row['name']); ?>"
     class="btn primary action-btn">
     Book Now
  </a>

  <a href="compare.php?car1=<?= $row['id']; ?>"
     class="btn primary action-btn">
      Compare
  </a>

</div>


      </div>
      <?php endwhile; ?>
    </div>

  </div>
</section>

<section id="contact" class="section">
  <div class="container small">
    <h2 class="center">Contact</h2>

    <form method="POST" class="form">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <textarea name="message" placeholder="Message / Booking Request" required></textarea>
      <button type="submit" class="btn primary">Send Request</button>
    </form>

    <?php
    if($_SERVER['REQUEST_METHOD']=='POST'){
      $name=$_POST['name'];
      $email=$_POST['email'];
      $message=$_POST['message'];
      $conn->query("INSERT INTO inquiries (name,email,message)
                    VALUES ('$name','$email','$message')");
      echo "<p class='success'>Thank you! Your request has been submitted.</p>";
    }
    ?>
  </div>
</section>

<footer class="footer">
  © 2026 Velocity Motors. All rights reserved.
</footer>

</body>
</html>
