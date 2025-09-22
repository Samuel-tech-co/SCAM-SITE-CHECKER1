<?php
session_start();
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';

    // Validate input
    if (empty($email) || empty($password)) {
        $response['message'] = 'Email and password are required.';
    } else {
        // Connect to database
        $conn = new mysqli('localhost', 'root', '', 'webguard_db');

        if ($conn->connect_error) {
            $response['message'] = 'Database connection failed.';
        } else {
            // Check if user exists
            $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                // Verify password
                if (password_verify($password, $user['password'])) {
                    // ✅ Login successful
                    $_SESSION['user'] = [
                        'id' => $user['id'],
                        'name' => $user['full_name'],
                        'email' => $email
                    ];
                    $response['success'] = true;
                    $response['message'] = 'Login successful! Redirecting...';
                } else {
                    $response['message'] = 'Invalid password.';
                }
            } else {
                $response['message'] = 'No account found with that email.';
            }
            $stmt->close();
        }
        $conn->close();
    }
} else {
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
?>