<?php include 'config.php'; ?>
<link rel="stylesheet" href="css/styles.css">
<div class="auth-box">
<form method="POST">
<h2>User Registration</h2>
<input name="name" placeholder="Name" required>
<input name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button class="btn primary">Register</button>
</form>
</div>
<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
$hash=password_hash($_POST['password'],PASSWORD_DEFAULT);
$conn->query("INSERT INTO users (name,email,password) VALUES ('$_POST[name]','$_POST[email]','$hash')");
header('Location: login.php');
}
?>