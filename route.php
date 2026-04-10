<?php
session_start();
$route = isset($_GET['route']) ? strtolower($_GET['route']) : '';
include "db.php";

// --- NEW CODE: Check if the logged-in user has been blocked ---
if (isset($_SESSION['mobile'])) {
    $userMobile = $_SESSION['mobile'];
    $stmt = $conn->prepare("SELECT status FROM users WHERE mobile = ?");
    $stmt->bind_param("s", $userMobile);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $userRow = $result->fetch_assoc();
        if ($userRow['status'] === 'blocked') {
            // The user was blocked while already logged in. Destroy their session.
            session_unset();
            session_destroy();
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Account Blocked!',
                        text: 'Your account has been blocked by the admin. You cannot book seats.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    }).then(() => {
                        window.location.href = 'login.html';
                    });
                });
            </script>";
            exit();
        }
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khushdil Khan Travels - Route</title>
    
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f6f9;
        }

        /* HEADER section */
        header {
            text-align: center;
            color: white;
            padding: 40px 20px 60px 20px;
            position: relative;
            background-image: url("backgroundimage.png");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            margin: auto;
            box-sizing: border-box;
        }

        header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
            z-index: 0;
        }

        header * {
            position: relative;
            z-index: 1;
        }

        .logo {
            position: absolute;
            left: 20px;
            top: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            height: 70px;
        }

        .auth-buttons {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .auth-buttons button {
            padding: 8px 18px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .auth-buttons button:hover {
            opacity: 0.9;
        }

        .header-text {
            text-align: center;
            margin-top: 10px;
        }

        .header-text h1 {
            margin: 0;
            font-size: 32px;
        }

        .header-text h2 {
            margin: 8px 0;
            font-size: 18px;
            font-weight: normal;
        }

        .header-text p {
            font-size: 14px;
            opacity: 0.95;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
            box-sizing: border-box;
        }

        /* CLOCK */
        .clock {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
        }

        /* NOTE LINE */
        .legend-container {
            text-align: right;
            padding: 20px;
            font-family: sans-serif;
        }

        .green-text { color: green; font-weight: bold; }
        .blue-text { color: blue; font-weight: bold; }
        .red-text { color: red; font-weight: bold; }

        /* MODERN BACK BUTTON */
        .back-btn {
            display: inline-block;
            padding: 10px 22px;
            background: linear-gradient(135deg, #28a745, #218838);
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            transition: 0.3s;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        /* CAR GRID MODERN */
        .car-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .car-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
            padding-bottom: 15px;
        }

        .car-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
        }

        .car-image {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .car-image img:first-child {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .driver-pic {
            position: absolute;
            bottom: 10px;
            right: 10px;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .car-card h3 {
            padding: 10px 15px 0;
            margin: 0;
        }

        .car-card p {
            padding: 0 15px;
            margin: 4px 0;
            font-size: 14px;
        }

        .seats {
            display: flex;
            justify-content: space-around;
            padding: 10px;
        }

        .seat {
            width: 35px;
            height: 35px;
            background: #28a745;
            border-radius: 8px;
            text-align: center;
            line-height: 35px;
            color: white;
            font-size: 11px;
            cursor: pointer;
        }

        .seat.pending { background: blue; cursor: not-allowed; }
        .seat.booked { background: red; cursor: not-allowed; }

        .book-btn {
            margin: 10px 15px;
            padding: 10px;
            border: none;
            border-radius: 10px;
            background: #28a745;
            color: white;
            font-weight: bold;
            width: calc(100% - 30px);
            cursor: pointer;
            transition: 0.3s;
        }

        .book-btn:hover { background: #218838; }
        .pending-btn { background: blue !important; cursor: not-allowed; }
        .booked-btn { background: red !important; cursor: not-allowed; }

        /* CONTACT SECTION */
        .contact-section { background: #fff; padding: 50px 30px; }
        .contact-container {
            max-width: 1100px;
            margin: auto;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: center;
            box-sizing: border-box;
        }
        .contact-left { flex: 1; min-width: 320px; }
        .contact-left h2 { font-size: 36px; margin-bottom: 10px; padding-left: 40px; }
        .contact-left p { color: #555; margin-bottom: 25px; }
        .contact-item { margin-bottom: 15px; font-size: 16px; display: flex; align-items: center; gap: 10px; }
        .contact-map { flex: 1; min-width: 320px; }
        .contact-map iframe { width: 100%; height: 320px; border: none; border-radius: 10px; }

        /* FOOTER */
        footer { background: #f8f9fa; margin-top: 40px; }
        footer .container { max-width: 1200px; margin: auto; box-sizing: border-box; }
        footer > div:last-child {
            max-width: 1200px;
            margin: auto;
            padding-left: 20px;
            padding-right: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            box-sizing: border-box;
        }
        .center-item { display: flex; align-items: flex-end; justify-content: center; list-style: none; height: 50px; }

        /* GLOBAL FIX */
        html, body { width: 100%; overflow-x: hidden; }
        img { max-width: 100%; height: auto; }

        /* RESPONSIVE FIX */
        @media(max-width: 768px) {
            .logo { position: static; justify-content: center; margin-bottom: 10px; }
            .auth-buttons { position: static; text-align: center; margin-top: 10px; }
            footer > div:last-child { flex-direction: column; text-align: center; gap: 10px; }
            .contact-container { flex-direction: column; }
        }
        @media(max-width: 900px) { .grid-cols-5 { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; } }
        @media(max-width: 500px) { .grid-cols-5 { grid-template-columns: 1fr !important; } }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
            z-index: 999;
        }
        .modal-content { background: white; padding: 20px; border-radius: 10px; width: 320px; }
        .modal-content input { width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
        .close { float: right; cursor: pointer; font-weight: bold; }
        .truncate-text { white-space: nowrap; overflow: hidden; font-size: clamp(0.5rem, 0.8vw, 0.875rem); text-overflow: clip; }
        .grid-cols-5 { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <a href="index.php"><img src="khushdilkhanlogo.png" style="height:150px;" alt="Logo"></a>
    </div>
    <div class="auth-buttons">
        <?php if(isset($_SESSION['user'])): ?>
            <span style="font-size:18px;font-weight:bold;color:white;">Welcome <?php echo htmlspecialchars($_SESSION['user']); ?></span>
            <a href="logout.php"><button style="background:red;">Logout</button></a>
        <?php else: ?>
            <a href="signup.html"><b>Sign Up</b></a>
            <a href="login.html"><button style="background:green;">Login</button></a>
        <?php endif; ?>
    </div>
    <div class="header-text">
        <h1><b>Khushdil Khan Travels</b></h1>
        <h2>Book Your Car or Seat any time from anywhere in Pakistan</h2>
        <p>Travel across Pakistan: Quetta, Karachi, Lahore, Islamabad, Peshawar, Multan, Gilgit, Muzaffarabad, Killasaifullah, Loralai</p>
    </div>
</header>

<div class="container">
    <div class="clock" id="clock"></div>

    <div class="legend-container">
        <p>NOTE: <span class="green-text">GREEN</span> = FREE , <span class="blue-text">BLUE</span> = PENDING , <span class="red-text">RED</span> = BOOKED</p>
        <p>provide Alternate number for contact. Incase your registered number is out of coverage</p>
        <p>Bogus,Multiple booking on a single voucher or illigal activity may block your Account </p>
    
    </div>

    <a href="index.php" class="back-btn">← Back to Home</a>

    <?php
    $cities = ["quetta", "karachi", "lahore", "islamabad", "peshawar", "multan", "gilgit", "muzaffarabad", "killasaifullah", "loralai"];
    $fromCity = "Unknown";
    $toCity = "Unknown";
    foreach($cities as $city1){
        foreach($cities as $city2){
            if($route === $city1 . $city2){
                $fromCity = $city1;
                $toCity = $city2;
                break 2;
            }
        }
    }
    ?>

    <h1 style="margin-top:30px;font-size:25px;">
        <?php echo htmlspecialchars(strtoupper($fromCity . " TO " . $toCity)); ?>
    </h1>

   <div class="car-list">
<?php
if ($stmt = $conn->prepare("SELECT * FROM cars WHERE route = ?")) {
    $stmt->bind_param("s", $route);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        while($car = $result->fetch_assoc()){
            // 1. Check if ANY individual seat is officially booked (Red)
            $anySeatBooked = ($car['front_seat'] == 'booked' || $car['backL_seat'] == 'booked' || $car['backM_seat'] == 'booked' || $car['backR_seat'] == 'booked');

            // 2. Check if the Whole Car is pending (Blue) or booked (Red)
            $wholePending = ($car['whole_seat'] == 'pending');
            $wholeBooked = ($car['whole_seat'] == 'booked');

            // 3. Check if ALL individual seats are booked (Red)
            $allSeatsBooked = ($car['front_seat'] == 'booked' && $car['backL_seat'] == 'booked' && $car['backM_seat'] == 'booked' && $car['backR_seat'] == 'booked');

            // Final Logic for the "Book Whole Car" Button text/status
            $btnText = "Book Whole Car";
            $btnClass = "";
            $isWholeDisabled = false;

            if ($wholeBooked || $anySeatBooked || $allSeatsBooked) {
                // Lock Whole Car if it's booked, OR if any single seat is already taken
                $btnText = "Car is Booked";
                $btnClass = "booked-btn";
                $isWholeDisabled = true;
            } elseif ($wholePending) {
                // Show blue if the whole car form was submitted
                $btnText = "Booking Pending";
                $btnClass = "pending-btn";
                $isWholeDisabled = true;
            }
?>
            <div class="car-card">
                <div class="car-image">
                    <img src="images/<?php echo htmlspecialchars($car['image']); ?>" alt="Car">
                    <img src="drivers/<?php echo htmlspecialchars($car['driver_pic']); ?>" class="driver-pic" alt="Driver">
                </div>

                <h3><b><?php echo htmlspecialchars($car['model']); ?></b></h3>
                <p><b>Driver:</b> <?php echo htmlspecialchars($car['driver']); ?></p>
                <p><b>Registration.No:</b> <?php echo htmlspecialchars($car['reg_number']); ?></p>
                <p><b>Departure:</b> <?php echo htmlspecialchars($car['departure'] ?? 'Not specified'); ?></p> 

                <p><b>Front seat:</b> <?php echo htmlspecialchars($car['front_price']); ?> PKR</p>
                <p><b>Back L/R seat:</b> <?php echo htmlspecialchars($car['back_price']); ?> PKR</p>
                <p><b>Back Middle seat:</b> <?php echo htmlspecialchars($car['middle_price']); ?> PKR</p>
                <p><b>Whole car:</b> <?php echo htmlspecialchars($car['whole_price']); ?> PKR</p>

                <div class="seats">
                    <?php 
                    $seatList = [
                        ['prefix' => 'front', 'label' => 'F', 'price' => $car['front_price'], 'display' => 'Front Seat'],
                        ['prefix' => 'backL', 'label' => 'BL', 'price' => $car['back_price'], 'display' => 'Back Left'],
                        ['prefix' => 'backM', 'label' => 'BM', 'price' => $car['middle_price'], 'display' => 'Back Middle'],
                        ['prefix' => 'backR', 'label' => 'BR', 'price' => $car['back_price'], 'display' => 'Back Right']
                    ];

                    foreach ($seatList as $s) {
                        $currentStatus = $car[$s['prefix'].'_seat'];
                        $class = "seat " . $currentStatus;
                        
                        // Fetch the passenger details for this specific seat
                        $p_name = addslashes($car[$s['prefix'].'_name'] ?? '');
                        $p_phone = addslashes($car[$s['prefix'].'_phone'] ?? '');
                        
                        $isLocked = ($wholePending || $wholeBooked);
                        
                        echo '<div class="'.$class.'"';
                        if (!$isLocked) {
                            if ($currentStatus == 'free') {
                                // If Free, open the form to book
                                echo ' onclick="openModal(\''.$car['id'].'\', \''.$s['prefix'].'\', \''.$s['display'].'\', \''.addslashes($car['model']).'\', \''.addslashes($car['driver']).'\', \''.$s['price'].'\')"';
                            } elseif ($currentStatus == 'booked') {
                                // If Booked, open the details modal to show who booked it
                                echo ' onclick="openBookedModal(\''.$s['display'].'\', \''.$p_name.'\', \''.$p_phone.'\')"';
                            }
                            // If Pending, it does nothing (locked)
                        }
                        echo '>'.$s['label'].'</div>';
                    }
                    ?>
                </div>

                <button class="book-btn <?php echo $btnClass; ?>"
                        <?php if(!$isWholeDisabled) { ?> 
                            onclick="openModal('<?php echo $car['id']; ?>', 'whole', 'Whole Car', '<?php echo addslashes($car['model']); ?>', '<?php echo addslashes($car['driver']); ?>', '<?php echo $car['whole_price']; ?>')" 
                        <?php } ?>>
                    <?php echo $btnText; ?>
                </button>
            </div>
<?php 
        } 
    } else {
        echo "<h2 style='text-align:center; width:100%; grid-column: 1 / -1;'>No Car Available RIGHT NOW</h2>";
    }
    $stmt->close();
}
?>
</div>
</div>

<section class="contact-section">
    <div class="contact-container">
        <div class="contact-left">
            <h2>Contact Us</h2>
            <h3><b>INFORMATION/SUGGESTION/COMPLAIN</b></h3><br>
            <p>You can contact us, in any way that is convenient for you. We are available 24/7 via phone or email. You can visit our office personally.</p>
            <div class="contact-item"><img src="phone.png" alt=""> UAN: 081-1234567, 0304 2345678</div>
            <div class="contact-item"><img src="message.png" alt=""> info@khushdiltravels.com</div>
            <div class="contact-item"><img src="whatsappicon.png" alt=""> whatsapp 03366770497</div>
            <div class="contact-item"><a href="#"><img src="location.png" alt=""></a> SBK Women University, Brewery Road, Quetta, Pakistan</div>
        </div>
        <div class="contact-map">
            <iframe src="https://maps.google.com/maps?q=SBK%20Women%20University%20Quetta&output=embed" title="Map"></iframe>
        </div>
    </div>
</section>

<footer class="text-gray-600 body-font">
    <div class="container px-5 py-24 mx-auto">
        <div class="grid grid-cols-5 gap-4 text-left">
            <div>
                <h2 class="title-font font-bold text-gray-900 text-sm mb-3">BALOCHISTAN</h2>
                <li class="truncate-text">QUETTA 03366770497</li>
                <li class="truncate-text">KILLASAIFULLAH 03458722341</li>
                <li class="truncate-text">LORALAI 03228973657</li>
                <li class="truncate-text">PISHIN 03456754234</li>
            </div>
            <div>
                <h2 class="title-font font-bold text-gray-900 text-sm mb-3">SINDH</h2>
                <li class="truncate-text">KARACHI 02344567345</li>
                <li class="truncate-text">LARKANA 75876435678</li>
                <li class="truncate-text">SUKKAR 76895436784</li>
                <li class="truncate-text">LARKANA 03346785438</li>
            </div>
            <div>
                <h2 class="title-font font-bold text-gray-900 text-sm mb-3">PUNJAB</h2>
                <li class="truncate-text">LAHORE 09876543214</li>
                <li class="truncate-text">MULTAN 09876543212</li>
                <li class="truncate-text">FASALABAD 09876543214</li>
                <li class="truncate-text">RAHIMYARKHAN 09876543215</li>
            </div>
            <div>
                <h2 class="title-font font-bold text-gray-900 text-sm mb-3">PAKHTUNKHWA</h2>
                <li class="truncate-text">PESHAWAR 09876543215</li>
                <li class="truncate-text">MARDAN 09876543216</li>
                <li class="truncate-text">SWAT 09876543218</li>
                <li class="truncate-text">ABBATABAD 09876543217</li>
            </div>
            <div>
                <h2 class="title-font font-bold text-gray-900 text-sm mb-3">ISB/AJK/BALDISTAN</h2>
                <li class="truncate-text">ISLAMABAD 09876543218</li>
                <li class="truncate-text">MUZAFARABAD 09876543217</li>
                <li class="truncate-text">GILGIT 09876543219</li>
                <li class="truncate-text">SKARDU 09876543217</li>
            </div>
        </div>
    </div>

    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px;border-top:1px solid #ddd;">
        <div style="display:flex;align-items:center;gap:5px;">
            <img src="khushdilkhanlogo.png" style="height:80px;" alt="Logo">
            <span style="font-size:13px;">@khushdil khan travels</span>
        </div>
        <li class="center-item" style="font-size: 10px; line-height: 1.5; text-align: center;">Developer Engr.Aurangzaib Kakar</li>
        <div style="display:flex;gap:5px;">
            <a href="https://www.instagram.com/zaibkakar92"><img src="instagram.png" alt="instagram" height="40" width="40"></a>
            <a href="https://www.youtube.com/channel/UC9udG5eqR72gPX6R0IY4TWw"><img src="youtube.png" alt="youtube" height="35" width="35"></a>
            <a href="https://www.facebook.com/zaibkakar92"><img src="facebook.png" alt="facebook" height="35" width="35"></a>
            <a href="https://web.whatsapp.com"><img src="whatsapp.png" alt="whatsapp" height="35" width="35"></a>
            <a href="https://www.tiktok.com/en"><img src="tiktok.png" alt="tiktok" height="35" width="35"></a>
        </div>
    </div>
</footer>

<div class="modal" id="bookingModal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">X</span>
        <h3 style="margin-top: 0;">Book <span id="display_seat_type" style="color: green;"></span></h3>
        <div style="background: #f4f6f9; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px;">
            <p style="margin: 5px 0;"><b>Car:</b> <span id="display_car_model"></span></p>
            <p style="margin: 5px 0;"><b>Driver:</b> <span id="display_driver"></span></p>
            <p style="margin: 5px 0;"><b>Price:</b> <span id="display_price" style="font-weight:bold;"></span> PKR</p>
        </div>
        <form action="book_seat.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="car_id" id="form_car_id">
    <input type="hidden" name="seat_column_prefix" id="form_seat_prefix">
    
    <input style="border: 1px solid black; background: #e9ecef;" type="text" name="passenger_name" 
           value="<?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : ''; ?>" 
           readonly required placeholder="Your Name">
           
    <input style="border: 1px solid black; background: #e9ecef;" type="text" name="passenger_phone" 
           value="<?php echo isset($_SESSION['mobile']) ? htmlspecialchars($_SESSION['mobile']) : ''; ?>" 
           readonly required placeholder="Registered Mobile Number">
           
    <input style="border: 1px solid black;" type="text" name="alternate_phone" 
           placeholder="Alternate Phone Number (Optional)">

    <p style="font-size:13px; margin-bottom: 5px;">Send payment to EasyPaisa:<br><b>03366770497</b> (Name: Aurangzaib)</p>
    <label style="font-size: 12px; font-weight: bold;">Upload Payment Receipt:</label>
    <input style="border: 1px solid black;" type="file" name="payment_img" required accept="image/*">
    
    <button type="submit" style="background:green;color:white;padding:10px;border:none;width:100%; border-radius: 5px; cursor: pointer; margin-top: 10px; font-weight: bold;">Submit Booking</button>
     </form>
    </div>
</div>
<div class="modal" id="bookedDetailsModal">
    <div class="modal-content">
        <span class="close" onclick="closeBookedModal()">X</span>
        <h3 style="margin-top: 0; color: red;">Seat Booked</h3>
        <div style="background: #f4f6f9; padding: 10px; border-radius: 5px; font-size: 14px;">
            <p><b>Seat:</b> <span id="b_seat_type"></span></p>
            <p><b>Passenger Name:</b> <span id="b_name"></span></p>
            <p><b>Contact:</b> <span id="b_phone"></span></p>
            <p style="color: green; font-weight: bold; margin-top: 10px; border-top: 1px solid #ccc; padding-top: 10px;">✅ Bill Paid</p>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const options = { day: '2-digit', month: '2-digit', year: 'numeric', hour: 'numeric', minute: 'numeric', second: 'numeric', hour12: true };
        document.getElementById('clock').innerText = now.toLocaleString('en-GB', options);
    }
    setInterval(updateClock, 1000);
    updateClock();

    function openModal(carId, seatPrefix, seatDisplayName, carModel, driverName, price) {
        document.getElementById("bookingModal").style.display = "flex";
        document.getElementById("display_seat_type").innerText = seatDisplayName;
        document.getElementById("display_car_model").innerText = carModel;
        document.getElementById("display_driver").innerText = driverName;
        document.getElementById("display_price").innerText = price;
        document.getElementById("form_car_id").value = carId;
        document.getElementById("form_seat_prefix").value = seatPrefix; 
    }
    function closeModal() { document.getElementById("bookingModal").style.display = "none"; }

    function openBookedModal(seatName, passengerName, passengerPhone) {
    document.getElementById("bookedDetailsModal").style.display = "flex";
    document.getElementById("b_seat_type").innerText = seatName;
    document.getElementById("b_name").innerText = passengerName;
    document.getElementById("b_phone").innerText = passengerPhone;
}

function closeBookedModal() { 
    document.getElementById("bookedDetailsModal").style.display = "none"; 
}
</script>

</body>
</html>