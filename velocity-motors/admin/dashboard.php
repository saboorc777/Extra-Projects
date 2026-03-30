<?php


ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

include '../config.php';
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
 <link rel="stylesheet" href="css/styles.css">

<title>Admin Dashboard</title>
</head>
<body>

<div class="container">
<h2>Admin Dashboard</h2>

<a href="add_car.php" class="btn">Add New Car</a>
<a href="inquiries.php" class="btn">View Inquiries</a>
<a href="logout.php" class="btn">Logout</a>
<a href="bookings.php" class="btn">Bookings</a>


<table class="table">
<tr><th>Name</th><th>Type</th><th>Action</th></tr>

<?php
$res = $conn->query("SELECT * FROM cars");
while($row = $res->fetch_assoc()):
?>
<tr>
  <td><?php echo $row['name']; ?></td>
  <td><?php echo $row['type']; ?></td>
  <td>
    <a href="edit_car.php?id=<?php echo $row['id']; ?>">Edit</a> |
    <a href="delete_car.php?id=<?php echo $row['id']; ?>">Delete</a>
  </td>
</tr>
<?php endwhile; ?>

</table>
</div>


<script>
try {
    const navType = performance.getEntriesByType("navigation")[0].type;
    if (navType === "reload") {
        window.location.href = "logout.php";
    }
} catch (e) {
    console.log("Navigation check not supported");
}
</script>

</body>
</html>



