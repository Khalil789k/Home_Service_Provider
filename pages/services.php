<?php session_start(); $base_path = "../"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Our Services - Home Care</title>
    <link rel="stylesheet" href="../assets/css/stylesheet.css" />
    <link rel="stylesheet" href="../assets/css/services_stylesheet.css" />
    <style>
        .service-info {
            width: 100%;
            height: 35vh;
            background: url('../assets/images/services-bg.png') no-repeat center center / cover;
        }
        .overlay {
            width: 100%;
            height: 100%;
            background-color: rgba(30, 39, 68, 0.7);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-left: 80px;
        }
        .overlay h1 { color: white; font-size: 48px; margin: 0; }
        .overlay p { color: white; margin-top: 10px; }
        .yellow-text { color: #efc75e; font-weight: 600; }
    </style>
</head>

<body>
    <?php include '../includes/header.php'; ?>

    <section class="service-info">
        <div class="overlay">
            <h1 id="service-title">OUR SERVICES</h1>
            <p>Home / <span class="yellow-text">Services</span></p>
        </div>
    </section>

    <section id="Services">
        <div class="ServiceMain">
            <h2>Household Maintenance</h2>
            <div class="servicecards">
                <div class="card">
                    <a href="../services/plumbing.php">
                        <img src="../assets/images/plumbing (2).png" alt="Plumbing" />
                        <h3>Plumbing</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/electrical.php">
                        <img src="../assets/images/Electric.png" alt="Electrical" />
                        <h3>Electrical</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/hvac.php">
                        <img src="../assets/images/HVAC Maintenance 1.png" alt="HVAC" />
                        <h3>HVAC Maintenance</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/cleaning.php">
                        <img src="../assets/images/cleaning.png" alt="Cleaning" />
                        <h3>Cleaning</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/pest-control.php">
                        <img src="../assets/images/Pest Control 1.png" alt="Pest Control" />
                        <h3>Pest Control</h3>
                    </a>
                </div>
            </div>

            <h2>Home Improvement</h2>
            <div class="servicecards">
                <div class="card">
                    <a href="../services/painting.php">
                        <img src="../assets/images/painting image 1.png" alt="Painting" />
                        <h3>Painting</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/carpentry.php">
                        <img src="../assets/images/carpenter 1.png" alt="Carpentry" />
                        <h3>Carpentry</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/renovation.php">
                        <img src="../assets/images/Renovation-Remodeling.png" alt="Renovation" />
                        <h3>Renovation</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/flooring.php">
                        <img src="../assets/images/flooring.png" alt="Flooring" />
                        <h3>Flooring</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/roofing.php">
                        <img src="../assets/images/Roof.png" alt="Roofing" />
                        <h3>Roofing</h3>
                    </a>
                </div>
            </div>

            <h2>Outdoor & Specialized</h2>
            <div class="servicecards">
                <div class="card">
                    <a href="../services/gardening.php">
                        <img src="../assets/images/Gardening.png" alt="Gardening" />
                        <h3>Gardening</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/pool-maintenance.php">
                        <img src="../assets/images/poolMantinance.png" alt="Pool Maintenance" />
                        <h3>Pool Maintenance</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/fencing.php">
                        <img src="../assets/images/Fencing&deck.png" alt="Fencing" />
                        <h3>Fencing & Deck</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/window-cleaning.php">
                        <img src="../assets/images/WindowCleaning.png" alt="Window Cleaning" />
                        <h3>Window Cleaning</h3>
                    </a>
                </div>
            </div>

            <h2>Appliance & Tech</h2>
            <div class="servicecards">
                <div class="card">
                    <a href="../services/appliances-repair.php">
                        <img src="../assets/images/Appliance-Repair.png" alt="Appliance Repair" />
                        <h3>Appliance Repair</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/home-automation.php">
                        <img src="../assets/images/smart-home-1 1.png" alt="Home Automation" />
                        <h3>Home Automation</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/computer-it.php">
                        <img src="../assets/images/Computer&Tech.png" alt="IT Support" />
                        <h3>IT Support</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/security.php">
                        <img src="../assets/images/SecuritySystem.png" alt="Security" />
                        <h3>Security Systems</h3>
                    </a>
                </div>
            </div>

            <h2>Lifestyle Services</h2>
            <div class="servicecards">
                <div class="card">
                    <a href="../services/dry-cleaning.php">
                        <img src="../assets/images/laundry&Dry-Cleanin.png" alt="Laundry" />
                        <h3>Laundry Services</h3>
                    </a>
                </div>
                <div class="card">
                    <a href="../services/personal-chef.php">
                        <img src="../assets/images/personalChefs.png" alt="Chef" />
                        <h3>Personal Chef</h3>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
