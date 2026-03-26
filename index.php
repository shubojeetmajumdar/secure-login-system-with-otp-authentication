<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $otp = rand(1000, 9999);

        mysqli_query($conn, "UPDATE users SET otp='$otp' WHERE email='$email'");

        // ⚠️ Mail may not work in XAMPP
        mail($email, "Your OTP Code", "Your OTP is: $otp");

        $_SESSION['email'] = $email;
        header("Location: verify_otp.php");
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body {
    margin: 0;
    padding: 0;
    font-family: Arial;

    /* 🖼️ Background Image */
    background: url('https://i.pinimg.com/736x/83/59/5c/83595c36acba3c946ba320da80800aab.jpg');
    background-size: cover;
    background-position: center;
    height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;
}

/* 📦 Login Box */
.container {
    background: white;
    padding: 35px;
    border-radius: 8px;
    width: 320px;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
    text-align: center;
}

h2 {
    margin-bottom: 20px;
}

input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button {
    width: 100%;
    padding: 10px;
    background: #667eea;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #5a67d8;
}

a {
    text-decoration: none;
    color: #667eea;
}
</style>
</head>

<body>

<div class="container">
    <h2>Login</h2>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <button name="login">Send OTP</button>
    </form>

    <p>Don't have account? <a href="register.php">Register</a></p>
</div>

</body>
</html>