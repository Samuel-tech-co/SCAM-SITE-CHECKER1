<?php
session_start();
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $full_name = trim($input['full_name'] ?? '');
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';
    $confirm_password = $input['confirm_password'] ?? '';

    // Validate input
    if (empty($full_name) || empty($email) || empty($password)) {
        $response['message'] = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $response['message'] = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirm_password) {
        $response['message'] = 'Passwords do not match.';
    } else {
        // Connect to database
        $conn = new mysqli('localhost', 'root', '', 'webguard_db');

        if ($conn->connect_error) {
            $response['message'] = 'Database connection failed.';
        } else {
            // Check if email already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $response['message'] = 'This email is already registered. Please login.';
            } else {
                // Hash password
                $hashed = password_hash($password, PASSWORD_DEFAULT);

                // Insert new user
                $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $full_name, $email, $hashed);

                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Registration successful! Redirecting to login...';
                } else {
                    $response['message'] = 'Registration failed. Please try again.';
                }
            }
            $stmt->close();
        }
        $conn->close();
    }
} else {
    $response['message'] = 'Invalid request.';
}

echo json_encode($response);
?>