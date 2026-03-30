<?php include 'config.php'; ?>
<link rel="stylesheet" href="css/styles.css">
<div class="auth-box">
<form method="POST">
<h2>User Login</h2>
<input name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button class="btn primary">Login</button>
</form>
<p>New user? <a href="register.php">Register</a></p>
</div>
<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
$res=$conn->query("SELECT * FROM users WHERE email='$_POST[email]'");
if($res->num_rows>0){
$row=$res->fetch_assoc();
if(password_verify($_POST['password'],$row['password'])){
$_SESSION['user']=$row['name']; header('Location: index.php');
}
}
}
?>