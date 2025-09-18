<?php
require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$secret_key = "your_secret_key"; // move this to env/config in real apps

// DB connection
$servername = "localhost";
$username = "root";
$password = "asdf";
$dbname = "myDB";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // ✅ User exists → create JWT
        $issued_at = time();
        $expiration_time = $issued_at + 3600; // 1 hour
        $payload = [
    "iat" => $issued_at,
    "exp" => $expiration_time,
    "data" => [
        "username" => $username
    ]
];

$headers = [
    "kid" => "myKeyId123" // example of a custom header
];

$jwt = JWT::encode($payload, $secret_key, 'HS256', null, $headers);


        // Pass JWT to dashboard
        header("Location: dashboard.php?token=" . $jwt);
        exit();
    } else {
        echo "Invalid username or password.";
    }
    $stmt->close();
}