<?php
session_start();

$conn = mysqli_connect("localhost","root","","pos_system");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // match database columns
    $sql = "SELECT * FROM users WHERE user_name='$username' AND pass_word='$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $user['user_name'];
        $_SESSION['users_id'] = $user['users_id'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Login</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
<label>Username</label><br>
<input type="text" name="username" required><br><br>

<label>Password</label><br>
<input type="password" name="password" required><br><br>

<button type="submit" name="login">Login</button>
</form>

<br>
<a href="register.php">Create Account</a>

</body>
</html>