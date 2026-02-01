<?php
session_start();

// Check for Remember Me cookie
if (!isset($_SESSION['user']) && isset($_COOKIE['remember_token'])) {
    $users = json_decode(file_get_contents('users.json'), true);
    if ($users !== null) {
        foreach ($users as $username => $user) {
            if (!empty($user['remember_token']) && $user['remember_token'] === $_COOKIE['remember_token']) {
                $_SESSION['user'] = $username;
                header('Location: profile.php');
                exit;
            }
        }
    }
}

// If already logged in, redirect to profile
if (isset($_SESSION['user'])) {
    header('Location: profile.php');
    exit;
}

$error = '';
$success = '';

// Check for flash messages
if (isset($_SESSION['flash_success'])) {
    $success = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    // Load users
    $users = json_decode(file_get_contents('users.json'), true);
    if ($users === null) {
        $users = [];
    }
    
    // Validation
    if (empty($username) || empty($password)) {
        $error = 'Username and password are required!';
    } elseif (!isset($users[$username])) {
        $error = 'Invalid username or password!';
    } elseif (!password_verify($password, $users[$username]['password'])) {
        $error = 'Invalid username or password!';
    } else {
        // Login successful
        $_SESSION['user'] = $username;
        
        // Handle Remember Me
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $users[$username]['remember_token'] = $token;
            file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
            
            // Set cookie for 30 days
            setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/');
        }
        
        $_SESSION['flash_success'] = 'Welcome back, ' . htmlspecialchars($username) . '!';
        header('Location: profile.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - User Profile System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .checkbox-group input[type="checkbox"] {
            margin-right: 8px;
        }
        .checkbox-group label {
            margin: 0;
            font-weight: normal;
        }
        .error {
            background: #fee;
            color: #c33;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #fcc;
        }
        .success {
            background: #efe;
            color: #3c3;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #cfc;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #5568d3;
        }
        .links {
            text-align: center;
            margin-top: 20px;
        }
        .links a {
            color: #667eea;
            text-decoration: none;
        }
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" 
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="checkbox-group">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Remember Me (30 days)</label>
            </div>
            
            <button type="submit">Login</button>
        </form>
        
        <div class="links">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>
</body>
</html>
