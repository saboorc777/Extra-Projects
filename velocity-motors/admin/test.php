<?php
include '../config.php';

$res = $conn->query("SELECT * FROM admin");

if($res){
    while($row = $res->fetch_assoc()){
        echo "Username: ".$row['username']."<br>";
        echo "Password: ".$row['password']."<br>";
    }
} else {
    echo "❌ Query failed";
}
?>
