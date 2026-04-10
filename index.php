<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>KhushdilkhanTravels</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body{
font-family: Arial, sans-serif;
margin:0;
padding:0;
background:#f4f6f9;
}

/* HEADER MODERN STYLE */
header{
text-align:center;
color:white;
padding:40px 20px 60px 20px;
position:relative;
background-image:url("backgroundimage.png");
background-size:cover;
background-position:center;
background-repeat:no-repeat;

/* FIX: align header with page */

margin:auto;
box-sizing:border-box;
}

header::before{
content:"";
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.45);
z-index:0;
}

header *{
position:relative;
z-index:1;
}

/* LOGO LEFT SIDE */
.logo{
position:absolute;
left:20px;
top:15px;
display:flex;
align-items:center;
gap:10px;
}

.logo img{
height:70px;
}

/* AUTH BUTTONS */
.auth-buttons{
position:absolute;
top:20px;
right:20px;
}

.auth-buttons button{
padding:8px 18px;
border:none;
border-radius:6px;
font-weight:bold;
cursor:pointer;
}

.auth-buttons button:hover{
opacity:0.9;
}

/* HEADER TEXT CENTER */
.header-text{
text-align:center;
margin-top:10px;
}

.header-text h1{
margin:0;
font-size:32px;
letter-spacing:1px;
}

.header-text h2{
margin:8px 0;
font-size:18px;
font-weight:normal;
}

.header-text p{
font-size:14px;
opacity:0.95;
}

/* CONTAINER */
.container{
max-width:1200px;
margin:auto;
padding:20px;
box-sizing:border-box;
}

/* CLOCK */
.clock{
text-align:center;
font-size:20px;
font-weight:bold;
}

/* SEARCH BOX */
.stations{
margin:10px auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
text-align:center;
max-width:900px;
box-sizing:border-box;
}

.stations h3{
margin-bottom:20px;
font-size:24px;
}

select{
padding:10px;
margin:8px;
width:200px;
border-radius:6px;
border:1px solid #ccc;
max-width:100%;
}

button{
padding:10px 22px;
background:#28a745;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
font-weight:bold;
}

button:hover{
background:#218838;
}

/* CARDS */
.bg-gray-100{
background:white !important;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
transition:0.3s;
}

.bg-gray-100:hover{
transform:translateY(-5px);
box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

/* CONTACT SECTION */
.contact-section{
background:#fff;
padding:50px 30px;
}

.contact-container{
max-width:1100px;
margin:auto;
display:flex;
flex-wrap:wrap;
gap:20px;
align-items:center;
box-sizing:border-box;
}

.contact-left{
flex:1;
min-width:320px;
}

.contact-left h2{
font-size:36px;
margin-bottom:10px;
padding-left: 40px;
}

.contact-left p{
color:#555;
margin-bottom:25px;
}

.contact-item{
margin-bottom:15px;
font-size:16px;
display:flex;
align-items:center;
gap:10px;
}

.contact-map{
flex:1;
min-width:320px;
}

.contact-map iframe{
width:100%;
height:320px;
border:none;
border-radius:10px;
}

/* FOOTER */
footer{
background:#f8f9fa;
margin-top:40px;
}

/* FIX: footer alignment */
footer .container{
max-width:1200px;
margin:auto;
box-sizing:border-box;
}

/* bottom footer alignment */
footer > div:last-child{
max-width:1200px;
margin:auto;
padding-left:20px;
padding-right:20px;
display:flex;
align-items:center;
justify-content:space-between;
flex-wrap:wrap;
box-sizing:border-box;
}

/* developer csss style */
.center-item {
display: flex;
align-items: flex-end;
justify-content: center;
list-style: none;
height: 50px;
}

/* GLOBAL FIX */
html, body{
width:100%;
overflow-x:hidden;
}

img{
max-width:100%;
height:auto;
}

/* RESPONSIVE FIX */
@media(max-width:768px){

.logo{
position:static;
justify-content:center;
margin-bottom:10px;
}

.auth-buttons{
position:static;
text-align:center;
margin-top:10px;
}

footer > div:last-child{
flex-direction:column;
text-align:center;
gap:10px;
}

.contact-container{
flex-direction:column;
}

}

@media(max-width:900px){
.grid-cols-5{
grid-template-columns:repeat(2,minmax(0,1fr)) !important;
}
}

@media(max-width:500px){
.grid-cols-5{
grid-template-columns:1fr !important;
}
}

</style>

<!-- tailwind -->
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<style>
.truncate-text{
white-space:nowrap;
overflow:hidden;
font-size:clamp(0.5rem,0.8vw,0.875rem);
text-overflow:clip;
}

.grid-cols-5{
display:grid;
grid-template-columns:repeat(5,minmax(0,1fr));
}
</style>

</head>

<body>



<header>

<!-- LOGO ADDED LEFT -->
<div class="logo">
<a href="index.php"><img src="khushdilkhanlogo.png" style="height:150px;" ></a>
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

<div class="stations">
<h3>Find a Ride</h3>

<label>From:</label>
<select id="from">
<option value="quetta">Quetta</option>
<option value="karachi">Karachi</option>
<option value="lahore">Lahore</option>
<option value="islamabad">Islamabad</option>
<option value="peshawar">Peshawar</option>
<option value="multan">Multan</option>
<option value="gilgit">Gilgit</option>
<option value="muzaffarabad">Muzaffarabad</option>
<option value="killasaifullah">killasaifullah</option>
<option value="loralai">Loralai</option>
</select>

<label>To:</label>
<select id="to">
<option value="karachi">Karachi</option>
<option value="quetta">Quetta</option>
<option value="lahore">Lahore</option>
<option value="islamabad">Islamabad</option>
<option value="peshawar">Peshawar</option>
<option value="multan">Multan</option>
<option value="gilgit">Gilgit</option>
<option value="muzaffarabad">Muzaffarabad</option>
<option value="killasaifullah">killasaifullah</option>
<option value="loralai">Loralai</option>
</select><button onclick="openRoutePage()">Search Cars</button>

</div>
</div>

<!-- COMPANY FEATURES -->
<section class="text-gray-600 body-font">

<div class="container px-5 py-24 mx-auto">
<div class="flex flex-wrap -m-4">

<div class="xl:w-1/3 md:w-1/2 p-4">
<div class="bg-gray-100 p-6 rounded-lg">
<img class="h-40 rounded w-full object-cover object-center mb-6" src="comfortable.jpg">
<h3 class="tracking-widest text-indigo-500 text-xs font-medium title-font">COMFORTABLE</h3>
<h2 class="text-lg text-gray-900 font-medium title-font mb-4">NEW MODEL CARS</h2>
<p>newly up to date models are prefered in the company to provide a comfortable ride to passangers.</p>
</div>
</div>

<div class="xl:w-1/3 md:w-1/2 p-4">
<div class="bg-gray-100 p-6 rounded-lg">
<img class="h-40 rounded w-full object-cover object-center mb-6" src="smoothdrive.jpg">
<h3 class="tracking-widest text-indigo-500 text-xs font-medium title-font">SMOOTH DRIVE</h3>
<h2 class="text-lg text-gray-900 font-medium title-font mb-4">WELL MAINTAINED</h2>
<p>cars are checked before leaving to avoid inconvenience in the trip.we try our best to give best comfort to our costomers.</p>
</div>
</div>

<div class="xl:w-1/3 md:w-1/2 p-4">
<div class="bg-gray-100 p-6 rounded-lg">
<img class="h-40 rounded w-full object-cover object-center mb-6" src="safety.jpg">
<h3 class="tracking-widest text-indigo-500 text-xs font-medium title-font">SAFETY PRIORITY</h3>
<h2 class="text-lg text-gray-900 font-medium title-font mb-4">VIGILANT DRIVING</h2>
<p>passangers safety is our first priority. careful driving and passanger trust on us is our goal.</p>
</div>
</div>

</div>
</div>
</section>
<!-- CONTACT SECTION -->
<section class="contact-section">

<div class="contact-container">

<div class="contact-left">
<h2>Contact Us</h2>
<h3><b>INFORMATION/SUGGESTION/COMPLAIN</b></h3><br>
<p>You can contact us, in any way that is convenient for you. We are available 24/7 via phone or email. You can visit our office personally.</p>
<div class="contact-item"><img src="phone.png" alt=""> UAN: 081-1234567, 0304 2345678</div>
<div class="contact-item"><img src="message.png" alt=""> info@khushdiltravels.com</div>
<div class="contact-item"><img src="whatsappicon.png" alt="">whatsapp 03366770497</div>
<div class="contact-item"><a href="https://maps.app.goo.gl/hq5crr2kXDPt4TWr5"><img src="location.png" alt=""></a> SBK Women University, Brewery Road, Quetta, Pakistan</div>
</div>

<div class="contact-map">
<iframe src="https://maps.google.com/maps?q=SBK%20Women%20University%20Quetta&output=embed"></iframe>
</div>

</div>
</section>
<!-- contact section ends  -->

<!-- FOOTER -->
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
<img src="khushdilkhanlogo.png" style="height:80px;">
<span style="font-size:13px;">@khushdil khan travels</span>
</div>
<li class="center-item" style="font-size: 10px; line-height: 1.5; text-align: center;">
    Developer Engr.Aurangzaib Kakar
</li>



<div style="display:flex;gap:5px;">
<a href="https://www.instagram.com/zaibkakar92"><img src="instagram.png" alt="instagram icon" height="40" width="40"></a>
<a href="https://www.youtube.com/channel/UC9udG5eqR72gPX6R0IY4TWw"><img src="youtube.png" alt="youtube icon" height="35" width="35"></a>
<a href="https://www.facebook.com/zaibkakar92"><img src="facebook.png" alt="facebook icon" height="35" width="35"></a>
<a href="https://web.whatsapp.com"><img src="whatsapp.png" alt="whatsapp icon" height="35" width="35"></a>
<a href="https://www.tiktok.com/en"><img src="tiktok.png" alt="tiktok icon" height="35" width="35"></a>
</div>

</div>

</footer>

<script>

/* CLOCK */
function updateClock(){
const now=new Date();

const options={
day:'2-digit',
month:'2-digit',
year:'numeric',
hour:'numeric',
minute:'numeric',
second:'numeric',
hour12:true
};

document.getElementById('clock').innerText=now.toLocaleString('en-GB',options);
}

setInterval(updateClock,1000);
updateClock();

/* SEARCH ROUTE FUNCTION */
function openRoutePage(){

<?php if(!isset($_SESSION['user'])): ?>
alert('Please Login or Register First to Search Cars');
window.location.href='login.html';
return;
<?php endif; ?>

const fromCity=document.getElementById("from").value;
const toCity=document.getElementById("to").value;

if(fromCity===toCity){
alert("Departure and Destination cannot be the same!");
return;
}

const route = fromCity + toCity;
window.location.href = "route.php?route=" + route;
}

/* CITY DROPDOWN LOGIC */

const fromSelect=document.getElementById("from");
const toSelect=document.getElementById("to");

function updateCityOptions(){

const fromValue=fromSelect.value;
const toValue=toSelect.value;

Array.from(toSelect.options).forEach(option=>{
option.disabled=(option.value===fromValue);
});

Array.from(fromSelect.options).forEach(option=>{
option.disabled=(option.value===toValue);
});

}

fromSelect.addEventListener("change",updateCityOptions);
toSelect.addEventListener("change",updateCityOptions);
updateCityOptions();

</script>

</body>
</html>

