<?php session_start(); $base_path = "../"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>About Us - Home Care Services</title>
    <link rel="stylesheet" href="../assets/css/stylesheet.css" />
    <link rel="stylesheet" href="../assets/css/about_stylesheet.css" />
</head>

<body>
    <?php include '../includes/header.php'; ?>
    
    <section id="aboutus">
        <div class="about">
            <img src="../assets/images/tools.png" alt="Home Service Tools" />
            <div class="aboutus_content">
                <span>Who We Are</span>
                <h3>Exceptional Home Care</h3>
                <h3>Reliable Solutions</h3>
                <p>Leading the way in professional home maintenance across Pakistan.</p>
                
                <div class="mission_vission">
                    <img src="../assets/images/vision.svg" alt="Our Vision" />
                    <div>
                        <h3>Our Vision</h3>
                        <p>
                            To redefine home maintenance by providing personalized, high-quality 
                            care. We aren't just a service provider; we are your partners in 
                            making your home a better place.
                        </p>
                    </div>
                </div>
                
                <div class="mission_vission">
                    <img src="../assets/images/mission.svg" alt="Our Mission" />
                    <div>
                        <h3>Our Mission</h3>
                        <p>
                            To simplify your life by offering reliable and expert support 
                            at the click of a button. Your convenience is our mission.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="Chooseus">
            <h2>Why Choose Home Care</h2>
            <div class="whychoose">
                <div>
                    <div class="whychooseus">
                        <img src="../assets/images/price icon.svg" alt="Pricing" />
                        <div>
                            <h3>Affordable Pricing</h3>
                            <p>Transparent and competitive rates for all our services.</p>
                        </div>
                    </div>
                    <div class="whychooseus">
                        <img src="../assets/images/Award icon.svg" alt="Awards" />
                        <div>
                            <h3>Awarded Excellence</h3>
                            <p>Recognized for our dedication to quality and professional service.</p>
                        </div>
                    </div>
                    <div class="whychooseus">
                        <img src="../assets/images/time icon.svg" alt="Availability" />
                        <div>
                            <h3>24/7 Availability</h3>
                            <p>We are always here when you need us, day or night.</p>
                        </div>
                    </div>
                </div>
                <img src="../assets/images/service_provider.png" alt="Our Professional Team" />
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdn.botpress.cloud/webchat/v2.2/inject.js"></script>
    <script src="https://files.bpcontent.cloud/2025/01/31/10/20250131101555-LIZ1X50J.js"></script>
</body>
</html>
