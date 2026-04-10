<?php
session_start();
include "db.php";

if (!isset($_SESSION['temp_user'])) {
    header("Location: signup.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_otp = $_POST['otp'];

    if ($user_otp == $_SESSION['temp_user']['otp']) {
        // OTP matches! Insert into database
        $name = $_SESSION['temp_user']['name'];
        $mobile = $_SESSION['temp_user']['mobile'];
        $gender = $_SESSION['temp_user']['gender'];
        $password = password_hash($_SESSION['temp_user']['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, mobile, gender, password) VALUES ('$name','$mobile','$gender','$password')";
        
        if ($conn->query($sql)) {
            unset($_SESSION['temp_user']); // Clear temp data
            ?>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: "Verified!",
                    text: "Registration Successful! Please login",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {
                    window.location.href = "login.html";
                });
            });
            </script>
            <?php
            exit();
        }
    } else {
        echo "<script>alert('Invalid OTP. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
    </head>
<body>
    <div style="text-align: center; margin-top: 50px;">
        <h2>Enter OTP</h2>
        <p>We have sent an OTP to <?php echo $_SESSION['temp_user']['mobile']; ?></p>
        <form method="POST" action="verify_otp.php">
            <input type="text" name="otp" required placeholder="Enter 4-digit OTP" style="padding: 10px; font-size: 16px;">
            <br><br>
            <button type="submit" style="padding: 10px 20px; background: green; color: white;">Verify</button>
        </form>
    </div>
</body>
</html>