<?php
session_start();
include "db.php";

// Auto redirect if already logged in
if(isset($_SESSION['admin'])){
    header("Location: admin_dashboard.php");
    exit();
}

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Prepared statement (prevents SQL injection)
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        // Verify hashed password
        if(password_verify($pass, $row['password'])){
            $_SESSION['admin'] = $user;
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Wrong Password!";
        }
    } else {
        $error = "Admin not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{
    font-family: Arial;
    background:#f4f6f9;
    text-align:center;
}
form{
    background:white;
    padding:30px;
    display:inline-block;
    margin-top:100px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}
input{
    padding:10px;
    width:250px;
    margin:10px 0;
}
button{
    padding:10px 20px;
    background:#007bff;
    color:white;
    border:none;
    cursor:pointer;
}
button:hover{
    background:#0056b3;
}
.error{
    color:red;
}
</style>
</head>

<body>

<h2>Admin Login</h2>

<form method="post">
<input name="username" placeholder="Username" required><br>
<input type="password" name="password" placeholder="Password" required><br>

<!-- Show/Hide Password -->
<input type="checkbox" onclick="togglePass()"> Show Password<br><br>

<button name="login">Login</button>

<?php if(isset($error)){ echo "<p class='error'>$error</p>"; } ?>
</form>

<script>
function togglePass(){
    var x = document.querySelector("input[name='password']");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>

</body>
</html>