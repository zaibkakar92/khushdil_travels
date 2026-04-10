<?php
include "db.php";

$id = $_POST['id'];
$driver = $_POST['driver'];
$departure = $_POST['departure']; // <-- Added departure variable
$front = $_POST['front'];
$back = $_POST['back'];
$middle = $_POST['middle'];
$whole = $_POST['whole'];

$frontSeat = $_POST['frontSeat'];
$backL = $_POST['backL'];
$backM = $_POST['backM'];
$backR = $_POST['backR'];
$wholeSeat = $_POST['wholeSeat'];

// ✅ IMPORTANT: DO NOT TOUCH route column

$sql = "UPDATE cars SET 
driver='$driver',
departure='$departure', /* <-- Added departure to the SQL query */
front_price='$front',
back_price='$back',
middle_price='$middle',
whole_price='$whole',
front_seat='$frontSeat',
backL_seat='$backL',
backM_seat='$backM',
backR_seat='$backR',
whole_seat='$wholeSeat'
WHERE id='$id'";

// 🔥 Debug (very important)
if(!$conn->query($sql)){
    die("ERROR: " . $conn->error);
}

echo "Updated";
?>