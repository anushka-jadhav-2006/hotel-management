<?php
// ==========================================
// admin.php
// Royal Stay Hotel - Premium Admin Dashboard
// ==========================================

session_start();
include 'db.php';

/* ==========================================
   SIMPLE ADMIN LOGIN
   Username : admin
   Password : admin123
========================================== */

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit();
}

// Login Submit
if (isset($_POST['admin_login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "admin123") {
        $_SESSION['admin_login'] = true;
    } else {
        $error = "Invalid Admin Login!";
    }
}

// Check login
if (!isset($_SESSION['admin_login'])) {
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Login</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#000,#111,#1a1a1a);
}

.box{
    width:380px;
    background:#111;
    border:2px solid gold;
    padding:30px;
    border-radius:18px;
}

h2{
    text-align:center;
    color:gold;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:14px;
    margin-bottom:15px;
    border:none;
    border-radius:8px;
    background:#222;
    color:white;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:8px;
    background:gold;
    font-weight:bold;
    cursor:pointer;
}

.error{
    color:#ff5555;
    text-align:center;
    margin-bottom:15px;
}
</style>
</head>

<body>

<div class="box">
<h2>Admin Login</h2>

<?php if(isset($error)){ echo "<div class='error'>$error</div>"; } ?>

<form method="POST">
<input type="text" name="username" placeholder="Admin Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="admin_login">Login</button>
</form>

</div>

</body>
</html>
<?php
exit();
}

/* ==========================================
   ACTIONS
========================================== */

// Confirm Booking
if (isset($_GET['confirm'])) {
    $id = $_GET['confirm'];
    mysqli_query($conn, "UPDATE bookings SET status='Confirmed' WHERE id='$id'");
    header("Location: admin.php");
    exit();
}

// Cancel Booking
if (isset($_GET['cancel'])) {
    $id = $_GET['cancel'];
    mysqli_query($conn, "UPDATE bookings SET status='Cancelled' WHERE id='$id'");
    header("Location: admin.php");
    exit();
}

// Delete Booking
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM bookings WHERE id='$id'");
    header("Location: admin.php");
    exit();
}

/* ==========================================
   COUNTS
========================================== */

$total_users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM users"))['total'];

$total_bookings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM bookings"))['total'];

$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM bookings WHERE status='Pending'"))['total'];

$confirmed = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM bookings WHERE status='Confirmed'"))['total'];

/* ==========================================
   DATA
========================================== */

$users = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");
$bookings = mysqli_query($conn,"SELECT * FROM bookings ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Dashboard</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    background:#0b0b0b;
    color:white;
    padding:20px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    flex-wrap:wrap;
    gap:10px;
}

.title{
    color:gold;
    font-size:32px;
    font-weight:bold;
}

.logout{
    background:gold;
    color:black;
    padding:10px 18px;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
}

/* Cards */

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
    margin-bottom:30px;
}

.card{
    background:#111;
    border:1px solid rgba(255,215,0,0.3);
    padding:25px;
    border-radius:18px;
    text-align:center;
}

.card h3{
    color:#ccc;
    margin-bottom:10px;
}

.card h1{
    color:gold;
    font-size:38px;
}

/* Tables */

.section-title{
    color:gold;
    font-size:26px;
    margin:25px 0 15px;
}

.table-wrap{
    overflow-x:auto;
}

table{
    width:100%;
    min-width:900px;
    border-collapse:collapse;
    background:#111;
    border-radius:15px;
    overflow:hidden;
}

th{
    background:gold;
    color:black;
    padding:14px;
    text-align:left;
}

td{
    padding:12px;
    border-bottom:1px solid #222;
    color:#ddd;
}

tr:hover{
    background:#1a1a1a;
}

.btn{
    padding:6px 10px;
    text-decoration:none;
    border-radius:6px;
    color:white;
    font-size:13px;
    display:inline-block;
    margin:2px;
}

.green{background:#16a34a;}
.red{background:#dc2626;}
.gray{background:#555;}

.pending{color:#ffcc00;font-weight:bold;}
.confirmed{color:#00ff66;font-weight:bold;}
.cancelled{color:#ff4444;font-weight:bold;}

@media(max-width:700px){
    .title{
        font-size:26px;
    }
}
</style>
</head>

<body>

<div class="header">
    <div class="title">Royal Stay Admin Dashboard</div>
    <a href="admin.php?logout=1" class="logout">Logout</a>
</div>

<!-- Cards -->
<div class="cards">

    <div class="card">
        <h3>Total Users</h3>
        <h1><?php echo $total_users; ?></h1>
    </div>

    <div class="card">
        <h3>Total Bookings</h3>
        <h1><?php echo $total_bookings; ?></h1>
    </div>

    <div class="card">
        <h3>Pending</h3>
        <h1><?php echo $pending; ?></h1>
    </div>

    <div class="card">
        <h3>Confirmed</h3>
        <h1><?php echo $confirmed; ?></h1>
    </div>

</div>

<!-- Users Table -->
<div class="section-title">All Users</div>

<div class="table-wrap">
<table>
<tr>
<th>ID</th>
<th>Username</th>
<th>Email</th>
<th>Created</th>
</tr>

<?php while($u = mysqli_fetch_assoc($users)) { ?>
<tr>
<td><?php echo $u['id']; ?></td>
<td><?php echo $u['username']; ?></td>
<td><?php echo $u['email']; ?></td>
<td><?php echo $u['created_at']; ?></td>
</tr>
<?php } ?>

</table>
</div>

<!-- Booking Table -->
<div class="section-title">All Bookings</div>

<div class="table-wrap">
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Room</th>
<th>Checkin</th>
<th>Checkout</th>
<th>Guests</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php while($b = mysqli_fetch_assoc($bookings)) { 

$statusClass = "pending";

if($b['status']=="Confirmed"){ $statusClass="confirmed"; }
if($b['status']=="Cancelled"){ $statusClass="cancelled"; }

?>

<tr>
<td><?php echo $b['id']; ?></td>
<td><?php echo $b['fullname']; ?></td>
<td><?php echo $b['room_type']; ?></td>
<td><?php echo $b['checkin_date']; ?></td>
<td><?php echo $b['checkout_date']; ?></td>
<td><?php echo $b['guests']; ?></td>
<td class="<?php echo $statusClass; ?>">
<?php echo $b['status']; ?>
</td>

<td>
<a class="btn green" href="admin.php?confirm=<?php echo $b['id']; ?>">Confirm</a>

<a class="btn gray" href="admin.php?cancel=<?php echo $b['id']; ?>">Cancel</a>

<a class="btn red" href="admin.php?delete=<?php echo $b['id']; ?>"
onclick="return confirm('Delete booking?')">Delete</a>
</td>

</tr>

<?php } ?>

</table>
</div>

</body>
</html>