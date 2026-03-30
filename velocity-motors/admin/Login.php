<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include '../config.php';

$error = "";

// Agar already login hai to dashboard par bhej do
if(isset($_SESSION['admin'])){
    header("Location: dashboard.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Admin record fetch karo
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res && $res->num_rows > 0){

        $row = $res->fetch_assoc();

        // Hashed password verify
        if(password_verify($password, $row['password'])){
            $_SESSION['admin'] = true;   // 👈 ye dashboard.php check karta hai
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "❌ Wrong Password";
        }

    } else {
        $error = "❌ No Admin user ";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../css/styles.css">
     <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<div class="auth-box">
    <form method="POST">
        <h2>Admin Login</h2>

        <?php if($error != ""): ?>
            <p style="color:red; text-align:center;"><?php echo $error; ?></p>
        <?php endif; ?>

        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" class="btn primary">Login</button>
    </form>
</div>

</body>
</html>
