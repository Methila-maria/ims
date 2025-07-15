<?php
session_start();
$error_message = '';

// Check if the form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include('database/connection.php'); // Include the database connection

    // Get the username and password from the form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare the query to fetch user data based on the username
    $query = 'SELECT * FROM users WHERE email = :email';
    $stmt = $conn->prepare($query);
    $stmt->execute([':email' => $username]);

    // Check if the user exists
    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Use password_verify() for secure password comparison
        if (password_verify($password, $user['password'])) {
            // Store user info in the session and regenerate session ID for security
            $_SESSION['user'] = $user;
            session_regenerate_id(true);

            // Redirect to the dashboard
            header('Location: dashboard.php');
            exit;
        } else {
            $error_message = 'Incorrect username or password.';
        }
    } else {
        $error_message = 'Incorrect username or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMS Login - Inventory Management System</title>
    <link rel="stylesheet" type="text/css" href="css/login.css">
</head>
<body id="loginBody">
    <?php if (!empty($error_message)) { ?>
        <div id="errormessage">
            <strong>ERROR:</strong> <?= htmlspecialchars($error_message) ?>
        </div>
    <?php } ?>
    <div class="container">
        <div class="loginHeader">
            <h1>IMS</h1>
            <p>Inventory Management System</p>
        </div>
        <div class="loginBody">
            <form action="login.php" method="POST">
                <div class="logininputscontainer">
                    <label for="username">Username</label>
                    <input placeholder="Username" name="username" type="text" required />
                </div>
                <div class="logininputscontainer">
                    <label for="password">Password</label>
                    <input placeholder="Password" name="password" type="password" required />
                </div>
                <div class="loginButtonContainer">
                    <button type="submit">Login</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
