<?php
session_start();
include "db.php";

// Kick them out if they aren't logged in
if (!isset($_SESSION['mobile'])) {
    die("You must be logged in to book a seat.");
}

$userMobile = $_SESSION['mobile'];

// Verify they aren't blocked right before inserting the booking
$checkStatus = $conn->prepare("SELECT status FROM users WHERE mobile = ?");
$checkStatus->bind_param("s", $userMobile);
$checkStatus->execute();
$res = $checkStatus->get_result();

if ($res->num_rows > 0) {
    $uRow = $res->fetch_assoc();
    if ($uRow['status'] === 'blocked') {
        session_unset();
        session_destroy();
        die("Booking failed. Your account has been blocked.");
    }
}
$checkStatus->close();

// 1. Get the data
$car_id = $_POST['car_id'];
$prefix = $_POST['seat_column_prefix']; 
$name   = $_POST['passenger_name'];
$phone  = $_POST['passenger_phone'];
$alt    = $_POST['alternate_phone'];

// Merge alternate phone if provided
$final_phone = empty($alt) ? $phone : $phone . " (Alt: " . $alt . ")";

// 2. Fetch the route to redirect back correctly
$route = "";
$route_query = $conn->prepare("SELECT route FROM cars WHERE id = ?");
$route_query->bind_param("i", $car_id);
$route_query->execute();
$result = $route_query->get_result();
if ($row = $result->fetch_assoc()) {
    $route = $row['route'];
}
$route_query->close();

// 3. Handle File Upload
$img_name = $_FILES['payment_img']['name'];
$tmp_name = $_FILES['payment_img']['tmp_name'];
$upload_path = "payments/" . time() . "_" . $img_name;

if (move_uploaded_file($tmp_name, $upload_path)) {
    // 4. Set the exact column names (Using _seat, _name, _phone, _img)
    $status_col = $prefix . "_seat"; 
    $name_col   = $prefix . "_name";
    $phone_col  = $prefix . "_phone";
    $img_col    = $prefix . "_img";

    // 5. Update Database
    $sql = "UPDATE cars SET 
            $status_col = 'pending', 
            $name_col = ?, 
            $phone_col = ?, 
            $img_col = ? 
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $final_phone, $upload_path, $car_id);

    if ($stmt->execute()) {
        header("Location: route.php?route=" . urlencode($route));
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
    $stmt->close();
} else {
    echo "Error uploading payment receipt.";
}
$conn->close();
?>