<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="favicon.png" type="image/x-icon">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Floodly</title>
    <link rel="stylesheet" type="text/css" href="../css/register_donator.css" />
    <style>
        .show-password-container {
            margin-top: 10px;
            font-size: 14px;
            color: black;
        }
        .error-message {
            color: red;
            font-size: 13px;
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
        <img src="../auth/logo.png" alt="Image" width="19%" />
        <div class="right-container">
            <h2 style="text-align: center; color: black;">Donator Register</h2>

            <?php
            // Display error message if exists
            if (isset($_GET['error'])) {
                echo "<p style='color: red;'>" . htmlspecialchars(urldecode($_GET['error'])) . "</p>";
            }
            ?>

            <form id="donatorRegisterForm" action="../donator/donator_register_process.php" method="POST" enctype="multipart/form-data" novalidate>
                <div class="input-container">
                    <input type="text" name="donatorName" placeholder="Full Name" required />
                </div>
                <div class="input-container">
                    <input type="email" name="donatorEmail" placeholder="Email" required />
                </div>
                <div class="input-container">
                    <input type="tel" name="donatorPhone" placeholder="Phone Number" pattern="[0-9]{10,14}" title="Enter a valid phone number (10–14 digits)" required />
                </div>
                <div class="input-container">
                    <select name="donationType" required>
                        <option value="">Select Donation Type</option>
                        <option value="Shelter">Shelter</option>
                        <option value="Supply">Supply</option>
                        <option value="Transport">Transport</option>
                        <option value="Recovery">Recovery</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
                <div class="input-container">
                    <textarea name="donationDetails" placeholder="Donation Description or Amount" required></textarea>
                </div>
                <div class="input-container">
                    <input type="password" name="donatorPassword" id="donatorPassword" placeholder="Password" minlength="6" required />
                </div>
                <div class="input-container" style="position: relative;">
                    <input type="password" name="donatorConfirmPassword" id="donatorConfirmPassword" placeholder="Confirm Password" minlength="6" required />
                    <div id="passwordError" class="error-message" style="display:none;">Passwords do not match</div>
                </div>

                <div class="show-password-container">
                    <input type="checkbox" id="togglePasswords" />
                    <label for="togglePasswords">Show Passwords</label>
                </div>

                <div class="button-container">
                    <input type="submit" value="Register" class="button" />
                </div>
            </form>

            <div class="user_volunteer">
                <p style="text-align: center;">Already have an account? <a href="../donator/donator_login.php">Login Now</a></p>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePasswords').addEventListener('change', function () {
            const pwd1 = document.getElementById('donatorPassword');
            const pwd2 = document.getElementById('donatorConfirmPassword');
            const type = this.checked ? 'text' : 'password';
            pwd1.type = type;
            pwd2.type = type;
        });

        // Password match validation on submit
        document.getElementById('donatorRegisterForm').addEventListener('submit', function (e) {
            const pwd1 = document.getElementById('donatorPassword').value;
            const pwd2 = document.getElementById('donatorConfirmPassword').value;
            const errorDiv = document.getElementById('passwordError');

            if (pwd1 !== pwd2) {
                e.preventDefault(); // stop form submission
                errorDiv.style.display = 'block';
            } else {
                errorDiv.style.display = 'none';
            }
        });
    </script>
</body>
</html>
