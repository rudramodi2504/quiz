<?php
// Start session
session_start();

// Database connection
//$con = mysqli_connect('localhost', 'root', '', 'internship');

/*if (!$con) {
    die("Database not connected: " . mysqli_connect_error());
}*/

// Handle login
if (isset($_POST['click'])) {
    $email = ['email'];
    $password = ['password'];

    // Check user
    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        // Verify password (assuming plain text for now; use password_hash in production)
        if ($user['password'] === $password) {
            $_SESSION['user_email'] = $user['email'];
            header("Location: dashboard.php"); // Redirect after login
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6fb;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    form {
        background: #fff;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        width: 300px;
        text-align: center;
    }

    h2 {
        margin-bottom: 20px;
        color: #333;
    }

    input[type="email"],
    input[type="password"] {
        width: 90%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button {
        width: 95%;
        padding: 10px;
        margin-top: 15px;
        background: #4CAF50;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }

    button:hover {
        background: #45a049;
    }

    .error {
        color: red;
        margin-bottom: 10px;
        font-size: 14px;
    }
</style>
</head>
<body>

<form action="" method="POST">
    <h2>Login</h2>
    
    <?php if(isset($error)){ echo '<div class="error">'.$error.'</div>'; } ?>

    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="click">Login</button>
</form>

</body>
</html>
