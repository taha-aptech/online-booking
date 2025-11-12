<?php
// Database Connection
$conn = mysqli_connect("localhost", "root", "", "online-booking");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
