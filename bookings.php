<?php
// ==========================================
// bookings.php
// Royal Stay Hotel - My Bookings Page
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

// Current logged user id
$user_id = $_SESSION['user_id'];

// Fetch only current user bookings
$sql = "SELECT * FROM bookings 
        WHERE user_id='$user_id'
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Bookings | Royal Stay Hotel</title>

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
    background:linear-gradient(135deg,#000,#111,#1a1a1a);
    min-height:100vh;
    padding:30px 20px;
    color:white;
}

.container{
    max-width:1300px;
    margin:auto;
    background:#111;
    border:2px solid gold;
    border-radius:18px;
    padding:30px;
    box-shadow:0 0 25px rgba(255,215,0,0.18);
}

.title{
    text-align:center;
    color:gold;
    font-size:34px;
    margin-bottom:25px;
}

/* Table Responsive */

.table-wrap{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:1000px;
}

table th{
    background:gold;
    color:black;
    padding:14px;
    text-align:left;
    font-size:15px;
}

table td{
    padding:14px;
    border-bottom:1px solid #333;
    color:#ddd;
    font-size:14px;
}

tr:hover{
    background:#1a1a1a;
}

/* Status Colors */

.pending{
    color:#ffcc00;
    font-weight:bold;
}

.confirmed{
    color:#00ff66;
    font-weight:bold;
}

.cancelled{
    color:#ff4444;
    font-weight:bold;
}

/* Buttons */

.btn-area{
    text-align:center;
    margin-top:25px;
}

.btn{
    display:inline-block;
    padding:12px 24px;
    background:gold;
    color:black;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

.btn:hover{
    transform:scale(1.03);
    background:#ffd700;
}

.no-data{
    text-align:center;
    color:#ccc;
    padding:25px;
}

/* Responsive */

@media(max-width:768px){

    .container{
        padding:18px;
    }

    .title{
        font-size:28px;
    }
}
</style>
</head>

<body>

<div class="container">

    <h1 class="title">My Bookings</h1>

    <div class="table-wrap">

        <table>
            <tr>
                <th>Booking ID</th>
                <th>Full Name</th>
                <th>Room Type</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Guests</th>
                <th>Request</th>
                <th>Status</th>
                <th>Booking Date</th>
            </tr>

            <?php
            if(mysqli_num_rows($result) > 0)
            {
                while($row = mysqli_fetch_assoc($result))
                {
                    $status = $row['status'];
                    $class = "pending";

                    if($status == "Confirmed"){
                        $class = "confirmed";
                    }
                    elseif($status == "Cancelled"){
                        $class = "cancelled";
                    }

                    echo "<tr>
                            <td>".$row['id']."</td>
                            <td>".$row['fullname']."</td>
                            <td>".$row['room_type']."</td>
                            <td>".$row['checkin_date']."</td>
                            <td>".$row['checkout_date']."</td>
                            <td>".$row['guests']."</td>
                            <td>".$row['special_request']."</td>
                            <td class='$class'>".$row['status']."</td>
                            <td>".$row['created_at']."</td>
                          </tr>";
                }
            }
            else
            {
                echo "<tr>
                        <td colspan='9' class='no-data'>
                        No bookings found.
                        </td>
                      </tr>";
            }
            ?>

        </table>

    </div>

    <div class="btn-area">
        <a href="index.php" class="btn">← Back to Home</a>
    </div>

</div>

</body>
</html>