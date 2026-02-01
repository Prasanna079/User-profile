<?php
session_start();

// Check if logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['user'];

// Load user data
$users = json_decode(file_get_contents('users.json'), true);
if (!isset($users[$username])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$user = $users[$username];
$error = '';
$success = '';

// Check for flash messages
if (isset($_SESSION['flash_success'])) {
    $success = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}

// Handle profile picture update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    if ($_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $extension = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
        
        if (!in_array($extension, $allowed)) {
            $error = 'Only JPG, JPEG, PNG, GIF files are allowed!';
        } elseif ($_FILES['profile_pic']['size'] > 2097152) {
            $error = 'File too large! Maximum size is 2MB.';
        } else {
            // Delete old profile picture if exists
            if (!empty($user['profile_pic']) && file_exists('uploads/' . $user['profile_pic'])) {
                unlink('uploads/' . $user['profile_pic']);
            }
            
            $filename = $username . '_' . time() . '.' . $extension;
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], 'uploads/' . $filename)) {
                $users[$username]['profile_pic'] = $filename;
                file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
                $user['profile_pic'] = $filename;
                $success = 'Profile picture updated successfully!';
            } else {
                $error = 'Failed to upload profile picture!';
            }
        }
    } elseif ($_FILES['profile_pic']['error'] !== UPLOAD_ERR_NO_FILE) {
        $error = 'Error uploading file!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - User Profile System</title>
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
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .profile-pic-container {
            text-align: center;
            margin-bottom: 30px;
        }
        .profile-pic {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #667eea;
            margin-bottom: 15px;
        }
        .no-pic {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: #ddd;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #999;
            border: 4px solid #667eea;
            margin-bottom: 15px;
        }
        .info-group {
            margin-bottom: 20px;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
        }
        .info-value {
            color: #333;
            font-size: 16px;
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
        .upload-form {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .upload-form h3 {
            margin-bottom: 15px;
            color: #333;
        }
        input[type="file"] {
            margin-bottom: 15px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .btn:hover {
            background: #5568d3;
        }
        .btn-secondary {
            background: #6c757d;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .btn-danger {
            background: #dc3545;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .actions {
            text-align: center;
            margin-top: 30px;
        }
        .file-info {
            font-size: 12px;
            color: #777;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>My Profile</h1>
        
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        
        <div class="profile-pic-container">
            <?php if (!empty($user['profile_pic'])): ?>
                <img src="uploads/<?= htmlspecialchars($user['profile_pic']) ?>" 
                     alt="Profile Picture" class="profile-pic">
            <?php else: ?>
                <div class="no-pic">👤</div>
            <?php endif; ?>
        </div>
        
        <div class="info-group">
            <div class="info-label">Username</div>
            <div class="info-value"><?= htmlspecialchars($username) ?></div>
        </div>
        
        <div class="info-group">
            <div class="info-label">Email</div>
            <div class="info-value"><?= htmlspecialchars($user['email']) ?></div>
        </div>
        
        <div class="info-group">
            <div class="info-label">Member Since</div>
            <div class="info-value"><?= htmlspecialchars($user['created_at']) ?></div>
        </div>
        
        <div class="upload-form">
            <h3>Update Profile Picture</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="file" name="profile_pic" accept="image/*" required>
                <div class="file-info">JPG, JPEG, PNG, GIF only. Max 2MB.</div>
                <button type="submit" class="btn">Upload New Picture</button>
            </form>
        </div>
        
        <div class="actions">
            <a href="change-password.php" class="btn btn-secondary">Change Password</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</body>
</html>
