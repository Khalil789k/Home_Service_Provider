<?php session_start(); $base_path = "../"; ?>
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Home Care</title>
    <link rel="stylesheet" href="../assets/css/login_style.css" />
    <style>
        .overlay-login {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('../assets/images/auth/login-bg.png') no-repeat center center / cover;
        }
        .box { background: rgba(255, 255, 255, 0.95); padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .login-box p { font-size: 24px; font-weight: bold; margin-bottom: 20px; text-align: center; }
        .up { color: #efc75e; }
        .form-box input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 6px; }
        .form-box button { width: 100%; padding: 12px; background: #1e2744; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .form-box button:hover { background: #df600b; }
        .msg { margin-top: 15px; text-align: center; font-size: 14px; }
        .msg a { color: #df600b; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="overlay-login">
        <div class="box">
            <div class="login-box">
                <p>LOG<span class="up">IN</span></p>
                <div class="form-box">
                    <form action="../logic/login.php" method="POST">
                        <input type="email" name="email" placeholder="Email Address" required />
                        <input type="password" name="password" placeholder="Password" required />
                        <button type="submit">LOGIN</button>
                    </form>
                    <p class="msg">
                        Don't have an account?
                        <a href="signup.php">Sign up here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
