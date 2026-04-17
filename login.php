<?php
// ==========================================
// login.php
// Royal Stay Hotel - Premium Login Page
// ==========================================

// Start session
session_start();

// Include database connection
include 'db.php';

$message = "";

// Check form submit
if (isset($_POST['login'])) {

    // Get input values
    $login_input = trim($_POST['login_input']); // email or username
    $password    = $_POST['password'];

    // Check user by email OR username
    $sql = "SELECT * FROM users 
            WHERE email='$login_input' 
            OR username='$login_input'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        // Verify hashed password
        if (password_verify($password, $row['password'])) {

            // Store session data
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            echo "<script>
                    alert('Login Successful!');
                    window.location='index.php';
                  </script>";
            exit();

        } else {
            $message = "Invalid Password!";
        }

    } else {
        $message = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Royal Stay Hotel</title>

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
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#000,#111,#1a1a1a);
    padding:20px;
}

.container{
    width:100%;
    max-width:420px;
    background:#111;
    border:2px solid gold;
    border-radius:18px;
    padding:35px;
    box-shadow:0 0 25px rgba(255,215,0,0.25);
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

.remember{
    display:flex;
    align-items:center;
    gap:10px;
    color:#ddd;
    margin-bottom:18px;
    font-size:14px;
}

.remember input{
    width:16px;
    height:16px;
    accent-color:gold;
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
    transform:scale(1.02);
    background:#ffd700;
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
    <div class="subtitle">Luxury Member Login</div>

    <?php
    if($message!=""){
        echo "<div class='message'>$message</div>";
    }
    ?>

    <form method="POST" onsubmit="return validateForm()">

        <div class="input-box">
            <input type="text" name="login_input" id="login_input"
            placeholder="Email or Username">
        </div>

        <div class="input-box">
            <input type="password" name="password" id="password"
            placeholder="Password">
        </div>

        <div class="remember">
            <input type="checkbox">
            <label>Remember Me</label>
        </div>

        <button type="submit" name="login">Login</button>

    </form>

    <div class="link">
        Don't have account?
        <a href="register.php">Register</a>
    </div>

</div>

<script>
// =======================================
// JavaScript Validation
// =======================================

function validateForm()
{
    let login = document.getElementById("login_input").value.trim();
    let password = document.getElementById("password").value.trim();

    if(login == "" || password == "")
    {
        alert("Please fill all fields.");
        return false;
    }

    return true;
}
</script>

</body>
</html>