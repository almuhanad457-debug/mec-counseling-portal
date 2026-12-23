<?php session_start();
include('db.php');

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = $conn->prepare("SELECT id, fullname, password FROM users WHERE email = ?");
    $sql->bind_param("s", $email);
    $sql->execute();
    $sql->store_result();

    if ($sql->num_rows > 0) {
        $sql->bind_result($id, $fullname, $hashed_password);
        $sql->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['fullname'] = $fullname;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Email not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - MEC students mental</title>
<style>
    body{
        background-color: #121212;
        color: #fff;
        font-family: Arial, sans-serif;
        text-align: center;
        padding-top: 50px;
    }
    box{
        width: 300px;
        margin: 0 auto;
        background-color: #4d3d3d;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #333;
    }
    input{
        width: 50%;
        padding: 8px;
        margin: 10px 0;
        background-color: #121212;
        border: 1px solid #444;
        color: #fff;
        border-radius: 4px;
    }
    button{
        width: 50%;
        padding: 10px;
        background-color: #2ba682;
        color: white;
        border: none;
        border-radius: 40px;
        font-weight: bold;
        cursor: pointer;
    }
    a{
        color: #2ba682;
        text-decoration: none;
    }

    </style>
    </head>
    <body>
        <div class="box">
            <h2>Log In</h2>
            <?php if(!empty($error)) echo "<p style='color:#ff5555;'>$error</p>"; ?>
            <form action="login.php"method="POST">
                <input type="email"name="email"required placeholder="College Email"<br>
                <input type="password"name="password"required placeholder="Password"<br>
                <button type="submit">Login</button>
</form>
<p style="font-size: 13px; color: #777;">
    <a href="index.php">Back to Home</a>
</p>
</div>
</body>
</html>   
