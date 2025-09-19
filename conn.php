<?php
require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$secret_key = "hk225232529282"; // move this to env/config in real apps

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
        $expiration_time = $issued_at + 60; // 1 hour
        $payload = [
    "iat" => $issued_at,
    "exp" => $expiration_time,
    "data" => [
        "username" => $username
    ]
];

$jwt = JWT::encode($payload, $secret_key, 'HS256', null);

        // Set JWT in HttpOnly cookie (1 hour)
        // Note: for HTTPS, add 'Secure' => true
        setcookie(
            'jwt_token',
            $jwt,
            [
                'expires' => $expiration_time,
                'path' => '/',
                'domain' => '',
                'secure' => false,
                'httponly' => true,
                'samesite' => 'Lax'
            ]
        );

        // Redirect without exposing token in URL
        header("Location: Pages/dashboard.php");
        exit();
    } else {
        echo "Invalid username or password.";
    }
    $stmt->close();
}