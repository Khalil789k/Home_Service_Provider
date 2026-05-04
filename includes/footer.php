<?php
$base_path = isset($base_path) ? $base_path : '';
?>
<footer>
    <style>
        .footer {
            display: flex;
            justify-content: center;
            padding: 50px 50px 20px 50px;
            background-color: #000;
            margin-top: 100px;
            position: relative;
            color: white;
            font-family: "Inter", sans-serif;
        }

        .footer .subcribe {
            width: 90%;
            position: absolute;
            background-color: #efc75e;
            display: flex;
            align-items: center;
            justify-content: space-around;
            left: 50%;
            top: 0;
            transform: translate(-50%, -50%);
            padding: 30px 20px;
            z-index: 10;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .footer .subcribe .sub {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .footer .subcribe span {
            font-size: 24px;
            font-weight: 600;
            color: #000;
        }

        .footer .subcribe .input-group {
            display: flex;
            gap: 10px;
        }

        .footer .subcribe input {
            border: 1px solid #ccc;
            padding: 12px 20px;
            width: 300px;
            border-radius: 4px;
        }

        .footer .subcribe button {
            padding: 12px 25px;
            background-color: #1e2744;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .footer .subcribe button:hover {
            background-color: #df600b;
        }

        .footer .column {
            width: 40%;
            margin: 0 30px;
            padding-top: 40px;
        }

        .footer h2 {
            font-size: 20px;
            margin-bottom: 20px;
            color: #efc75e;
        }

        .footer p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .footer-bottom {
            background-color: #000;
            color: rgba(255, 255, 255, 0.5);
            display: flex;
            justify-content: space-between;
            padding: 20px 80px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 13px;
        }

        .footer-bottom a {
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            margin: 0 10px;
            transition: color 0.3s;
        }

        .footer-bottom a:hover {
            color: #efc75e;
        }

        @media (max-width: 768px) {
            .footer {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .footer .column {
                width: 100%;
                margin: 20px 0;
            }
            .footer .subcribe {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            .footer .subcribe input {
                width: 100%;
            }
        }
    </style>

    <div class="footer">
        <div class="subcribe">
            <div class="sub">
                <img src="<?php echo $base_path; ?>assets/images/envelop.svg" alt="Email Icon" width="40" />
                <span>Subscribe to Our Newsletter</span>
            </div>
            <div class="input-group">
                <input type="email" placeholder="Your Email Address" required />
                <button type="submit">Subscribe</button>
            </div>
        </div>

        <div class="column">
            <h2>Home Care Services</h2>
            <p>
                Providing premium household maintenance solutions across Pakistan since 2021. 
                Our mission is to deliver professional and reliable services at your doorstep.
            </p>
            <p>
                Specializing in Electrical, Plumbing, Carpentry, and House Cleaning with a 
                focus on customer satisfaction and excellence.
            </p>
        </div>

        <div class="column">
            <h2>Contact Us</h2>
            <p>University of Mianwali, Pakistan</p>
            <p>Phone: +92 300 0000000</p>
            <p>Email: support@homecare.com</p>
            <p>Working Hours: Mon - Fri (9 AM - 6 PM)</p>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Home Care Services. All rights reserved.</p>
        <div class="footer-links">
            <a href="#">FAQ</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
        </div>
    </div>
</footer>
