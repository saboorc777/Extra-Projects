<?php
include '../config.php';

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = $_GET['id'];

/* Update booking status */
$conn->query("
    UPDATE bookings 
    SET booking_status='Confirmed', payment_status='Paid'
    WHERE id='$id'
");

/* Redirect back */
header("Location: bookings.php");
exit;
