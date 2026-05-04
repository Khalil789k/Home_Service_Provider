<?php session_start(); $base_path = "../"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Home Care Services</title>
    <link rel="stylesheet" href="../assets/css/stylesheet.css" />
    <style>
        .service-info {
            width: 100%;
            height: 35vh;
            background: url('../assets/images/appliance-repair.png') no-repeat center center / cover;
        }

        .service-info .overlay {
            width: 100%;
            height: 100%;
            background-color: rgba(30, 39, 68, 0.7);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-left: 80px;
        }

        .overlay h1 {
            font-family: "Inter", sans-serif;
            color: white;
            font-size: 48px;
            margin: 0;
        }

        .overlay p {
            font-family: "Inter", sans-serif;
            color: white;
            margin-top: 10px;
            font-size: 18px;
        }

        .yellow-text {
            color: #efc75e;
            font-weight: 600;
        }

        #Contactus {
            padding: 80px 0;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <section class="service-info">
        <div class="overlay">
            <h1>CONTACT US</h1>
            <p>Home / <span class="yellow-text">Contact Us</span></p>
        </div>
    </section>

    <section id="Contactus">
        <div class="contact">
            <div class="contacus">
                <div class="Contactdiv">
                    <div class="blocks">
                        <div class="block">
                            <img src="../assets/images/location.png" alt="Location" />
                            <h3>Our Location</h3>
                            <p>Mianwali, Punjab, Pakistan</p>
                        </div>
                        <div class="block">
                            <img src="../assets/images/mail.png" alt="Email" />
                            <h3>Email Us</h3>
                            <p>support@homecare.com</p>
                        </div>
                        <div class="block">
                            <img src="../assets/images/Phone.png" alt="Call Now" />
                            <h3>Call Now</h3>
                            <p>+92 312 3456789</p>
                        </div>
                        <div class="block">
                            <img src="../assets/images/clock.png" alt="Hours" />
                            <h3>Working Hours</h3>
                            <p>Mon - Sat: 9 AM - 9 PM</p>
                        </div>
                    </div>
                    <div class="form">
                        <form action="../logic/contact_process.php" method="post">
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

    <?php include '../includes/footer.php'; ?>
</body>
</html>