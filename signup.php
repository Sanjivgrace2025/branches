<?php
require 'db.php';

// Check if $pdo is initialized
if (!isset($pdo)) {
    die("Database connection not established. Please check db.php.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize user inputs
    $username = htmlspecialchars(trim($_POST['username'] ?? ''));
    $password = trim($_POST['password'] ?? '');
    $mobile = htmlspecialchars(trim($_POST['mobile'] ?? ''));

    // Debugging: Log sanitized input values (avoid logging plaintext passwords)
    error_log("Debug: Username - " . $username);
    error_log("Debug: Mobile - " . $mobile);

    if (!empty($username) && !empty($password) && !empty($mobile)) {
        // Validate mobile number
        if (!is_numeric($mobile) || strlen($mobile) < 10 || strlen($mobile) > 15) {
            $error = "Please enter a valid mobile number.";
        } else {
            try {
                // Hash the password securely
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                // Check if the username already exists
                $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
                $checkStmt->execute([':username' => $username]);
                if ($checkStmt->fetchColumn() > 0) {
                    $error = "Username already exists. Please choose a different username.";
                } else {
                    // Use prepared statements to prevent SQL injection
                    $stmt = $pdo->prepare("INSERT INTO users (username, password, mobile) VALUES (:username, :password, :mobile)");
                    $stmt->execute([
                        ':username' => $username,
                        ':password' => $hashedPassword,
                        ':mobile' => $mobile
                    ]);

                    // Redirect to login page on successful signup
                    header('Location: login.php');
                    exit;
                }
            } catch (PDOException $e) {
                // Log the exact error message for debugging
                error_log("Signup Error: " . $e->getMessage());
                $error = "An error occurred while signing up. Please try again.";
            }
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        p {
            margin: 0;
            padding: 0;
        }
        .error {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <form method="POST" action="signup.php">
        <h2>Sign Up</h2>
        <?php if (!empty($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <label for="mobile">Mobile Number:</label>
        <input type="text" id="mobile" name="mobile" required>
        <button type="submit">Sign Up</button>
    </form>
</body>
</html>
