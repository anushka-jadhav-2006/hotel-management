<?php
// ==========================================
// index.php
// Royal Stay Hotel - Premium Homepage
// ==========================================

// Start session
session_start();

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get username
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Royal Stay Hotel</title>

<style>
/* ===================================== */
/* Premium Black Gold Theme */
/* ===================================== */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
    scroll-behavior:smooth;
}

body{
    background:#0b0b0b;
    color:white;
}

/* Navbar */

nav{
    background:#111;
    padding:18px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid rgba(255,215,0,0.3);
    position:sticky;
    top:0;
    z-index:1000;
}

.logo{
    color:gold;
    font-size:28px;
    font-weight:bold;
}

nav ul{
    list-style:none;
    display:flex;
    gap:25px;
}

nav ul li a{
    color:white;
    text-decoration:none;
    transition:0.3s;
    font-size:15px;
}

nav ul li a:hover{
    color:gold;
}

.welcome{
    color:#ddd;
    font-size:14px;
}

/* Hero */

.hero{
    min-height:90vh;
    background:linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.65)),
    url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1500&q=80');
    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    padding:20px;
}

.hero-content{
    animation:fadeUp 1.2s ease;
}

.hero h1{
    font-size:55px;
    color:gold;
    margin-bottom:15px;
}

.hero p{
    font-size:20px;
    color:#eee;
    margin-bottom:30px;
}

.btn{
    display:inline-block;
    padding:14px 28px;
    background:gold;
    color:black;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

.btn:hover{
    transform:scale(1.05);
    background:#ffd700;
}

/* Sections */

section{
    padding:70px 8%;
}

.title{
    text-align:center;
    color:gold;
    font-size:34px;
    margin-bottom:20px;
}

.about p{
    max-width:850px;
    margin:auto;
    text-align:center;
    line-height:1.8;
    color:#ddd;
    font-size:17px;
}

/* Rooms */

.rooms-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
    margin-top:35px;
}

.card{
    background:#141414;
    border:1px solid rgba(255,215,0,0.2);
    border-radius:18px;
    overflow:hidden;
    transition:0.4s;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 10px 25px rgba(255,215,0,0.18);
}

.room-img{
    height:220px;
    background-size:cover;
    background-position:center;
}

.card-content{
    padding:20px;
}

.card h3{
    color:gold;
    margin-bottom:10px;
}

.card p{
    color:#ccc;
    line-height:1.6;
    margin-bottom:15px;
}

.price{
    font-size:24px;
    color:white;
    margin-bottom:15px;
    font-weight:bold;
}

/* Footer */

footer{
    background:#111;
    padding:30px 8%;
    text-align:center;
    color:#bbb;
    border-top:1px solid rgba(255,215,0,0.2);
}

footer p{
    margin:8px 0;
}

/* Animation */

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(40px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* Responsive */

@media(max-width:900px){

    nav{
        flex-direction:column;
        gap:15px;
    }

    nav ul{
        flex-wrap:wrap;
        justify-content:center;
    }

    .hero h1{
        font-size:38px;
    }

    .hero p{
        font-size:18px;
    }
}

@media(max-width:500px){

    .hero h1{
        font-size:30px;
    }

    .title{
        font-size:28px;
    }
}
</style>
</head>

<body>

<!-- Navbar -->
<nav>
    <div class="logo">Royal Stay Hotel</div>

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="#rooms">Rooms</a></li>
        <li><a href="book.php">Book Room</a></li>
        <li><a href="bookings.php">My Bookings</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>

    <div class="welcome">Welcome, <?php echo $username; ?></div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Luxury Stay Experience</h1>
        <p>Comfort, Elegance and Royal Hospitality Await You</p>
        <a href="book.php" class="btn">Book Now</a>
    </div>
</section>

<!-- About -->
<section class="about">
    <h2 class="title">About Us</h2>
    <p>
        Royal Stay Hotel offers world-class accommodation with elegant rooms,
        premium service, modern facilities and unforgettable comfort.
        Whether for business or vacation, enjoy a royal experience with us.
    </p>
</section>

<!-- Rooms -->
<section id="rooms">
    <h2 class="title">Our Premium Rooms</h2>

    <div class="rooms-grid">

        <!-- Deluxe -->
        <div class="card">
            <div class="room-img" style="background-image:url('https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=900&q=80');"></div>
            <div class="card-content">
                <h3>Deluxe Room</h3>
                <p>Elegant interiors with king bed, AC, smart TV and balcony comfort.</p>
                <div class="price">₹3000</div>
                <a href="book.php" class="btn">Book Now</a>
            </div>
        </div>

        <!-- Standard -->
        <div class="card">
            <div class="room-img" style="background-image:url('https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=900&q=80');"></div>
            <div class="card-content">
                <h3>Standard Room</h3>
                <p>Affordable comfort with clean interiors, WiFi and essential amenities.</p>
                <div class="price">₹2000</div>
                <a href="book.php" class="btn">Book Now</a>
            </div>
        </div>

        <!-- Suite -->
        <div class="card">
            <div class="room-img" style="background-image:url('https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=900&q=80');"></div>
            <div class="card-content">
                <h3>Suite Room</h3>
                <p>Luxury suite with living area, premium décor and exclusive services.</p>
                <div class="price">₹5000</div>
                <a href="book.php" class="btn">Book Now</a>
            </div>
        </div>

    </div>
</section>

<!-- Footer -->
<footer>
    <p>📍 Royal Stay Hotel, Pune, Maharashtra</p>
    <p>📞 +91 98765 43210 | ✉ info@royalstayhotel.com</p>
    <p>© 2026 Royal Stay Hotel. All Rights Reserved.</p>
</footer>

</body>
</html>