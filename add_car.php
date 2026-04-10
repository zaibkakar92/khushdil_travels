<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

if(isset($_POST['add']))
{
    $from = $_POST['from'];
    $to = $_POST['to'];

    if($from == $to){
        die("From and To cannot be same");
    }

    $route = $from . $to;
    $model=$_POST['model'];
    $driver=$_POST['driver'];
    $reg=$_POST['reg'];
    $departure=$_POST['departure']; // <-- Added Departure

    $front=$_POST['front'];
    $back=$_POST['back'];
    $middle=$_POST['middle'];
    $whole=$_POST['whole'];

    $image=$_FILES['image']['name'];
    $driverpic=$_FILES['driverpic']['name'];

    move_uploaded_file($_FILES['image']['tmp_name'],"images/".$image);
    move_uploaded_file($_FILES['driverpic']['tmp_name'],"drivers/".$driverpic);

    // <-- Added departure to the INSERT query after reg_number
    $conn->query("INSERT INTO cars(route,model,driver,reg_number,departure,image,driver_pic,front_price,back_price,middle_price,whole_price,front_seat,backL_seat,backM_seat,backR_seat)
    VALUES('$route','$model','$driver','$reg','$departure','$image','$driverpic','$front','$back','$middle','$whole','free','free','free','free')");

    $success = "Car Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Car</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.back-btn{
    background:#007bff;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:6px;
}

/* CARD */
.card{
    max-width:700px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

/* FORM */
form{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

form input, form select{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
}

.full{
    grid-column:1/3;
}

button{
    grid-column:1/3;
    padding:12px;
    border:none;
    background:#28a745;
    color:white;
    font-size:16px;
    border-radius:6px;
    cursor:pointer;
}

.success{
    background:#d4edda;
    color:#155724;
    padding:10px;
    margin-bottom:15px;
    border-radius:6px;
    text-align:center;
}
.preview-box{
    margin-top:10px;
}

.preview-img{
    width:120px;
    height:90px;
    object-fit:cover;
    border-radius:8px;
    box-shadow:0 3px 8px rgba(0,0,0,0.2);
}

.driver-preview{
    width:80px;
    height:80px;
    border-radius:50%;
}
</style>

</head>

<body>

<div class="header">
    <h2>Add New Car</h2>
    <a href="admin_dashboard.php" class="back-btn">← Dashboard</a>
</div>

<div class="card">

<?php if(isset($success)){ ?>
    <div class="success"><?php echo $success; ?></div>
<?php } ?>

<form method="post" enctype="multipart/form-data">

<select name="from">
<option value="quetta">Quetta</option>
<option value="karachi">Karachi</option>
<option value="lahore">Lahore</option>
<option value="islamabad">Islamabad</option>
<option value="peshawar">Peshawar</option>
<option value="multan">Multan</option>
<option value="gilgit">Gilgit</option>
<option value="muzaffarabad">Muzaffarabad</option>
<option value="killasaifullah">Killasaifullah</option>
<option value="loralai">Loralai</option>
</select>

<select name="to">
<option value="karachi">Karachi</option>
<option value="quetta">Quetta</option>
<option value="lahore">Lahore</option>
<option value="islamabad">Islamabad</option>
<option value="peshawar">Peshawar</option>
<option value="multan">Multan</option>
<option value="gilgit">Gilgit</option>
<option value="muzaffarabad">Muzaffarabad</option>
<option value="killasaifullah">Killasaifullah</option>
<option value="loralai">Loralai</option>
</select>

<input name="model" placeholder="Car Model">
<input name="driver" placeholder="Driver Name">

<input name="reg" placeholder="Registration Number">
<input name="departure" placeholder="Departure (e.g., 10:00 AM)"> <input name="front" placeholder="Front Price" type="number">
<input name="back" placeholder="Back Price" type="number">

<input name="middle" placeholder="Middle Price" type="number">
<input name="whole" placeholder="Whole Car Price" type="number">

<div class="full">
Car Image<br>
<input type="file" name="image" onchange="previewImage(event,'carPreview')">
<div class="preview-box">
    <img id="carPreview" class="preview-img" style="display:none;">
</div>
</div>

<div class="full">
Driver Picture<br>
<input type="file" name="driverpic" onchange="previewImage(event,'driverPreview')">
<div class="preview-box">
    <img id="driverPreview" class="preview-img driver-preview" style="display:none;">
</div>
</div>

<button name="add">+ Add Car</button>

</form>

</div>
<script>
function previewImage(event, id){
    let reader = new FileReader();

    reader.onload = function(){
        let output = document.getElementById(id);
        output.src = reader.result;
        output.style.display = "block";
    }

    reader.readAsDataURL(event.target.files[0]);
}
</script>
</body>
</html>