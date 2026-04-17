<?php
// ==========================================
// register.php
// Royal Stay Hotel - Premium Register Page
// ==========================================

// Include database connection
include 'db.php';

$message = "";

// Check form submitted
if (isset($_POST['register'])) {

    // Get form data
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Hash password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check duplicate email
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $message = "Email already registered!";
    } else {

        // Insert user data
        $sql = "INSERT INTO users (username, email, password) 
                VALUES ('$username', '$email', '$hashed_password')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>
                    alert('Registration Successful!');
                    window.location='login.php';
                  </script>";
            exit();
        } else {
            $message = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | Royal Stay Hotel</title>

<style>
/* ============================= */
/* Premium Black Gold Theme */
/* ============================= */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body{
    background: linear-gradient(135deg,#000,#111,#1a1a1a);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.container{
    width:100%;
    max-width:420px;
    background:#111;
    border:2px solid gold;
    border-radius:18px;
    padding:35px;
    box-shadow:0 0 25px rgba(255,215,0,0.3);
}

.logo{
    text-align:center;
    color:gold;
    font-size:32px;
    font-weight:bold;
    margin-bottom:8px;
}

.subtitle{
    text-align:center;
    color:#ccc;
    margin-bottom:25px;
}

.input-box{
    margin-bottom:18px;
}

.input-box input{
    width:100%;
    padding:14px;
    border:none;
    outline:none;
    border-radius:8px;
    background:#222;
    color:white;
    font-size:15px;
    border:1px solid #333;
}

.input-box input:focus{
    border:1px solid gold;
}

button{
    width:100%;
    padding:14px;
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
    background:#ffd700;
    transform:scale(1.02);
}

.link{
    text-align:center;
    margin-top:18px;
    color:#ddd;
}

.link a{
    color:gold;
    text-decoration:none;
}

.message{
    text-align:center;
    color:#ff6666;
    margin-bottom:15px;
}

.success{
    color:lightgreen;
}

@media(max-width:500px){
    .container{
        padding:25px;
    }
}
</style>
</head>
<body>

<div class="container">

    <div class="logo">Royal Stay Hotel</div>
    <div class="subtitle">Create Your Luxury Account</div>

    <?php
    if($message!=""){
        echo "<div class='message'>$message</div>";
    }
    ?>

    <form method="POST" onsubmit="return validateForm()">

        <div class="input-box">
            <input type="text" name="username" id="username" placeholder="Username">
        </div>

        <div class="input-box">
            <input type="text" name="email" id="email" placeholder="Email">
        </div>

        <div class="input-box">
            <input type="password" name="password" id="password" placeholder="Password">
        </div>

        <div class="input-box">
            <input type="password" id="confirm_password" placeholder="Confirm Password">
        </div>

        <button type="submit" name="register">Register</button>

    </form>

    <div class="link">
        Already have account? <a href="login.php">Login</a>
    </div>

</div>

<script>
// ======================================
// JavaScript Validation
// ======================================

function validateForm()
{
    let username = document.getElementById("username").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm_password").value;

    // Empty fields check
    if(username=="" || email=="" || password=="" || confirmPassword=="")
    {
        alert("Please fill all fields.");
        return false;
    }

    // Email validation
    let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

    if(!email.match(emailPattern))
    {
        alert("Enter valid email address.");
        return false;
    }

    // Password match
    if(password !== confirmPassword)
    {
        alert("Passwords do not match.");
        return false;
    }

    // Password length
    if(password.length < 6)
    {
        alert("Password must be at least 6 characters.");
        return false;
    }

    return true;
}
</script>

</body>
</html>