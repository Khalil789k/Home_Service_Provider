<?php session_start(); $base_path = "./"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home Care - Professional Household Services</title>
    <link rel="stylesheet" href="assets/css/stylesheet.css" />
    <style>
        #profileIcon {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: none;
        }
        #profileIcon img {
            border-radius: 50%;
            border: 2px solid #efc75e;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <div id="profileIcon">
        <a href="dashboard/customer_dashboard.php">
            <img src="assets/images/user.png" alt="Profile" width="45" height="45">
        </a>
    </div>

    <section id="home">
        <div class="hero">
            <h1>Making a difference in people's lives</h1>
        </div>
        <div class="main_image">
            <h1>Household Maintenance Services</h1>
            <span>Premium home services across Pakistan. Your satisfaction is our priority.</span>
        </div>

        <div class="about">
            <h2>About Us</h2>
            <div class="about_inner_div">
                <img src="assets/images/All-Home-Services.png" alt="Our Services" />
                <div class="about_text">
                    <h3>Professional Electrical, Plumbing, Cleaning, and Carpentry</h3>
                    <p>We bring expertise and reliability to every home.</p>
                    <span>Expert Team & 24/7 Support</span>
                    <p>Available around the clock. Contact us for any query.</p>
                    <span>Our Experience</span>
                    <p>Serving households across Pakistan since 2021 with excellence.</p>
                </div>
            </div>
        </div>

        <div class="Services">
            <h2>Our Core Services</h2>
            <div class="best_services">
                <div class="services_cards">
                    <div class="card">
                        <img src="assets/images/plumbing.png" alt="Plumbing" />
                        <h3>Plumbing</h3>
                        <p>Reliable 24/7 plumbing solutions.</p>
                        <p>Call: 0123-4567890</p>
                    </div>
                    <div class="card">
                        <img src="assets/images/electrition.png" alt="Electrical" />
                        <h3>Electrical</h3>
                        <p>Expert electrical repairs and installs.</p>
                        <p>Call: 0123-4567890</p>
                    </div>
                    <div class="card">
                        <img src="assets/images/cleaning.png" alt="Cleaning" />
                        <h3>Cleaning</h3>
                        <p>Professional deep cleaning services.</p>
                        <p>Call: 0123-4567890</p>
                    </div>
                    <div class="card">
                        <img src="assets/images/carpenter.png" alt="Carpentry" />
                        <h3>Carpentry</h3>
                        <p>Skilled woodwork and repairs.</p>
                        <p>Call: 0123-4567890</p>
                    </div>
                    <div class="card">
                        <img src="assets/images/Renovation.png" alt="Renovation" />
                        <h3>Renovation</h3>
                        <p>Transform your space with us.</p>
                        <p>Call: 0123-4567890</p>
                    </div>
                    <div class="card">
                        <img src="assets/images/flooring.png" alt="Flooring" />
                        <h3>Flooring</h3>
                        <p>Premium flooring installation.</p>
                        <p>Call: 0123-4567890</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="Choose_us">
            <h2>Why Choose Us</h2>
            <p>The best in-home service experience</p>
            <div class="image_Cards">
                <img src="assets/images/home.png" alt="Home" />
                <div class="goodness">
                    <div class="property">
                        <img src="assets/images/payment.png" alt="Affordable" />
                        <div>
                            <h3>Affordable Pricing</h3>
                            <p>Premium services at competitive rates.</p>
                        </div>
                    </div>
                    <div class="property">
                        <img src="assets/images/trophy.png" alt="Awarded" />
                        <div>
                            <h3>Awarded Excellence</h3>
                            <p>Recognized for our quality and expertise.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section id="Contactus">
            <div class="contact">
                <h2>Contact Us</h2>
                <div class="contacus">
                    <div class="Contactdiv">
                        <div class="blocks">
                            <div class="block">
                                <img src="assets/images/location.png" alt="Location" />
                                <h3>Location</h3>
                                <p>Mianwali, Punjab, Pakistan</p>
                            </div>
                            <div class="block">
                                <img src="assets/images/mail.png" alt="Email" />
                                <h3>Email</h3>
                                <p>support@homecare.com</p>
                            </div>
                            <div class="block">
                                <img src="assets/images/Phone.png" alt="Call" />
                                <h3>Call Us</h3>
                                <p>+92 312 3456789</p>
                            </div>
                            <div class="block">
                                <img src="assets/images/clock.png" alt="Hours" />
                                <h3>Hours</h3>
                                <p>Mon - Sat: 9 AM - 9 PM</p>
                            </div>
                        </div>
                        <div class="form">
                            <form action="logic/contact_process.php" method="post">
                                <input type="text" name="name" placeholder="Full Name" required />
                                <input type="email" name="email" placeholder="Email Address" required />
                                <input type="tel" name="number" placeholder="Phone Number" required />
                                <input type="text" name="subject" placeholder="Subject" required />
                                <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                                <button type="submit">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.botpress.cloud/webchat/v2.2/inject.js"></script>
    <script src="https://files.bpcontent.cloud/2025/01/31/10/20250131101555-LIZ1X50J.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            fetch("logic/check_session.php")
                .then(response => response.json())
                .then(data => {
                    if (data.logged_in) {
                        document.getElementById("profileIcon").style.display = "block";
                        sessionStorage.setItem("loggedIn", "true");
                    }
                });
        });
    </script>
</body>
</html>
