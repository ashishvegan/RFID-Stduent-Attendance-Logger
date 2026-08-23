<?php
session_start();
include 'title.php';
include 'db.php'; // Database connection file

$message = '';
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = sha1($_POST['password']);

    $query = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
        $_SESSION['admin_name'] = $row['name'];
        $_SESSION['admin_id'] = $row['id'];
        header("Location: dashboard.php");
        exit();
    }else{
        $message = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $title; ?> - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css"/>
</head>
<body class="blue lighten-5">
<div class="container">
    <div class="row" style="margin-top:100px;">
        <div class="col s12 m6 offset-m3">
            <div class="card">
                <div class="card-content">
                    <span class="card-title center"><?php echo $title; ?> - Login</span>
                    <?php if($message != ''): ?>
                        <p class="red-text center"><?php echo $message; ?></p>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="input-field">
                            <input type="email" name="email" required>
                            <label>Email</label>
                        </div>
                        <div class="input-field">
                            <input type="password" id="password" name="password" required>
                            <label>Password</label>
                        </div>
                        <p>
                            <label>
                                <input type="checkbox" onclick="showPassword()"/>
                                <span>Show Password</span>
                            </label>
                        </p>
                        <button class="btn teal" type="submit" name="login" style="width:100%;">Login</button>
                    </form>
                    <p class="center" style="margin-top:10px;">
                        <a href="register.php">Register</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function showPassword(){
    var x = document.getElementById("password");
    if(x.type === "password") x.type = "text";
    else x.type = "password";
}
</script>
</body>
</html>
