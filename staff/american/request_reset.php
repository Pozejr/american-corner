<?php
include 'db.php';
require_once 'mailer.php';

if (isset($_POST['reset_request'])) {
    $email = trim($_POST['email']);

    // Check if the email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    if ($result->num_rows > 0) {
        // Generate a unique token
        $token = bin2hex(random_bytes(50));
        $expires_at = date("Y-m-d H:i:s", strtotime('+1 hour'));

        // Remove any older reset requests for this email, then store the new token
        $stmt = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $email, $token, $expires_at);

        if ($stmt->execute()) {
            // Build the reset link (set 'base_url' in mail_config.php to override)
            $mailConfig = is_file(__DIR__ . '/mail_config.php') ? require __DIR__ . '/mail_config.php' : [];
            if (!empty($mailConfig['base_url'])) {
                $base = rtrim($mailConfig['base_url'], '/');
            } else {
                $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
                $base = $scheme . '://' . $_SERVER['HTTP_HOST'] . $dir;
            }
            $reset_link = $base . '/reset_password.php?token=' . $token;

            $subject = "Password Reset Request";
            $message = "We received a request to reset your password.\r\n\r\n"
                     . "Click the link below to choose a new one (valid for 1 hour):\r\n"
                     . $reset_link . "\r\n\r\n"
                     . "If you did not ask for this, you can ignore this email.";

            if (smtp_send_mail($email, $subject, $message, $mailError)) {
                echo "<div class='alert alert-success'>Password reset link has been sent to your email.</div>";
            } else {
                error_log('Password reset email failed: ' . $mailError);
                echo "<div class='alert alert-danger'>Failed to send the email. Please contact the administrator.</div>";
            }
        } else {
            error_log('Password reset insert failed: ' . $stmt->error);
            echo "<div class='alert alert-danger'>Something went wrong. Please try again.</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='alert alert-danger'>No account found with that email.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Password Reset</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .reset-form {
            margin: 50px auto;
            max-width: 400px;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #fff;
        }
        header {
            background-color: #d76620;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        section {
            height: 715px;
            width: 100%;
            background-size: cover;
            background-position: center;
        } 
        .fa {
            font-size: 24px;
            margin: 10px;
            color: #333;
        }
        .fa:hover {
            opacity: 0.7;
        }
        .fa-whatsapp {
            background-color: #25D366;
        }
        .fa-facebook {
            background-color: #1877F2;
        }
        .fa-google {
            background-color: #DB4437;
        }
        .fa-instagram {
            background-color: #E4405F;
        }
        .footer {
            text-align: center;
            padding: 20px 0;
            background-color: #007bff; /* Bootstrap's primary blue color */
            height: 135px;
        }
        .footer a {
            color: white; /* Ensure icons and email link are visible on blue background */
        }
    </style>
</head>
<body>
    <header class="bg-warning text-white text-center py-3">
    <h1>KNLS E-RESOURCE MANAGEMENT SYSTEM</h1>
    
    </header>
    <section>
    <div class="container">
        <h1 class="text-center my-4">Request Password Reset</h1>
        <form method="post" action="" class="reset-form">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            <button type="submit" name="reset_request" class="btn btn-primary btn-block">Request Reset</button>
        </form>
    </div>
    </section>
    <footer class="footer">
        <div>
            <a href="#" class="fa fa-whatsapp"></a>
            <a href="https://www.facebook.com/KNLSKenya" class="fa fa-facebook"></a>
            <a href="mailto:knls@knls.ac.ke" class="fa fa-google"></a>
            <a href="https://www.instagram.com/knlsmedia/" class="fa fa-instagram"></a>
        </div>
        <h3><a href="mailto:knls@knls.ac.ke">EMAIL</a></h3>
        <p>&copy; <?php echo date("Y"); ?> KNLSATTACHEES</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
