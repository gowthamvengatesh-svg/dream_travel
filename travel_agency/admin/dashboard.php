<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include "../db.php";
?>

<h2>Admin Dashboard</h2>
<a href="logout.php">Logout</a>

<h3>Bookings</h3>
<table border="1" cellpadding="10">
<tr>
<th>Name</th><th>Email</th><th>Destination</th><th>Date</th>
</tr>

<?php
$b = mysqli_query($conn, "SELECT * FROM bookings");
while ($row = mysqli_fetch_assoc($b)) {
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['destination']}</td>
        <td>{$row['travel_date']}</td>
    </tr>";
}
?>
</table>

<h3>Contact Messages</h3>
<table border="1" cellpadding="10">
<tr>
<th>Name</th><th>Email</th><th>Message</th>
</tr>

<?php
$c = mysqli_query($conn, "SELECT * FROM contacts");
while ($row = mysqli_fetch_assoc($c)) {
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['message']}</td>
    </tr>";
}
?>
</table>
