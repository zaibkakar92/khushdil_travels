<?php
include "db.php";

$id = $_GET['id'];
$seat = $_GET['seat']; // e.g., 'front'

$seat_col = $seat . "_seat";
$name_col = $seat . "_name";
$phone_col = $seat . "_phone";
$img_col = $seat . "_img";

// Reset seat to free and clear passenger data
$sql = "UPDATE cars SET $seat_col='free', $name_col=NULL, $phone_col=NULL, $img_col=NULL WHERE id='$id'";
$conn->query($sql);

header("Location: admin_requests.php");
?>