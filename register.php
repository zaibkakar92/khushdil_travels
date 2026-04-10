<?php
include "db.php";

$name     = $_POST['name'];
$mobile   = $_POST['mobile'];
$gender   = $_POST['gender'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// check if user already exists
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

$sql = "INSERT INTO users (name, mobile, gender, password)
        VALUES ('$name','$mobile','$gender','$password')";

if ($conn->query($sql)) {
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    Swal.fire({
        title: "Registration Successful!",
        text: "Registration Successful! Please login",
        icon: "success",
        showConfirmButton: false,
        timer: 1500,
        timerProgressBar: true
    }).then(() => {
        window.location.href = "login.html";
    });
});
</script>
<?php
} else {
    echo "Error: " . $conn->error;
}
?>