<?php session_start();
include('db.php');

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email = ? OR student_id = ?");
    $check->bind_param("ss", $email, $student_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "Student ID or Email already registered!";
    } else {
        $sql = $conn->prepare("INSERT INTO users (student_id, fullname, email, password) VALUES (?, ?, ?, ?)");
        $sql->bind_param("ssss", $student_id, $fullname, $email, $password);
        if ($sql->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Something went wrong!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register - MEC students mental</title>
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
        margin-top: 10px;
        background-color: #2ba682;
        color: white;
        border: none;
        border-radius: 40px;
        font-weight: bold;
        cursor: pointer;
    }
    button:hover{
        background-color: #248f70;
    }
    a{
        color: #2ba682;
        text-decoration: none;
    }
    </style>
    </head>
    <body>
        <div class="box">
            <h2>Create Account</h2>
            <?php if(!empty($error)) echo "<p style='color:#ff5555;'>$error</p>"; ?>
            <form action="register.php" method="POST">
                <input type="text" name="fullname" required placeholder="Full Name"><br>
                <input type="text" name="student_id" required placeholder="Student ID"><br>
                <input type="email" name="email" required placeholder="Your College Emaile"><br>
                <input type="password" name="password" required placeholder="Password"><br>
                <button type="submit">Register</button>
</form>
        <p style="font-size: 13px; color: #777; margin-top: 15px;">
        Already have an account? <a href="login.php">Login here</a><br><br>
        <a href="index.php">Back to Home</a>
</p>
</div>
</body>
</html>