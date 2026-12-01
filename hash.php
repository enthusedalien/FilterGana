<?php
$message = "";
$pepper = "mmmmmmm i love pepper so much";
//admin
//MySecurePassword123

//test
//pasword1234


// Connect to database
$conn = mysqli_connect("localhost", "root", "", "filtergana");

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    // Find the username in the database
    $stmt = $conn->prepare(
        "SELECT id, username, hashedpassword FROM login WHERE username = ?"
    );

    if (!$stmt) {
        die("SQL error: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    $pwd_peppered = hash_hmac('sha256', $password, $pepper);
    

    // Check whether the username exists
    if ($row = $result->fetch_assoc()) {

        // Compare entered password with stored hash
        if (password_verify($pwd_peppered, $row["hashedpassword"])) {

            $message = "Login successful! Welcome " . $row["username"];

        } else {

            $message = "Invalid username or password.";

        }

    } else {

        $message = "Invalid username or password.";

    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Login Example</title>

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
        }

        button {
            padding: 8px 15px;
        }

        .message {
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<h2>Login</h2>

<form method="POST">
    <label>Username:</label>
    <input type="text" name="username" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>

<?php if ($message): ?>
    <div class="message">
        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php endif; ?>

</body>
</html>
