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
<body class="login-body">

<div>

<?php if(isset($error)) echo "<p style='
    background-color: #fff0f0;
    border: 1px solid #e8a0a0;
    border-left: 5px solid #cc3333;
    border-radius: 6px;
    padding: 14px 18px;
    color: red;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    gap: 10px;
    text-align: left;'>
    $error</p>"; 
    ?>

<form method="POST">

<div>
    
    <div class="logo">
        <h1>HAPPY CART</h1>
    </div>

<label>Username</label>
<input type="text" name="username" placeholder="Enter your username">

<label>Password</label>
<input type="password" name="password" placeholder="Enter your password">

<button class="btn-login" type="submit" name="login">Login</button>
</form>

</div>

<br> 
<a class="register" href="register.php">Create Account</a>

</div>

</body>
</html>