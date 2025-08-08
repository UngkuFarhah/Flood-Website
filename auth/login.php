<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" href="favicon.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Floodly</title>
    <script>
        function showSuccessPopup() {
            alert("Login successful!");
        }

        function showFailedPopup() {
            alert("Invalid email or password.");
        }
    </script>
    <link rel="stylesheet" type="text/css" href="../css/login.css">
    <style>
        .show-password-container {
            margin-top: 10px;
            font-size: 14px;
            color: black;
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
        <img src="../auth/logo.png" alt="Image" width="19%">
        <div class="right-container">

            <?php if (isset($_GET['error'])): ?>
                <p class="error-message">
                    <?php echo $_GET['error']; ?>
                </p>
                <script>
                    showFailedPopup();
                </script>
            <?php endif; ?>
            <br>

            <h2><font color="black">Admin Login</font></h2>

            <form action="../database/login_process.php" method="POST">
                <div class="input-container">
                    <input type="text" name="compEmail" placeholder="Email" required>
                </div>
                <div class="input-container">
                    <input type="password" name="compPassword" id="passwordField" placeholder="Password" required>
                </div>

                <div class="show-password-container">
                    <input type="checkbox" id="togglePassword">
                    <label for="togglePassword">Show Password</label>
                </div>

                <div class="button-container">
                    <input type="submit" value="Login" class="button">
                </div>
            </form>

            <div class="user_volunteer">
                <p>New Admin? <a href="register.php">Register Now</a></p>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['login_success'])): ?>
        <script>
            showSuccessPopup();
        </script>
    <?php endif; ?>

    <script>
        document.getElementById('togglePassword').addEventListener('change', function () {
            const passwordField = document.getElementById('passwordField');
            passwordField.type = this.checked ? 'text' : 'password';
        });
    </script>
</body>

</html>
