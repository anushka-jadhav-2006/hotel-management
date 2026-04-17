<?php
// ==========================================
// book.php
// Royal Stay Hotel - Book Room Page
// ==========================================

// Start session
session_start();

// Check login session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Include database
include 'db.php';

// Logged user id
$user_id = $_SESSION['user_id'];

$message = "";

// Booking submit
if (isset($_POST['book_now'])) {

    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $room_type = $_POST['room_type'];
    $checkin = $_POST['checkin_date'];
    $checkout = $_POST['checkout_date'];
    $guests = $_POST['guests'];
    $request = trim($_POST['special_request']);

    $sql = "INSERT INTO bookings
            (user_id, fullname, phone, email, room_type, checkin_date, checkout_date, guests, special_request, status)
            VALUES
            ('$user_id','$fullname','$phone','$email','$room_type','$checkin','$checkout','$guests','$request','Pending')";

    if (mysqli_query($conn, $sql)) {

        echo "<script>
                alert('Booking Successful!');
                window.location='bookings.php';
              </script>";
        exit();

    } else {
        $message = "Booking failed!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Room | Royal Stay Hotel</title>

<style>
/* ===================================== */
/* Premium Black Gold Theme */
/* ===================================== */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#000,#111,#1a1a1a);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:25px;
}

.container{
    width:100%;
    max-width:700px;
    background:#111;
    border:2px solid gold;
    border-radius:18px;
    padding:35px;
    box-shadow:0 0 25px rgba(255,215,0,0.20);
}

.logo{
    text-align:center;
    color:gold;
    font-size:34px;
    font-weight:bold;
}

.subtitle{
    text-align:center;
    color:#ccc;
    margin-top:8px;
    margin-bottom:28px;
}

.row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

.input-box{
    margin-bottom:18px;
}

.input-box input,
.input-box select,
.input-box textarea{
    width:100%;
    padding:14px;
    border:none;
    outline:none;
    border-radius:8px;
    background:#222;
    color:white;
    border:1px solid #333;
    font-size:15px;
}

.input-box textarea{
    resize:none;
    height:110px;
}

.input-box input:focus,
.input-box select:focus,
.input-box textarea:focus{
    border:1px solid gold;
}

button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:8px;
    background:gold;
    color:black;
    font-size:17px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.02);
    background:#ffd700;
}

.message{
    text-align:center;
    color:#ff6666;
    margin-bottom:15px;
}

.back{
    text-align:center;
    margin-top:18px;
}

.back a{
    color:gold;
    text-decoration:none;
}

@media(max-width:700px){
    .row{
        grid-template-columns:1fr;
    }

    .container{
        padding:25px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="logo">Royal Stay Hotel</div>
    <div class="subtitle">Luxury Room Reservation</div>

    <?php
    if($message!=""){
        echo "<div class='message'>$message</div>";
    }
    ?>

    <form method="POST" onsubmit="return validateBooking()">

        <div class="row">

            <div class="input-box">
                <input type="text" name="fullname" id="fullname" placeholder="Full Name">
            </div>

            <div class="input-box">
                <input type="text" name="phone" id="phone" placeholder="Phone Number">
            </div>

        </div>

        <div class="row">

            <div class="input-box">
                <input type="email" name="email" id="email" placeholder="Email">
            </div>

            <div class="input-box">
                <select name="room_type" id="room_type">
                    <option value="">Select Room Type</option>
                    <option>Deluxe Room</option>
                    <option>Standard Room</option>
                    <option>Suite Room</option>
                </select>
            </div>

        </div>

        <div class="row">

            <div class="input-box">
                <input type="date" name="checkin_date" id="checkin_date">
            </div>

            <div class="input-box">
                <input type="date" name="checkout_date" id="checkout_date">
            </div>

        </div>

        <div class="input-box">
            <input type="number" name="guests" id="guests" placeholder="Number of Guests">
        </div>

        <div class="input-box">
            <textarea name="special_request" id="special_request" placeholder="Special Request"></textarea>
        </div>

        <button type="submit" name="book_now">Book Now</button>

    </form>

    <div class="back">
        <a href="index.php">← Back to Home</a>
    </div>

</div>

<script>
// ====================================
// Booking Form Validation
// ====================================

function validateBooking()
{
    let fullname = document.getElementById("fullname").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let email = document.getElementById("email").value.trim();
    let room = document.getElementById("room_type").value;
    let checkin = document.getElementById("checkin_date").value;
    let checkout = document.getElementById("checkout_date").value;
    let guests = document.getElementById("guests").value.trim();

    if(fullname=="" || phone=="" || email=="" || room=="" || checkin=="" || checkout=="" || guests=="")
    {
        alert("Please fill all required fields.");
        return false;
    }

    if(checkout <= checkin)
    {
        alert("Check-out date must be after Check-in date.");
        return false;
    }

    return true;
}
</script>

</body>
</html>