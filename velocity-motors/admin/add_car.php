<?php
include '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name   = $_POST['name'];
    $type   = $_POST['type'];
    $engine = $_POST['engine'];
    $power  = $_POST['power'];
    $acc    = $_POST['acceleration'];
    $fuel   = $_POST['fuel'];
    $img    = $_POST['image'];
    $rent   = $_POST['rent_per_day'];   // ✅ GET RENT

    $conn->query("
        INSERT INTO cars
        (name, type, engine, power, acceleration, fuel, image, rent_per_day)
        VALUES
        ('$name', '$type', '$engine', '$power', '$acc', '$fuel', '$img', '$rent')
    ");

    header('Location: dashboard.php');
    exit;
}
?>

<link rel="stylesheet" href="../css/styles.css">

<div class="auth-box">
<form method="POST">
  <h2>Add Car</h2>

  <input name="name" placeholder="Car Name" required>
  <input name="type" placeholder="Type" required>
  <input name="engine" placeholder="Engine" required>
  <input name="power" placeholder="Power" required>
  <input name="acceleration" placeholder="Performance" required>
  <input name="fuel" placeholder="Fuel" required>

  <label>Rent Per Day (Rs)</label>
  <input type="number" name="rent_per_day" required>

  <input name="image" placeholder="Image URL" required>

  <button type="submit" class="btn primary">
      Add Car
  </button>
</form>
</div>
