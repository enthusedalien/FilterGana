<?php
$message = "";
$messageType = "";
$pepper = "mmmmmmm i love pepper so much";

// Connect to database
$conn = mysqli_connect("localhost", "root", "", "filtergana");

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Check that fields are not empty
    if (empty($username) || empty($password)) {
        $message = "Please enter both a username and password.";
        $messageType = "error";
    } else {
        // Check if username already exists
        $stmt = $conn->prepare(
            "SELECT id FROM login WHERE username = ?"
        );

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $message = "Username already exists. Please choose another.";
            $messageType = "error";

        } else {

            // Pepper 🤤
            $pwd_peppered = hash_hmac('sha256', $password, $pepper);
            
            // Hash the password
            $hashedpassword = password_hash($pwd_peppered, PASSWORD_DEFAULT);

            // Insert username and hashed password
            $stmt->close();

            $stmt = $conn->prepare(
                "INSERT INTO login (username, hashedpassword)
                 VALUES (?, ?)"
            );

            $stmt->bind_param("ss", $username, $hashedpassword);

            if ($stmt->execute()) {

                $message = "Registration successful! You can now log in.";
                $messageType = "success";

            } else {

                $message = "Registration failed: " . $stmt->error;
                $messageType = "error";

            }
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Registration Example</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        form {
            width: 300px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin: 5px 0 10px;
            box-sizing: border-box;
        }

        button {
            padding: 8px 15px;
            cursor: pointer;
        }

        .message {
            margin-top: 15px;
            font-weight: bold;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<h2>Register</h2>

<form method="POST">
    <label>Username:</label>
    <input type="text" name="username" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Register</button>
</form>

<?php if ($message): ?>
    <div class="message <?php echo $messageType; ?>">
        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php endif; ?>

</body>
</html>
