<!DOCTYPE html>
<html lang="en">

<head>
<link rel="icon" href="../auth/favicon.png" type="image/x-icon">
<meta charset="UTF-8" />
<title>Floodly</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" type="text/css" href="../css/login.css" />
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
            <br />
            <h2 class="admin-login">User Login</h2>
            <br />
            <form action="../user_database/userlogin_process.php" method="POST">
                <div class="input-container">
                    <input type="text" name="userEmail" placeholder="Email" required />
                </div>

                <div class="input-container">
                    <input type="password" name="userPassword" id="passwordField" placeholder="Password" required />
                </div>

                <!-- Show Password Checkbox -->
                <div class="show-password-container" style="margin-bottom: 15px;">
                    <input type="checkbox" id="togglePassword" />
                    <label for="togglePassword">Show Password</label>
                </div>

                <div class="button-container">
                    <button type="submit" class="button">Login</button>
                </div>
            </form>

            <div class="user_volunteer">
                <p>New User? <a href="user_register.php">Register Now</a></p>
            </div>
        </div>

    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('change', function () {
            const passField = document.getElementById('passwordField');
            passField.type = this.checked ? 'text' : 'password';
        });
    </script>
</body>

</html>
