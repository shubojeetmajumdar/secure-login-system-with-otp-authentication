<?php
include 'db.php';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) 
            VALUES ('$name', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        $success = "Registered Successfully!";
    } else {
        $error = "Email already exists!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>
body {
    margin: 0;
    padding: 0;
    font-family: Arial;

    /* 👉 Background Image */
    background: url('https://i.pinimg.com/1200x/ce/30/79/ce30792bf6a95375bae71725d6cc1b22.jpg');
    background-size: cover;
    background-position: center;
    height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;
}

/* 👉 Solid Card (NOT glass) */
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
    background: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #45a049;
}

p {
    margin-top: 10px;
}

a {
    text-decoration: none;
    color: #4CAF50;
}
</style>
</head>

<body>

<div class="container">
    <h2>Create Account</h2>

    <?php 
    if(isset($success)) echo "<p style='color:green;'>$success</p>";
    if(isset($error)) echo "<p style='color:red;'>$error</p>";
    ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="register">Register</button>
    </form>

    <p>Already have an account? <a href="index.php">Login</a></p>
</div>

</body>
</html>