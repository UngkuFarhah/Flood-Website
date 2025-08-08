<!DOCTYPE html>
<html lang="en">

<head>
<link rel="icon" href="../auth/favicon.png" type="image/x-icon">
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Floodly - Donator Login</title>
<link rel="stylesheet" type="text/css" href="../css/register_donator.css" />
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
        <img src="../auth/logo.png" alt="Floodly Logo" width="19%" />
        <div class="right-container">
            <br />
            <center><h2><font color="black">Donator Login</font></h2></center>

            <form action="../donator/donator_login_process.php" method="POST">

                <!-- Email -->
                <div class="input-container">
                    <input type="email" name="donatorEmail" placeholder="Email" required />
                </div>

                <!-- Password -->
                <div class="input-container">
                    <input type="password" name="donatorPassword" id="passwordField" placeholder="Password" required />
                </div>

                <!-- Show Password Checkbox -->
                <div class="show-password-container">
                    <input type="checkbox" id="togglePassword" />
                    <label for="togglePassword">Show Password</label>
                </div>

                <!-- Submit Button -->
                <div class="button-container">
                    <input type="submit" value="Login" class="button" />
                </div>
            </form>

            <div class="user_volunteer">
                <center><p>Don't have an account? <a href="../auth/donator.php">Register Now</a></p></center>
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
