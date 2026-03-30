<?php
include '../config.php';

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM cars WHERE id=$id");
$car = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name  = $_POST['name'];
    $type  = $_POST['type'];
    $engine = $_POST['engine'];
    $power  = $_POST['power'];
    $acc    = $_POST['acceleration'];
    $fuel   = $_POST['fuel'];
    $img    = $_POST['image'];
    $rent   = $_POST['rent_per_day'];   // ✅ GET RENT

    $conn->query("
        UPDATE cars SET
        name='$name',
        type='$type',
        engine='$engine',
        power='$power',
        acceleration='$acc',
        fuel='$fuel',
        image='$img',
        rent_per_day='$rent'      -- ✅ UPDATE RENT
        WHERE id=$id
    ");

    header('Location: dashboard.php');
    exit;
}
?>

<link rel="stylesheet" href="../css/styles.css">

<div class="auth-box">
<form method="POST">
  <h2>Edit Car</h2>

  <input name="name" value="<?= $car['name'] ?>" required>
  <input name="type" value="<?= $car['type'] ?>" required>
  <input name="engine" value="<?= $car['engine'] ?>" required>
  <input name="power" value="<?= $car['power'] ?>" required>
  <input name="acceleration" value="<?= $car['acceleration'] ?>" required>
  <input name="fuel" value="<?= $car['fuel'] ?>" required>

  <label>Rent Per Day (Rs)</label>
  <input type="number"
         name="rent_per_day"
         value="<?= $car['rent_per_day'] ?>"   <!-- ✅ SHOW OLD VALUE -->
         required>

  <input name="image" value="<?= $car['image'] ?>" required>

  <button type="submit" class="btn primary">
      Update Car
  </button>
</form>
</div>
