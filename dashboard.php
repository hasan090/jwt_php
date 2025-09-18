<?php
require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$secret_key = "your_secret_key";

// ✅ Get token from URL
if (isset($_GET['token'])) {
    $jwt = $_GET['token'];
    try {
        $decoded = JWT::decode($jwt, new Key($secret_key, 'HS256'));
        $username = $decoded->data->username;
    } catch (Exception $e) {
        die("Access denied. " . $e->getMessage());
    }
} else {
    die("No token provided. Please login first.");
}

// logout function
function logout() {
   header("Location: index.php");
   exit();
}
if (isset($_POST['myButton'])) {
    logout();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>

<body>
    <h1>Welcome, <?= htmlspecialchars($username) ?>!</h1>
    <form action="" method="POST">
        <button type="submit" name="myButton">Logout</button>
    </form>
</body>

</html>