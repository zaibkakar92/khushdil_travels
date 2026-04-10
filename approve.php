<?php
include "db.php";

$id = $_GET['id'];
$seat = $_GET['seat']; // e.g., 'front'

// Corrected from _status to _seat
$seat_col = $seat . "_seat"; 

$conn->query("UPDATE cars SET $seat_col='booked' WHERE id='$id'");

header("Location: admin_requests.php");
?>