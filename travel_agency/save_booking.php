<?php
ob_start();   // VERY IMPORTANT

include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$destination = $_POST['destination'];
$date = $_POST['travel_date'];

$sql = "INSERT INTO bookings (name, email, destination, travel_date)
        VALUES ('$name', '$email', '$destination', '$date')";

mysqli_query($conn, $sql);

header("Location: thankyou.php");
exit;
