<?php
$base_path = isset($base_path) ? $base_path : '';
?>
<header>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&family=Poppins:wght@100..900&display=swap');
        
        .logo {
            width: 100px;
            height: 65px;
        }

        .navbar {
            background-color: #efc75e;
            width: 100%;
            height: 15vh;
            display: flex;
            justify-content: center;
        }

        .nav-container {
            width: 85%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .link-menu ul {
            list-style-type: none;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }

        .link-menu li {
            float: left;
        }

        .link-menu li a {
            display: block;
            margin: 0px 15px;
            font-size: 18px;
            font-family: "Inter", sans-serif;
            font-weight: bold;
            color: #000000;
            padding: 8px 10px;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .link-menu li a:hover {
            color: #df600b;
        }

        .nav-container .auth-buttons button {
            width: 100px;
            height: 35px;
            margin: 0px 5px;
            background-color: #1e2744;
            color: #ffffff;
            outline: none;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-family: "Inter", sans-serif;
            font-size: 15px;
            transition: background-color 0.3s ease;
            cursor: pointer;
        }

        .nav-container .auth-buttons button:hover {
            background-color: #df600b;
        }
    </style>

    <nav class="navbar">
        <div class="nav-container">
            <div>
                <a href="<?php echo $base_path; ?>index.php">
                    <img class="logo" src="<?php echo $base_path; ?>assets/images/logo.png" alt="Home Care Logo" />
                </a>
            </div>
            <div class="link-menu">
                <ul>
                    <li><a href="<?php echo $base_path; ?>index.php">HOME</a></li>
                    <li><a href="<?php echo $base_path; ?>pages/about.php">ABOUT US</a></li>
                    <li><a href="<?php echo $base_path; ?>pages/services.php">SERVICES</a></li>
                    <li><a href="<?php echo $base_path; ?>pages/contact.php">CONTACT US</a></li>
                </ul>
            </div>
            <div class="auth-buttons">
                <a href="<?php echo $base_path; ?>auth/login.php"><button>LOGIN</button></a>
                <a href="<?php echo $base_path; ?>auth/signup.php"><button>SIGNUP</button></a>
            </div>
        </div>
    </nav>
</header>
