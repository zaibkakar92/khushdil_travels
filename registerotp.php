<?php
session_start(); // Start session to hold temp data
include "db.php";

$name     = $_POST['name'];
$mobile   = $_POST['mobile'];
$gender   = $_POST['gender'];
$password = $_POST['password']; // Don't hash yet, wait for OTP verification

// 1. Check if user already exists
$check = $conn->query("SELECT * FROM users WHERE mobile='$mobile'");

if($check->num_rows > 0){
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    Swal.fire({
        title: "User already exists!",
        text: "User already exists!",
        icon: "warning",
        confirmButtonText: "OK"
    }).then(() => {
        window.location.href = "signup.html";
    });
});
</script>
<?php
    exit();
}

// 2. Generate a random 4-digit OTP
$otp = rand(1000, 9999);

// 3. Save details temporarily in session
$_SESSION['temp_user'] = [
    'name' => $name,
    'mobile' => $mobile,
    'gender' => $gender,
    'password' => $password,
    'otp' => $otp
];

// 4. Send SMS using cURL (You must replace the API URL and parameters with your actual SMS provider's details)
/*
$api_key = "YOUR_API_KEY";
$message = "Your Khushdil Travels registration OTP is: " . $otp;
$url = "https://your-sms-provider.com/api/send?api_key=$api_key&to=$mobile&msg=" . urlencode($message);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
*/

// 5. Redirect to OTP verification page
header("Location: verify_otp.php");
exit();
?>