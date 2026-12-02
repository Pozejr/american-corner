<?php
include 'db.php';

$token = $_POST['token'] ?? $_GET['token'] ?? '';
$message = '';
$done = false;

// Look up the email that belongs to a valid, unexpired token
$email = null;
if ($token !== '') {
    $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($row) {
        $email = $row['email'];
    }
}

if ($email === null) {
    echo "Invalid or expired token.";
    exit;
}

if (isset($_POST['reset_password'])) {
    $password = $_POST['new_password'] ?? '';

    // Minimum 8 characters, with upper and lower case letters, a number and a special character
    if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)) {
        $message = "Password must be at least 8 characters and include an uppercase letter, a lowercase letter, a number and a special character.";
    } else {
        $new_password = password_hash($password, PASSWORD_BCRYPT);

        // The email comes from the verified token, never from the form
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $new_password, $email);

        if ($stmt->execute()) {
            $stmt->close();
            // Delete the reset token(s) so the link cannot be used again
            $stmt = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->close();

            $done = true;
            $message = "Your password has been reset successfully.";
        } else {
            error_log('Password update failed: ' . $stmt->error);
            $message = "Error updating password. Please try again.";
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
</head>
<body>
    <h2>Reset Password</h2>
    <?php if ($message !== ''): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <?php if ($done): ?>
        <p><a href="login.php">Go to login</a></p>
    <?php else: ?>
    <form method="post" action="">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <label for="new_password">New Password:</label>
        <input type="password" id="new_password" name="new_password" required>
        <button type="submit" name="reset_password">Reset Password</button>
    </form>
    <?php endif; ?>
</body>
</html>
