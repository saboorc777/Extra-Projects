<?php
include 'config.php';

$car1 = $_GET['car1'] ?? '';
$car2 = $_GET['car2'] ?? '';

$data1 = null;
$data2 = null;

if ($car1) {
    $res1 = $conn->query("SELECT * FROM cars WHERE id='$car1'");
    $data1 = $res1->fetch_assoc();
}

if ($car2) {
    $res2 = $conn->query("SELECT * FROM cars WHERE id='$car2'");
    $data2 = $res2->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Compare Cars | Velocity Motors</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- MAIN CSS -->
<link rel="stylesheet" href="css/styles.css">

<!-- COMPARE PAGE CSS -->
<style>
.compare-form-wrap{
  max-width:900px;
  margin:80px auto;
  padding:40px;
  background:#111827;
  border-radius:24px;
  border:1px solid rgba(255,255,255,.08);
}
.compare-title{text-align:center;font-size:36px;margin-bottom:10px}
.compare-sub{text-align:center;color:#9ca3af;margin-bottom:40px}

.compare-form{
  display:grid;
  grid-template-columns:1fr auto 1fr;
  gap:30px;
  align-items:end;
}

.select-box label{
  display:block;
  margin-bottom:8px;
  color:#9ca3af;
}
.select-box select{
  width:100%;
  padding:14px;
  border-radius:14px;
  background:#0b0d12;
  color:#e5e7eb;
  border:1px solid rgba(255,255,255,.1);
}

.vs{
  font-size:28px;
  font-weight:900;
  color:#6366f1;
  align-self:center;
}

.compare-btn{
  grid-column:1/-1;
  margin-top:30px;
  padding:16px;
  font-size:16px;
  border-radius:18px;
  background:#6366f1;
  color:#fff;
  border:none;
  cursor:pointer;
}

.compare-box{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:30px;
  margin-top:60px;
}

.compare-card{
  background:#111827;
  padding:20px;
  border-radius:20px;
  border:1px solid rgba(255,255,255,.08);
}

.compare-card img{
  width:100%;
  border-radius:14px;
  margin-bottom:15px;
}

.compare-card h3{
  text-align:center;
  color:#6366f1;
}

.compare-table{
  width:100%;
  border-collapse:collapse;
  margin-top:15px;
}
.compare-table td{
  padding:10px;
  border-bottom:1px solid rgba(255,255,255,.08);
}

@media(max-width:768px){
  .compare-form{grid-template-columns:1fr}
  .compare-box{grid-template-columns:1fr}
  .vs{text-align:center}
}
</style>
</head>

<body>

<div class="container">

  <!-- COMPARE FORM -->
  <div class="compare-form-wrap">
    <h2 class="compare-title">Compare Cars</h2>
    <p class="compare-sub">Select two cars and compare their features</p>

    <form method="GET" class="compare-form">

      <div class="select-box">
        <label>First Car</label>
        <select name="car1" required>
          <option value="">Select Car</option>
          <?php
          $cars = $conn->query("SELECT * FROM cars");
          while($c = $cars->fetch_assoc()):
          ?>
          <option value="<?= $c['id'] ?>" <?= ($car1==$c['id'])?'selected':'' ?>>
            <?= $c['name'] ?>
          </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="vs">VS</div>

      <div class="select-box">
        <label>Second Car</label>
        <select name="car2" required>
          <option value="">Select Car</option>
          <?php
          $cars2 = $conn->query("SELECT * FROM cars");
          while($c = $cars2->fetch_assoc()):
          ?>
          <option value="<?= $c['id'] ?>" <?= ($car2==$c['id'])?'selected':'' ?>>
            <?= $c['name'] ?>
          </option>
          <?php endwhile; ?>
        </select>
      </div>

      <button class="compare-btn">Compare Now</button>
    </form>
  </div>

  <!-- COMPARISON RESULT -->
  <?php if($data1 && $data2): ?>
  <div class="compare-box">

    <div class="compare-card">
      <img src="<?= $data1['image'] ?>">
      <h3><?= $data1['name'] ?></h3>
      <table class="compare-table">
        <tr><td>Engine</td><td><?= $data1['engine'] ?></td></tr>
        <tr><td>Power</td><td><?= $data1['power'] ?></td></tr>
        <tr><td>Performance</td><td><?= $data1['acceleration'] ?></td></tr>
        <tr><td>Fuel</td><td><?= $data1['fuel'] ?></td></tr>
        <tr><td>Rent / Day</td><td>Rs <?= $data1['rent_per_day'] ?></td></tr>
      </table>
    </div>

    <div class="compare-card">
      <img src="<?= $data2['image'] ?>">
      <h3><?= $data2['name'] ?></h3>
      <table class="compare-table">
        <tr><td>Engine</td><td><?= $data2['engine'] ?></td></tr>
        <tr><td>Power</td><td><?= $data2['power'] ?></td></tr>
        <tr><td>Performance</td><td><?= $data2['acceleration'] ?></td></tr>
        <tr><td>Fuel</td><td><?= $data2['fuel'] ?></td></tr>
        <tr><td>Rent / Day</td><td>Rs <?= $data2['rent_per_day'] ?></td></tr>
      </table>
    </div>

  </div>
  <?php endif; ?>

</div>

</body>
</html>
