<?php
$message = "";
$pepper = "mmmmmmm i love pepper so much";
//admin
//MySecurePassword123

//test
//pasword1234

//name
//ok123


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

    $linkbool = false;
    

    // Check whether the username exists
    if ($row = $result->fetch_assoc()) {

        // Compare entered password with stored hash
        if (password_verify($pwd_peppered, $row["hashedpassword"])) {

            $message = "Login successful! Welcome " . $row["username"] . ".";
            $linkbool = true;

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
        <title>FilterGana - Login</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="flex-wrapper">
            <div class="top-bar">
                <header>
                    <h1>FilterGana</h1>
                </header>
            </div>
            <div class="form-wrapper">
                <form id="login-form" method="POST">
                    <h2>Login</h2>
                    <div class="form-content">
                        <label class="form-input" for="username">Username: <input type="text" id="username" name="username" required></label>
                        <label class="form-input" for="password">Password: <input type="password" id="password" name="password" required></label>
                    </div>
                    <input id="submit-login" class="hidden" type="submit" form="login-form">
                </form>
                <label class="form-button" for="submit-login">Log in</label>

                <div class="message">
                    <?php if ($message): ?>
                            <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                        <?php if ($linkbool): ?>
                            <a href="index.html">Go to homepage.</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <footer>
                <p>Team BWAA | Brandon Le, Waylon Fairbanks, Afnan Siddique, Adrian Siers | 2026</p>
            </footer>
        </div>
    </body>
</html>
