<?php
include "db.php";
$result = $conn->query("SELECT * FROM cars");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking Requests</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; padding: 20px; }
        .request-card { background: white; border-left: 5px solid #007bff; padding: 15px; margin-bottom: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .btn { padding: 8px 15px; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; margin-right: 10px; }
        .btn-approve { background: #28a745; }
        .btn-reject { background: #dc3545; }
        .route-title { color: #007bff; margin-top: 0; margin-bottom: 5px; font-size: 20px;}
        .car-info { margin-top: 0; color: #555; border-bottom: 1px solid #eee; padding-bottom: 10px;}
    </style>
</head>
<body>

<h2>Pending Booking Requests</h2>
<a href="admin_dashboard.php" style="display:inline-block; margin-bottom: 20px; text-decoration:none; color: blue;">← Back to Dashboard</a>

<?php 
$requests_found = false;
while($car = $result->fetch_assoc()){ 
    $seats = ['front','backL','backM','backR','whole'];
    
    foreach($seats as $s){
        if($car[$s.'_seat'] == "pending"){
            $requests_found = true;
            
            // Format the route name nicely (e.g., quettakarachi -> QUETTA TO KARACHI)
            $raw_route = $car['route'];
            $cities = ["quetta", "karachi", "lahore", "islamabad", "peshawar", "multan", "gilgit", "muzaffarabad", "killasaifullah", "loralai"];
            $display_route = strtoupper($raw_route); // Fallback
            foreach($cities as $city1){
                foreach($cities as $city2){
                    if($raw_route === $city1 . $city2){
                        $display_route = strtoupper($city1 . " TO " . $city2);
                        break 2;
                    }
                }
            }
?>
        <div class="request-card">
            <h3 class="route-title">📍 Route: <?php echo $display_route; ?></h3>
            <h4 class="car-info">🚗 Car: <?php echo $car['model']; ?> | Driver: <?php echo $car['driver']; ?> (Reg: <?php echo $car['reg_number']; ?>)</h4>
            
            <p><b>Requested Seat:</b> <span style="color:blue; text-transform: uppercase; font-weight: bold;"><?php echo $s; ?></span></p>
            <p><b>Passenger Name:</b> <?php echo $car[$s.'_name']; ?></p>
            <p><b>Phone Numbers:</b> <?php echo $car[$s.'_phone']; ?></p>
            
            <p><b>Payment Receipt:</b></p>
            <img src="<?php echo $car[$s.'_img']; ?>" width="200" style="border: 1px solid #ccc; border-radius: 5px; display: block; margin-bottom: 15px;">

            <a href="approve.php?id=<?php echo $car['id']; ?>&seat=<?php echo $s; ?>" class="btn btn-approve">✅ Approve</a>
            <a href="reject.php?id=<?php echo $car['id']; ?>&seat=<?php echo $s; ?>" class="btn btn-reject">❌ Reject</a>
        </div>
<?php 
        } 
    } 
} 

if(!$requests_found) {
    echo "<p>No pending requests at the moment.</p>";
}
?>
</body>
</html>