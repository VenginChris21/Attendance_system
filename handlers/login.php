<?php

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../public/db.php';

$response = ['success' => false, 'error' => 'An unknown error occurred.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $response['error'] = 'Username and password are required.';
        echo json_encode($response);
        exit;
    }
    
    
    $stmt = $conn->prepare("
        SELECT u.user_id, u.password AS hash, u.role, 
               e.employee_id, e.first_name, e.last_name 
        FROM users u
        JOIN employees e ON u.employee_id = e.employee_id
        WHERE u.username = ?
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['hash'])) {
      
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['employee_id'] = $user['employee_id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['role'] = $user['role']; 
            
  
            $redirect_path = ($user['role'] === 'admin') ? 'pages/admin_dashboard.php' : 'pages/employee_dashboard.php';

            $response = [
                'success' => 'Login successful!', 
                'redirect' => $redirect_path
            ];
            
    
            $update_stmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
            $update_stmt->bind_param("i", $user['user_id']);
            $update_stmt->execute();
            $update_stmt->close();
            
        } else {
            $response['error'] = 'Incorrect password.';
        }
    } else {
        $response['error'] = 'Username not found.';
    }

    $stmt->close();
} else {
    $response['error'] = 'Invalid request method.';
}

echo json_encode($response);
exit;
?>