<?php
include 'config.php';

/* ===== GET CAR DATA ===== */
$car_id = $_GET['car_id'] ?? '';
$car = null;

if ($car_id) {
    $res = $conn->query("SELECT * FROM cars WHERE id='$car_id'");
    $car = $res->fetch_assoc();
}

$success = false;

/* ===== HANDLE BOOKING ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $car_id   = $_POST['car_id'];
    $car_name = $_POST['car_name'];
    $rent     = $_POST['rent_per_day'];

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];

    $start    = $_POST['start_date'];
    $end      = $_POST['end_date'];

    $payment  = $_POST['payment_method'];

    /* ===== PAYMENT SLIP UPLOAD ===== */
    $slip = '';
    if (!empty($_FILES['payment_slip']['name'])) {
        $slip = time().'_'.$_FILES['payment_slip']['name'];
        move_uploaded_file(
            $_FILES['payment_slip']['tmp_name'],
            'uploads/'.$slip
        );
    }

    /* ===== CALCULATE DAYS & TOTAL ===== */
    $days = (strtotime($end) - strtotime($start)) / 86400 + 1;
    if ($days < 1) $days = 1;

    $total = $days * $rent;

    /* ===== SAVE BOOKING ===== */
    $conn->query("
        INSERT INTO bookings
        (car_id, car_name, customer_name, email, phone,
         start_date, end_date, days, rent_per_day, total_amount,
         payment_method, payment_slip)
        VALUES
        ('$car_id','$car_name','$name','$email','$phone',
         '$start','$end','$days','$rent','$total',
         '$payment','$slip')
    ");

    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Car</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>

<div class="auth-box">
  <h2 class="center">Book Car</h2>

  <?php if ($success): ?>
    <p class="success">
      ✅ Booking submitted successfully!  
      <br>Admin confirmation ke baad aap ko email milegi.
    </p>
  <?php endif; ?>

  <?php if ($car): ?>
  <form method="POST" enctype="multipart/form-data" class="form">

    <input type="hidden" name="car_id" value="<?= $car['id'] ?>">
    <input type="hidden" name="rent_per_day" value="<?= $car['rent_per_day'] ?>">

    <label>Car</label>
    <input type="text" name="car_name" value="<?= $car['name'] ?>" readonly>

    <label>Rent Per Day</label>
    <input type="text" value="Rs <?= number_format($car['rent_per_day']) ?>" readonly>

    <label>From Date</label>
    <input type="date" id="start_date" name="start_date" required>

    <label>To Date</label>
    <input type="date" id="end_date" name="end_date" required>

    <p><strong>Total Rent:</strong> Rs <span id="total">0</span></p>

    <label>Your Name</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Phone</label>
    <input type="text" name="phone" required>

    <label>Payment Method</label>
    <select name="payment_method" id="payment_method" required>
      <option value="">Select Payment</option>
      <option value="Cash">Cash</option>
      <option value="JazzCash">JazzCash</option>
      <option value="Bank">Bank Transfer</option>
    </select>

    <!-- PAYMENT INFO -->
    <div id="paymentInfo" style="display:none;">
      <p id="paymentText"></p>

      <label>Upload Payment Slip</label>
      <input type="file" name="payment_slip" accept="image/*">
    </div>

    <button type="submit" class="btn primary">
      Confirm Booking
    </button>
  </form>
  <?php endif; ?>
</div>

<script>
const rent = <?= (int)$car['rent_per_day'] ?>;
const start = document.getElementById('start_date');
const end = document.getElementById('end_date');
const total = document.getElementById('total');

function calculateTotal(){
  if(start.value && end.value){
    let d1 = new Date(start.value);
    let d2 = new Date(end.value);
    let days = (d2 - d1) / (1000*60*60*24) + 1;
    if(days > 0){
      total.innerText = days * rent;
    }
  }
}
start.addEventListener('change', calculateTotal);
end.addEventListener('change', calculateTotal);

/* PAYMENT METHOD LOGIC */
const method = document.getElementById('payment_method');
const info = document.getElementById('paymentInfo');
const text = document.getElementById('paymentText');

method.addEventListener('change', () => {
  info.style.display = 'none';
  text.innerHTML = '';

  if(method.value === 'JazzCash'){
    info.style.display = 'block';
    text.innerHTML = 'Send payment to <strong>JazzCash: 0300-1234567</strong>';
  }

  if(method.value === 'Bank'){
    info.style.display = 'block';
    text.innerHTML = 'Bank Account: <strong>HBL 1234-567890-01</strong>';
  }
});
</script>

</body>
</html>
