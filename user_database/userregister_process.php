<?php
// Start session to show messages (optional)
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    // Get inputs
    $name = trim($_POST['username']);
    $username = trim($_POST['userusername']);
    $email = trim($_POST['useremail']);
    $phone = trim($_POST['userphone']);
    $gender = isset($_POST['usergender']) ? $_POST['usergender'] : '';
    $password = $_POST['userpassword'];
    $confirmPassword = $_POST['userConfirmPassword'];
    $country = isset($_POST['country']) ? $_POST['country'] : '';
    $dob = $_POST['dob'];
    $comments = isset($_POST['comments']) ? trim($_POST['comments']) : '';
    $agreed = isset($_POST['terms']);

    // Validate username length
    if (strlen($username) < 5) {
        $errors['username'] = "Username must be at least 5 characters.";
    }

    // Validate password strength
    if (!preg_match('/^(?=.*[0-9])(?=.*[\W_]).+$/', $password)) {
        $errors['password'] = "Password must include at least one number and one special character.";
    }

    // Confirm password match
    if ($password !== $confirmPassword) {
        $errors['confirmPassword'] = "Passwords do not match.";
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // Gender selection
    if (empty($gender)) {
        $errors['gender'] = "Please select a gender.";
    }

    // Country selection
    if (empty($country)) {
        $errors['country'] = "Please select a country.";
    }

    // Phone number validation
    if (!preg_match('/^(\+?\d{1,3}[- ]?)?\d{10,14}$/', $phone)) {
        $errors['phone'] = "Invalid phone number format.";
    }

    // Date of Birth validation
    if (!empty($dob)) {
        $dobDate = strtotime($dob);
        if (!$dobDate || $dobDate > time()) {
            $errors['dob'] = "Invalid date of birth.";
        }
    } else {
        $errors['dob'] = "Please provide your date of birth.";
    }

    // Terms agreement
    if (!$agreed) {
        $errors['terms'] = "You must agree to the terms and conditions.";
    }

    // Comments (if provided)
    if (!empty($comments) && strlen(trim($comments)) == 0) {
        $errors['comments'] = "Comments can't be just spaces.";
    }

    // If no errors, proceed to save
    if (empty($errors)) {
        // Hash password before storing
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Database connection
        $conn = new mysqli("localhost", "root", "", "webdb");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare the SQL query
        $stmt = $conn->prepare("INSERT INTO user (name, username, email, phone, gender, country, dob, password, comments) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        // Check if the statement preparation was successful
        if ($stmt === false) {
            echo "Error: " . $conn->error;
            exit();
        }

        // Bind parameters
        $stmt->bind_param("sssssssss", $name, $username, $email, $phone, $gender, $country, $dob, $hashedPassword, $comments);

        // Execute the query
        if ($stmt->execute()) {
            echo "<script>alert('Registration successful!'); window.location.href='../user/user_login.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    } else {
        // Show all errors
        foreach ($errors as $field => $errorMsg) {
            echo "<p style='color:red;'>$errorMsg</p>";
        }
        echo "<p><a href='../auth/registeruser.php'>Go Back</a></p>";
    }
} else {
    echo "Invalid request method.";
}
?>
