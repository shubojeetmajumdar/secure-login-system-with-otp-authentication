<?php
session_start();
include 'db.php';

// If user directly opens page without login
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
}

if (isset($_POST['verify'])) {
    $otp = $_POST['otp'];
    $email = $_SESSION['email'];

    $sql = "SELECT * FROM users WHERE email='$email' AND otp='$otp'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['user'] = $email;
        header("Location: dashboard.php");
    } else {
        $error = "Invalid OTP!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>

<style>
body {
    margin: 0;
    padding: 0;
    font-family: Arial;

    /* 🖼️ Background Image */
    background: url('https://i.pinimg.com/736x/0e/81/a8/0e81a8fe9aae5937f71bf13fc3d35843.jpg');
    background-size: cover;
    background-position: center;
    height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;
}

/* 📦 Box */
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
    background: #ff9800;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #e68900;
}
</style>
</head>

<body>

<div class="container">
    <h2>Verify OTP</h2>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button name="verify">Verify</button>
    </form>
</div>

</body>
</html>