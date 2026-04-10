<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

$cars = $conn->query("SELECT * FROM cars");

// Stats
$totalCars = $cars->num_rows;

$booked = 0;
$free = 0;

$cars->data_seek(0);
while($r = $cars->fetch_assoc()){
    $seats = [$r['front_seat'],$r['backL_seat'],$r['backM_seat'],$r['backR_seat']];
    foreach($seats as $s){
        if($s == "booked") $booked++;
        else $free++;
    }
}
$cars->data_seek(0);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
    padding:20px;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
}

.top-btns a{
    padding:10px 15px;
    color:white;
    text-decoration:none;
    border-radius:6px;
    margin-left:10px;
}

.add{background:#28a745;}
.logout{background:#dc3545;}

/* STATS */
.stats{
    display:flex;
    gap:15px;
    margin-bottom:20px;
}

.card-box{
    flex:1;
    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    text-align:center;
}

.card-box h2{
    margin:5px 0;
}

/* SEARCH */
.search{
    margin-bottom:15px;
}

.search input{
    width:100%;
    padding:10px;
    border-radius:6px;
    border:1px solid #ccc;
}

/* TABLE */
.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#343a40;
    color:white;
    padding:10px;
}

td{
    padding:8px;
    text-align:center;
    border-bottom:1px solid #ddd;
    white-space:normal;
}

input{
    width:70px;
}

/* Seat */
.seat-btn{
    padding:5px 8px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    margin:2px;
    color:white;
}

.free{background:#28a745;}
.booked{background:#dc3545;}

/* Save feedback */
.save-btn{
    background:#007bff;
    color:white;
    border:none;
    padding:5px 10px;
    border-radius:5px;
    cursor:pointer;
}

.saved{
    background:#28a745 !important;
}
</style>

<script>

// SEARCH
function searchTable(){
    let input=document.getElementById("search").value.toLowerCase();
    let rows=document.querySelectorAll("tbody tr");

    rows.forEach(row=>{
        let text=row.innerText.toLowerCase();
        row.style.display = text.includes(input) ? "" : "none";
    });
}

// TOGGLE SEAT
function toggleSeat(btn){
    let row = btn.closest("tr");

    let front = row.querySelector(".frontSeat");
    let backL = row.querySelector(".backL");
    let backM = row.querySelector(".backM");
    let backR = row.querySelector(".backR");
    let whole = row.querySelector(".wholeSeat");

    // 🔹 IF WHOLE BUTTON CLICKED
    if(btn.classList.contains("wholeSeat")){

        if(btn.classList.contains("free")){
            // turn whole ON → all booked
            btn.classList.remove("free");
            btn.classList.add("booked");
            btn.innerText = "Whole Booked";

            [front, backL, backM, backR].forEach(seat=>{
                seat.classList.remove("free");
                seat.classList.add("booked");
                seat.innerText = seat.innerText.split(" ")[0] + " Booked";
            });

        } else {
            // turn whole OFF → all free
            btn.classList.remove("booked");
            btn.classList.add("free");
            btn.innerText = "Whole Free";

            [front, backL, backM, backR].forEach(seat=>{
                seat.classList.remove("booked");
                seat.classList.add("free");
                seat.innerText = seat.innerText.split(" ")[0] + " Free";
            });
        }

        return; // stop here
    }

    // 🔹 NORMAL SEAT TOGGLE
    if(btn.classList.contains("free")){
        btn.classList.remove("free");
        btn.classList.add("booked");
        btn.innerText = btn.innerText.replace("Free","Booked");
    } else {
        btn.classList.remove("booked");
        btn.classList.add("free");
        btn.innerText = btn.innerText.replace("Booked","Free");
    }

    // 🔹 CHECK ALL SEATS
    let allBooked =
        front.classList.contains("booked") &&
        backL.classList.contains("booked") &&
        backM.classList.contains("booked") &&
        backR.classList.contains("booked");

    if(allBooked){
        whole.classList.remove("free");
        whole.classList.add("booked");
        whole.innerText = "Whole Booked";
    } else {
        whole.classList.remove("booked");
        whole.classList.add("free");
        whole.innerText = "Whole Free";
    }
}

// UPDATE
function updateCar(id,btn){
    let row=document.getElementById("row"+id);

    let driver=row.querySelector(".driver").value;
    let departure=row.querySelector(".departure").value; // <-- Added Departure extraction
    let front=row.querySelector(".front").value;
    let back=row.querySelector(".back").value;
    let middle=row.querySelector(".middle").value;
    let whole=row.querySelector(".whole").value;

    let frontSeat = row.querySelector(".frontSeat").classList.contains("booked") ? "booked" : "free";
    let backL = row.querySelector(".backL").classList.contains("booked") ? "booked" : "free";
    let backM = row.querySelector(".backM").classList.contains("booked") ? "booked" : "free";
    let backR = row.querySelector(".backR").classList.contains("booked") ? "booked" : "free";
    let wholeSeat = row.querySelector(".wholeSeat").classList.contains("booked") ? "booked" : "free";

    // <-- Added departure to the fetch body
    fetch("update_car_inline.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:`id=${id}&driver=${driver}&departure=${departure}&front=${front}&back=${back}&middle=${middle}&whole=${whole}&frontSeat=${frontSeat}&backL=${backL}&backM=${backM}&backR=${backR}&wholeSeat=${wholeSeat}`
    })
    .then(res=>res.text())
    .then(()=>{
        btn.innerText="✔";
        btn.classList.add("saved");

        setTimeout(()=>{
            btn.innerText="Save";
            btn.classList.remove("saved");
        },1500);
    });
}

</script>

</head>

<body>

<div class="header">
    <h2>Admin Dashboard</h2>

    <div class="top-btns">
    <a href="admin_requests.php" class="add">Requests</a>
    <a href="manage_users.php" class="add" style="background:#007bff;">Manage Users</a> 
    
    <a href="add_car.php" class="add">+ Add Car</a>
    <a href="logout_admin.php" class="logout">Logout</a>
</div>
</div>

<div class="stats">
    <div class="card-box">
        <h3>Total Cars</h3>
        <h2><?php echo $totalCars; ?></h2>
    </div>

    <div class="card-box">
        <h3>Booked Seats</h3>
        <h2><?php echo $booked; ?></h2>
    </div>

    <div class="card-box">
        <h3>Free Seats</h3>
        <h2><?php echo $free; ?></h2>
    </div>
</div>

<div class="search">
    <input type="text" id="search" onkeyup="searchTable()" placeholder="Search by route, driver, reg...">
</div>

<div class="card">

<table>

<thead>
<tr>
<th>Route</th>
<th>Driver</th>
<th>Reg</th>
<th>Departure</th> 
<th>Front</th>
<th>Back</th>
<th>Middle</th>
<th>Whole</th>
<th>Seats</th>
<th>Save</th>
<th>Delete</th>
</tr>
</thead>

<tbody>

<?php while($row=$cars->fetch_assoc()){ ?>

<tr id="row<?php echo $row['id']; ?>">

<td style="min-width:150px;">
<?php echo $row['route']; ?>
</td>

<td><input type="text" value="<?php echo $row['driver']; ?>" class="driver"></td>

<td><?php echo $row['reg_number']; ?></td>

<td><input type="text" value="<?php echo htmlspecialchars($row['departure'] ?? ''); ?>" class="departure"></td>

<td><input type="number" value="<?php echo $row['front_price']; ?>" class="front"></td>
<td><input type="number" value="<?php echo $row['back_price']; ?>" class="back"></td>
<td><input type="number" value="<?php echo $row['middle_price']; ?>" class="middle"></td>
<td><input type="number" value="<?php echo $row['whole_price']; ?>" class="whole"></td>

<td>
<button class="seat-btn frontSeat <?php echo $row['front_seat']; ?>" onclick="toggleSeat(this)">
Front <?php echo ucfirst($row['front_seat']); ?>
</button>

<button class="seat-btn backL <?php echo $row['backL_seat']; ?>" onclick="toggleSeat(this)">
BL <?php echo ucfirst($row['backL_seat']); ?>
</button>

<button class="seat-btn backM <?php echo $row['backM_seat']; ?>" onclick="toggleSeat(this)">
BM <?php echo ucfirst($row['backM_seat']); ?>
</button>

<button class="seat-btn backR <?php echo $row['backR_seat']; ?>" onclick="toggleSeat(this)">
BR <?php echo ucfirst($row['backR_seat']); ?>
</button>

<button class="seat-btn wholeSeat <?php echo $row['whole_seat']; ?>" onclick="toggleSeat(this)">
Whole <?php echo ucfirst($row['whole_seat']); ?>
</button>
</td>

<td>
<button class="save-btn" onclick="updateCar(<?php echo $row['id']; ?>,this)">Save</button>
</td>

<td>
<a href="delete_car.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>