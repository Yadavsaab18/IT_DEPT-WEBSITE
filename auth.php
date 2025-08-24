<?php
require_once '../config.php';

// Set proper headers for API
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

// Validate JSON input
if (json_last_error() !== JSON_ERROR_NONE && $_SERVER['REQUEST_METHOD'] === 'POST') {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit();
}

switch($method) {
    case 'POST':
        $action = $_GET['action'] ?? '';
        
        if ($action === 'register') {
            handleRegistration($pdo, $input);
        } elseif ($action === 'login') {
            handleLogin($pdo, $input);
        } elseif ($action === 'admin_login') {
            handleAdminLogin($pdo, $input);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
        }
        break;
        
    case 'GET':
        // Handle GET requests if needed
        $action = $_GET['action'] ?? '';
        if ($action === 'profile') {
            handleGetProfile($pdo);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid GET action']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function handleRegistration($pdo, $input) {
    try {
        // Validate required fields
        if (!isset($input['email'], $input['password'], $input['name'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            return;
        }
        
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $password = $input['password'];
        $name = htmlspecialchars($input['name'], ENT_QUOTES, 'UTF-8');
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid email format']);
            return;
        }
        
        // Check if user already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            http_response_code(409);
            echo json_encode(['error' => 'User already exists']);
            return;
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$name, $email, $hashedPassword]);
        
        $userId = $pdo->lastInsertId();
        
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'User registered successfully',
            'user_id' => $userId
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
        error_log("Registration error: " . $e->getMessage());
    }
}

function handleLogin($pdo, $input) {
    try {
        // Validate required fields
        if (!isset($input['email'], $input['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Email and password required']);
            return;
        }
        
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $password = $input['password'];
        
        // Get user from database
        $stmt = $pdo->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user || !password_verify($password, $user['password'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials']);
            return;
        }
        
        // Generate session token (you might want to use JWT instead)
        $token = bin2hex(random_bytes(32));
        
        // Store session in database (optional)
        $stmt = $pdo->prepare("INSERT INTO user_sessions (user_id, token, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$user['id'], $token]);
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ],
            'token' => $token
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
        error_log("Login error: " . $e->getMessage());
    }
}

function handleAdminLogin($pdo, $input) {
    try {
        // Validate required fields
        if (!isset($input['email'], $input['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Email and password required']);
            return;
        }
        
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $password = $input['password'];
        
        // Get admin user from database
        $stmt = $pdo->prepare("SELECT id, name, email, password FROM users WHERE email = ? AND role = 'admin'");
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$admin || !password_verify($password, $admin['password'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid admin credentials']);
            return;
        }
        
        // Generate admin session token
        $token = bin2hex(random_bytes(32));
        
        // Store admin session
        $stmt = $pdo->prepare("INSERT INTO admin_sessions (user_id, token, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$admin['id'], $token]);
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Admin login successful',
            'admin' => [
                'id' => $admin['id'],
                'name' => $admin['name'],
                'email' => $admin['email']
            ],
            'token' => $token
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
        error_log("Admin login error: " . $e->getMessage());
    }
}

function handleGetProfile($pdo) {
    try {
        // Check for authorization token
        $headers = apache_request_headers();
        $token = $headers['Authorization'] ?? '';
        
        if (empty($token)) {
            http_response_code(401);
            echo json_encode(['error' => 'Authorization token required']);
            return;
        }
        
        // Remove 'Bearer ' prefix if present
        $token = str_replace('Bearer ', '', $token);
        
        // Validate token and get user
        $stmt = $pdo->prepare("
            SELECT u.id, u.name, u.email, u.created_at 
            FROM users u 
            JOIN user_sessions s ON u.id = s.user_id 
            WHERE s.token = ? AND s.expires_at > NOW()
        ");
        $stmt->execute([$token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid or expired token']);
            return;
        }
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'user' => $user
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
        error_log("Profile error: " . $e->getMessage());
    }
}
?>