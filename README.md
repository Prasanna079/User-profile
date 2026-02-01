# User Profile System - Complete Implementation

A complete PHP user authentication and profile management system with all bonus features implemented.

## Features Implemented

✅ User Registration with validation
✅ User Login with password verification
✅ Profile page with user information
✅ Profile picture upload (during registration)
✅ Update profile picture (from profile page)
✅ Change password functionality
✅ Remember Me (30-day secure token)
✅ Email field with validation
✅ Flash messages for success/error notifications
✅ Old profile picture deletion on update
✅ Session-based authentication
✅ Protected pages (redirect to login if not authenticated)

## Project Structure

```
test-user-profile/
├── uploads/            # Profile pictures storage
├── users.json          # User data (JSON format)
├── index.php           # Entry point (redirects based on login)
├── register.php        # User registration
├── login.php           # User login
├── profile.php         # User profile (protected)
├── change-password.php # Password change (protected)
└── logout.php          # Logout and session cleanup
```

## How to Run

1. Navigate to the project directory:
   ```bash
   cd test-user-profile
   ```

2. Start PHP built-in server:
   ```bash
   php -S localhost:8080
   ```

3. Open your browser:
   ```
   http://localhost:8080
   ```

## Testing Checklist

### Registration Tests
- [x] Can register new user without profile picture
- [x] Can register new user with profile picture
- [x] Cannot register with existing username
- [x] Cannot register with existing email
- [x] Cannot register with invalid email format
- [x] Cannot register with mismatched passwords
- [x] Cannot register with password less than 6 chars
- [x] Cannot upload non-image files
- [x] Cannot upload files larger than 2MB
- [x] Username cannot contain spaces

### Login Tests
- [x] Can login with correct credentials
- [x] Cannot login with wrong password
- [x] Remember Me keeps user logged in after closing browser
- [x] Redirects to profile if already logged in

### Profile Tests
- [x] Profile page shows username, email, and creation date
- [x] Profile page shows profile picture (or placeholder)
- [x] Can update profile picture from profile page
- [x] Old profile picture is deleted when uploading new one
- [x] Cannot access profile.php without login

### Password Change Tests
- [x] Can change password with correct current password
- [x] Cannot change password with wrong current password
- [x] New password must be at least 6 characters
- [x] New password and confirm must match
- [x] Cannot access change-password.php without login

### Logout Tests
- [x] Logout clears session
- [x] Logout clears remember me cookie
- [x] Logout redirects to login page

### Flash Messages Tests
- [x] Success message on registration
- [x] Success message on login
- [x] Success message on profile picture update
- [x] Success message on password change
- [x] Success message on logout
- [x] Error messages display for validation failures

## User Data Structure

`users.json` format:
```json
{
    "username": {
        "password": "$2y$12$hashedPassword...",
        "email": "user@example.com",
        "profile_pic": "username_1234567890.jpg",
        "created_at": "2024-01-29",
        "remember_token": "secureRandomToken..."
    }
}
```

## Validation Rules

| Field | Rules |
|-------|-------|
| Username | Required, unique, no spaces |
| Email | Required, valid format, unique |
| Password | Required, min 6 characters |
| Confirm Password | Must match password |
| Profile Picture | Optional, jpg/jpeg/png/gif, max 2MB |
| Current Password | Must match stored hash |

## Security Features

1. **Password Hashing**: Uses `password_hash()` with `PASSWORD_DEFAULT`
2. **Password Verification**: Uses `password_verify()`
3. **Session Management**: Proper session handling with checks
4. **Remember Me**: Secure random token (64 characters)
5. **File Upload Validation**: Type and size checking
6. **Protected Pages**: Redirect to login if not authenticated
7. **Input Sanitization**: Uses `htmlspecialchars()` for output

## File Upload Details

- **Allowed formats**: JPG, JPEG, PNG, GIF
- **Maximum size**: 2MB (2,097,152 bytes)
- **Naming convention**: `{username}_{timestamp}.{extension}`
- **Storage location**: `uploads/` directory
- **Old file cleanup**: Previous profile picture deleted on update

## Remember Me Feature

- **Duration**: 30 days
- **Token**: 64-character secure random token
- **Storage**: Token stored in cookie and users.json
- **Validation**: Token matched on page load
- **Cleanup**: Token cleared on logout

## Flash Messages

Flash messages are stored in `$_SESSION['flash_success']` and displayed once:
- Registration success
- Login success
- Profile picture update
- Password change success
- Logout confirmation

## Notes

- The `uploads/` directory must be writable by the web server
- Profile pictures are automatically deleted when replaced
- Session timeout follows PHP's default configuration
- All forms use POST method for security
- CSRF protection can be added for production use

## Default Test Account

You can create a test account through the registration form with these suggestions:
- Username: testuser
- Email: test@example.com
- Password: test123

## Troubleshooting

**Problem**: Cannot upload files
- **Solution**: Ensure `uploads/` directory exists and is writable

**Problem**: Session not persisting
- **Solution**: Check that `session_start()` is called before any output

**Problem**: Remember Me not working
- **Solution**: Check cookie settings and ensure cookie path is set to '/'

**Problem**: Profile picture not displaying
- **Solution**: Verify file path and that image exists in `uploads/` directory

## Technologies Used

- PHP 7.4+
- JSON for data storage
- Sessions for authentication
- Cookies for Remember Me
- Built-in PHP server for development

---

**Enjoy your user profile system! 🎉**
