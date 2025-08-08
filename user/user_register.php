<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" href="../auth/favicon.png" type="image/x-icon">
    <meta charset="UTF-8">
    <title>Floodly</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="../css/registeruser.css">
    <style>
        /* Error message style */
        .error-message {
            color: red;
            font-size: 0.9em;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="rain-container">
        <!-- Multiple raindrops -->
        <div class="raindrop"></div>
        <div class="raindrop"></div>
        <div class="raindrop"></div>
        <div class="raindrop"></div>
        <div class="raindrop"></div>
        <div class="raindrop"></div>
        <div class="raindrop"></div>
        <div class="raindrop"></div>
        <div class="raindrop"></div>
        <div class="raindrop"></div>
    </div>

    <div class="content">
        <div class="logo-container">
            <img src="../auth/logo.png" alt="Image" width="70%">
        </div>

        <div class="right-container">
            <h2 class="admin-register">User Register</h2>

            <form id="registerForm" action="../user_database/userregister_process.php" method="POST" enctype="multipart/form-data">

                <div class="input-container">
                    <input type="text" name="username" placeholder="Full Name" required>
                </div>

                <div class="input-container">
                    <input type="text" name="userusername" placeholder="Username (min 5 characters)" required>
                </div>

                <div class="input-container">
                    <input type="email" name="useremail" placeholder="Email" required>
                </div>

                <div class="input-container">
                    <input type="tel" name="userphone" placeholder="Phone Number (10–14 digits)" pattern="[0-9]{10,14}" title="Enter a valid phone number (10–14 digits)" required>
                </div>

                <div class="input-container radiobutton center-radio">
                    <label><input type="radio" name="usergender" value="Male"> Male</label>
                    <label><input type="radio" name="usergender" value="Female"> Female</label>
                </div>

                <div class="input-container">
                    <select name="country" required>
                        <option value="">Select Country</option>
                        <option value="Afghanistan">Afghanistan</option>
                        <option value="Armenia">Armenia</option>
                        <option value="Azerbaijan">Azerbaijan</option>
                        <option value="Bahrain">Bahrain</option>
                        <option value="Bangladesh">Bangladesh</option>
                        <option value="Bhutan">Bhutan</option>
                        <option value="Brunei">Brunei</option>
                        <option value="Cambodia">Cambodia</option>
                        <option value="China">China</option>
                        <option value="Cyprus">Cyprus</option>
                        <option value="Georgia">Georgia</option>
                        <option value="India">India</option>
                        <option value="Indonesia">Indonesia</option>
                        <option value="Iran">Iran</option>
                        <option value="Iraq">Iraq</option>
                        <option value="Japan">Japan</option>
                        <option value="Jordan">Jordan</option>
                        <option value="Kazakhstan">Kazakhstan</option>
                        <option value="Kuwait">Kuwait</option>
                        <option value="Kyrgyzstan">Kyrgyzstan</option>
                        <option value="Laos">Laos</option>
                        <option value="Lebanon">Lebanon</option>
                        <option value="Malaysia">Malaysia</option>
                        <option value="Maldives">Maldives</option>
                        <option value="Mongolia">Mongolia</option>
                        <option value="Myanmar">Myanmar</option>
                        <option value="Nepal">Nepal</option>
                        <option value="North Korea">North Korea</option>
                        <option value="Oman">Oman</option>
                        <option value="Pakistan">Pakistan</option>
                        <option value="Palestine">Palestine</option>
                        <option value="Philippines">Philippines</option>
                        <option value="Qatar">Qatar</option>
                        <option value="Saudi Arabia">Saudi Arabia</option>
                        <option value="Singapore">Singapore</option>
                        <option value="South Korea">South Korea</option>
                        <option value="Sri Lanka">Sri Lanka</option>
                        <option value="Syria">Syria</option>
                        <option value="Taiwan">Taiwan</option>
                        <option value="Tajikistan">Tajikistan</option>
                        <option value="Thailand">Thailand</option>
                        <option value="Timor-Leste">Timor-Leste</option>
                        <option value="Turkey">Turkey</option>
                        <option value="Turkmenistan">Turkmenistan</option>
                        <option value="United Arab Emirates">United Arab Emirates</option>
                        <option value="Uzbekistan">Uzbekistan</option>
                        <option value="Vietnam">Vietnam</option>
                        <option value="Yemen">Yemen</option>
                    </select>
                </div>

                <div class="input-container">
                    <input type="date" name="dob" required>
                </div>

                <!-- Password -->
                <div class="input-container">
                    <input type="password" name="userpassword" id="password" placeholder="Password (with number & special char)" minlength="6" required>
                </div>

                <!-- Confirm Password -->
                <div class="input-container" style="position: relative;">
                    <input type="password" name="userConfirmPassword" id="confirmPassword" placeholder="Confirm Password" minlength="6" required>
                    <div id="passwordError" class="error-message" style="display:none;">Incorrect password</div>
                </div>

                <!-- Show Password checkboxes -->
                <div class="input-container" style="display: flex; gap: 20px; align-items: center;">
                    <label><input type="checkbox" id="showPassword"> Show Password</label>
                    <label><input type="checkbox" id="showConfirmPassword"> Show Confirm Password</label>
                </div>

                <div class="input-container">
                    <textarea name="comments" placeholder="Optional comments" class="input-field"></textarea>
                </div>

                <div style="text-align: center; margin-top: 20px;">
                    <label style="display: inline-flex; align-items: center; gap: 8px;">
                        <input type="checkbox" name="terms" required>
                        I agree to the
                        <a href="#tnc" class="tnc-button">Terms and Conditions</a>
                    </label>
                </div>

                <!-- Terms and Conditions Modal -->
                <div id="tnc" class="modal">
                    <div class="modal-content">
                        <h2>Terms and Conditions</h2>
                        <p>
                            Welcome to Floodly! By registering, you agree to abide by our community guidelines and use the website responsibly.<br><br>
                            1. You agree to provide accurate information during registration.<br>
                            2. Your data will be used to improve our services and protect user privacy.<br>
                            3. Floodly is not responsible for any damages resulting from misuse.<br>
                            4. Donations and requests should be made in good faith.<br>
                            5. We reserve the right to modify these terms at any time.<br><br>
                            Please read these terms carefully before proceeding.
                        </p>
                        <a href="#" class="close-btn">Close</a>
                    </div>
                </div>

                <div class="button-container">
                    <input type="submit" value="Register" class="button">
                </div>
            </form>

            <div class="user_volunteer">
                <p>Already have an account? <a href="user_login.php">Login Now</a></p>
            </div>
        </div>
    </div>

    <script>
        // Show/hide password toggles
        document.getElementById('showPassword').addEventListener('change', function () {
            const pwd = document.getElementById('password');
            pwd.type = this.checked ? 'text' : 'password';
        });

        document.getElementById('showConfirmPassword').addEventListener('change', function () {
            const cpwd = document.getElementById('confirmPassword');
            cpwd.type = this.checked ? 'text' : 'password';
        });

        // Password matching validation
        document.getElementById('registerForm').addEventListener('submit', function (e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const errorDiv = document.getElementById('passwordError');

            if (password !== confirmPassword) {
                e.preventDefault(); // prevent form submission
                errorDiv.style.display = 'block'; // show error message
            } else {
                errorDiv.style.display = 'none'; // hide error message if passwords match
            }
        });
    </script>
</body>

</html>
