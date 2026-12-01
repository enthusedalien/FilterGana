<?php
$message = "";
$linkbool = false;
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

                $message = "Registration successful!";
                $linkbool = true;

            } else {

                $message = "Registration failed: " . $stmt->error;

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
        <link rel="stylesheet" href="style.css">
        <title>FilterGana - Register</title>
    </head>
    <body>
        <div class="flex-wrapper">
            <div class="top-bar">
                <header>
                    <h1>FilterGana</h1>
                </header>
            </div>
            <div class="form-wrapper">
                <form id="reg-form" method="POST">
                    <h2>Register</h2>
                    <div class="form-content">
                        <label class="form-input">Username: <input type="text" name="username" required></label>
                        <label class="form-input">Password: <input type="password" name="password" required></label>
                    </div>
                    <input id="register" class="hidden" type="submit" form="reg-form">
                </form>
                <label class="form-button" for="register">Register</label>
                <?php if ($message): ?>
                    <div class="message">
                        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                        <?php if ($linkbool): ?>
                            <a href="hash.php">You can now log in.</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            <footer>
                <p>Team BWAA | Brandon Le, Waylon Fairbanks, Afnan Siddique, Adrian Siers | 2026</p>
            </footer>
        </div>
    </body>
</html>
