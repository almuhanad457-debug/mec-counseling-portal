<?php session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<HTML>
<head>
    <meta charset="UTF-8">
    <title>MEC students mental - health counsoling portal</title>
    <style>
        body{
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #121212;
            color: #e0e0e0;
            margin: 0;
            padding: 0;
            direction: 0;
            text-align: left;
        }

        .navbar{
            background-color: #1e3837;
            border-bottom: 1px solid #2d2d2d;
            padding: 12px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar .brand{
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            color: #b0b0b0;
            text-decoration: none;
            margin-left: 20px;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
            transition: all 0.2s;
        }

        .navbar nav a:hover, .navbar nav a.active{
            color: #fff;
            background-color: #2d2d2d;
        }

        .main-container{
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .hero-title{
            font-size: 38px;
            font-weight: bold;
            color: #ffffff;
            margin-bottom: 10px;
        }
        .hero-desc{
            color: #a0a0a0;
            font-size: 16px;
            margin-bottom: 25px;
        }
        .btn-primary{
            background-color: #2ba682;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-right: 10px;
        }
        .btn-outline{
            background-color: transparent;
            color: #ffffff;
            border: 1px solid #444;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
        }

        .ways-grid{
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 40px;
        }
        .ways-card{
            background-color: #1b1b1b;
            border: 1px solid #2c2c2c;
            border-radius: 8px;
            padding: 20px;
            transition: bored-color 0.2s;
        }
        .way-card h3{
            margin-top: 0;
            color: #fff;
            font-size: 16px;
        }
        .way-card p{
            color: #999;
            font-size: 13px;
            line-height: 1.4;
            margin-bottom: 0;
        }


        .emergency-box{
            background-color: #2c1a1a;
            border: 1px solid #5a2c2c;
            color: #e57373;
            padding: 12px 20px;
            border-radius: 6px;
            margin-top: 40px;
            font-size: 13px;
        }
        footer{
            text-align: center;
            color: #666;
            font-size: 12px;
            margin: 50px 0 20px 0;
        }
        </style>
        </head>
        <body>

        <div class="navbar">
            <div class="brand">
                <span>MEC students mental</span>
                <span style="font-size: 12px; color: #888; font-weight: normal;">health counseling portal</span>
        </div>
<nav>
            <a href="index.php" class="active">Home</a>
            <a href="login.php">Log in</a>
            <a href="register.php">Register</a>
</nav>
</div>
            <div class="main-container">
            <div class="hero-title">You don't have to face it alone</div> 
            <div class="hero-desc">Talk privacy with a college counselor by chat, video, voice, or in person. What you share stays between you and your counselor.</div>
            
<div>
                <a href="register.php" class="btn-primary">Create account</a>
                <a href="login.php" class="btn-outline">I have an account</a>
</div>
                <h3 style="color: #fff; margin-top: 40px; font-size: 18px;">Ways to reach us</h3>

                <div class="ways-grid">
                <div class="way-card">
                    <h3>Chat</h3>
                    <p>Message a counselor in writing, at your own pace.</p>
</div>
                   
                        <div class="way-card">
                        <h3>Video call</h3>
                        <p>A face-to-face session from wherever you are.</p>
</div>
                        <div class="way-card">
                        <h3>Voice call</h3>
                        <p>Talk without the camera if you prefer.</p>
</div>
                        <div class="way-card">
                        <h3>In-person visit</h3>
                        <p>Book a session at the counseling office on campus</p>
</div>
</div>
                            <div class="emergency-box">
                                In immediate danger? Call:24531400, Or go to the nearest emergency department.
</div>
                                <footer>
                                    Middle East College . students mental - health counseling
                                </footer>
</div>
</body>
</HTML>




        