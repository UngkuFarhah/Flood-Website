<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" href="favicon.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Floodly</title>
    <link rel="stylesheet" type="text/css" href="../css/registeradmin.css">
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
        <center><img src="../auth/logo.png" alt="Image" width="19%"></center>
        <div class="right-container">
            <h2>
                <center><font color="black">Admin Register</font></center>
            </h2>
            <form id="registerForm" action="../database/register_process.php" method="POST" enctype="multipart/form-data" novalidate>
                <div class="input-container">
                    <input type="text" name="compName" placeholder="Company Name" required>
                </div>
                <div class="input-container">
                    <input type="tel" name="compPhoneNumber" placeholder="Company Phone Number"
                        pattern="[0-9]{10,14}" title="Please enter a valid phone number (10-14 digits)." required>
                </div>
                <div class="input-container">
                    <input type="email" name="compEmail" placeholder="Email" required>
                </div>
                <div class="input-container">
                    <input type="password" name="compPassword" id="password" placeholder="Password" minlength="6"
                        required>
                </div>
                <div class="input-container" style="position: relative;">
                    <input type="password" name="compConfirmPassword" id="confirmPassword"
                        placeholder="Confirm Password" minlength="6" required>
                    <div id="passwordError" class="error-message" style="display:none;">Passwords do not match</div>
                </div>

                <div class="show-password-container">
                    <input type="checkbox" id="togglePasswords">
                    <label for="togglePasswords">Show Passwords</label>
                </div>

                <div class="button-container">
                    <input type="submit" value="Register" class="button">
                </div>
            </form>

            <div class="user_volunteer">
                <p>Already have an account? <a href="login.php">Login Now</a></p>
            </div>
        </div>
    </div>

    <script>
        // Show/hide passwords toggle
        document.getElementById('togglePasswords').addEventListener('change', function () {
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirmPassword');
            const type = this.checked ? 'text' : 'password';
            password.type = type;
            confirmPassword.type = type;
        });

        // Validate passwords match on form submit
        document.getElementById('registerForm').addEventListener('submit', function (e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const errorDiv = document.getElementById('passwordError');

            if (password !== confirmPassword) {
                e.preventDefault(); // Stop form submission
                errorDiv.style.display = 'block'; // Show error
            } else {
                errorDiv.style.display = 'none'; // Hide error if passwords match
            }
        });
    </script>
</body>

</html>
