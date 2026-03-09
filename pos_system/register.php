<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost","root","","pos_system");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['register'])){

    $username = $_POST['username'];  // match form input
    $password = $_POST['password'];  // match form input

    // match database columns
    $sql = "INSERT INTO users (user_name, pass_word, ROLE) VALUES ('$username', '$password', 'admin')";

    if(mysqli_query($conn,$sql)){
        header("Location: login.php");
        exit();
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>
<body>

<h2>Register</h2>

<form method="POST">
<label>Username</label><br>
<input type="text" name="username" required><br><br>

<label>Password</label><br>
<input type="password" name="password" required><br><br>

<button type="submit" name="register">Register</button>
</form>

<br>
<a href="login.php">Back to Login</a>

</body>
</html>