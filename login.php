<?php
session_start();
$conn = new mysqli("localhost", "root", "", "khushdil_travels");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$mobile = $_POST['mobile'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE mobile='$mobile'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Check if the user is blocked
    if ($row['status'] == 'blocked') {
        ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: "Account Blocked!",
                    text: "Your account has been blocked due to suspicious activity. Please contact support.",
                    icon: "error",
                    confirmButtonText: "Okay"
                }).then(() => {
                    window.location.href = "login.html";
                });
            });
        </script>
        <?php
        exit();
    }

    if (password_verify($password, $row['password'])) {
        // Save both name and mobile in session for the booking form
        $_SESSION['user'] = $row['name'];
        $_SESSION['mobile'] = $row['mobile'];
        ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: "Login Successful!",
                    text: "Welcome back, <?php echo $row['name']; ?>",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 1500,
                    timerProgressBar: true
                }).then(() => {
                    window.location.href = "index.php";
                });
            });
        </script>
        <?php
    } else {
        ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: "Wrong Password!",
                    text: "Please enter the correct password.",
                    icon: "error",
                    confirmButtonText: "Try Again"
                }).then(() => {
                    window.location.href = "login.html";
                });
            });
        </script>
        <?php
    }

} else {
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: "User Not Found",
                text: "No account exists with this mobile number. Please sign up first.",
                icon: "warning",
                confirmButtonText: "Go to Sign Up"
            }).then(() => {
                window.location.href = "signup.html";
            });
        });
    </script>
    <?php
}

$conn->close();
?>
```
