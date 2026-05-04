<?php session_start(); $base_path = "../"; ?>
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign Up - Home Care</title>
    <link rel="stylesheet" href="../assets/css/signup_style.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .overlay-signup {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4f7f6;
            padding: 40px 0;
        }
        .box { background: white; display: flex; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.1); max-width: 900px; width: 95%; }
        .box img { width: 45%; object-fit: cover; background: #efc75e; padding: 20px; }
        .signup-box { flex: 1; padding: 40px; }
        .signup-box p { font-size: 24px; font-weight: bold; margin-bottom: 25px; }
        .up { color: #df600b; }
        .form-box input, .form-box select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 6px; }
        .form-box button { width: 100%; padding: 12px; background: #1e2744; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; margin-top: 10px; }
        .form-box button:hover { background: #df600b; }
        #providerFields { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 15px; }
        #providerFields label { font-size: 13px; font-weight: 600; margin-bottom: 5px; display: block; }
        .msg { margin-top: 15px; font-size: 14px; text-align: center; }
        .msg a { color: #df600b; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="overlay-signup">
        <div class="box">
            <img src="../assets/images/auth/home-service-vector.png" alt="Join Home Care" />
            <div class="signup-box">
                <p>SIGN <span class="up">UP</span></p>
                <div class="form-box">
                    <form action="../logic/signup.php" method="POST" enctype="multipart/form-data" id="signup_form">
                        <input type="text" name="full_name" placeholder="Full Name" required />
                        <input type="text" name="contact_number" placeholder="Contact Number" required />
                        <input type="email" name="email" placeholder="Email Address" required />
                        <input type="password" name="password" placeholder="Password" required />
                        <input type="password" name="confirm_password" placeholder="Confirm Password" required />

                        <select name="user_type" id="user_type" required onchange="toggleProviderFields()">
                            <option value="" disabled selected>Select User Type</option>
                            <option value="customer">Customer</option>
                            <option value="service_provider">Service Provider</option>
                        </select>

                        <div id="providerFields" style="display: none">
                            <label for="service_id">Primary Service Offering:</label>
                            <select name="service_id" id="service_id">
                                <option value="1">Appliances Repair</option>
                                <option value="2">Carpentry</option>
                                <option value="3">Cleaning</option>
                                <option value="4">IT Support</option>
                                <option value="15">Plumbing</option>
                                <option value="11">HVAC</option>
                                <!-- Other options can be added here -->
                            </select>

                            <label for="expertise_proof">Upload Proof of Expertise (ID/Cert):</label>
                            <input type="file" name="expertise_proof" id="expertise_proof" />
                        </div>

                        <button type="submit">CREATE ACCOUNT</button>
                    </form>
                    <p class="msg">
                        Already have an account? <a href="login.php">Login here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleProviderFields() {
            var userType = document.getElementById("user_type").value;
            var providerFields = document.getElementById("providerFields");
            var expertiseInput = document.getElementById("expertise_proof");

            if (userType === "service_provider") {
                providerFields.style.display = "block";
                expertiseInput.required = true;
            } else {
                providerFields.style.display = "none";
                expertiseInput.required = false;
            }
        }

        document.getElementById("signup_form").addEventListener("submit", function (event) {
            var password = document.querySelector("input[name='password']").value;
            var confirmPassword = document.querySelector("input[name='confirm_password']").value;

            if (password !== confirmPassword) {
                event.preventDefault();
                Swal.fire({
                    icon: "error",
                    title: "Registration Error",
                    text: "Passwords do not match. Please try again.",
                    confirmButtonColor: '#1e2744'
                });
            }
        });
    </script>
</body>
</html>
