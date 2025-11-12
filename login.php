<?php
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

// Database connection
require __DIR__ . '/serverconfig/db.php';

// Initialize variables
$username = $password = "";
$username_err = $password_err = $login_err = "";

// Process form when it's submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate username
    if (empty(trim($_POST["username"]))) {
        $username_err = "⚠ Please enter your username.";
    } else {
        $username = trim($_POST["username"]);
    }

    // Validate password
    if (empty(trim($_POST["password"]))) {
        $password_err = "⚠ Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Check input errors before querying the database
    if (empty($username_err) && empty($password_err)) {
        $sql = "SELECT id, username, password, session_token FROM users WHERE username = ?";

        if ($stmt = $db->prepare($sql)) {
            $stmt->bind_param("s", $param_username);
            $param_username = $username;

            if ($stmt->execute()) {
                $stmt->store_result();

                if ($stmt->num_rows == 1) {
                    $stmt->bind_result($id, $db_username, $hashed_password, $db_session_token);

                    if ($stmt->fetch()) {
                        // If already logged in somewhere else
                        if (!empty($db_session_token)) {
                            $login_err = "⚠ This account is already logged in on another device!";
                        } elseif (password_verify($password, $hashed_password)) {
                            // Generate unique session token
                            $session_token = bin2hex(random_bytes(32));

                            // Update session_token in DB
                            $update = $db->prepare("UPDATE users SET session_token = ? WHERE id = ?");
                            $update->bind_param("si", $session_token, $id);
                            $update->execute();
                            $update->close();

                            // Set session data
                            $_SESSION['user_logged_in'] = true;
                            $_SESSION['user_id'] = $id;
                            $_SESSION['username'] = $db_username;
                            $_SESSION['session_token'] = $session_token;

                            // Redirect to index
                            header("Location: index.php");
                            exit;
                        } else {
                            $password_err = "⚠ Invalid password.";
                        }
                    }
                } else {
                    $username_err = "⚠ No account found with that username.";
                }
            } else {
                $login_err = "⚠ Something went wrong. Please try again later.";
            }

            $stmt->close();
        }
    }

    $db->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
    /* Use full shorthand cleanly */
    background-image: url('product_images_new/01-Bajra-Event-Web-Banner-W-1600-x-H-900-px-01.jpg');
    background-position: center center;
    background-repeat: no-repeat;
    background-attachment: fixed; /* keeps background steady during scroll */
    background-size: cover;

    /* Layout */
    min-height: 90vh;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;

    /* Font */
    font-family: Arial, sans-serif;
}

        .login-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(1px);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.3);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }
        .login-logo {
            display: block;
            margin: 0 auto 1rem;
            width: 150px;
            animation: slideIn 2s ease forwards, bounce 2s infinite ease-in-out;
        }
        @keyframes slideIn {
            0% { transform: translateY(-30px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        .error-text {
            color: #ff3b3b;
            font-size: 14px;
            text-align: left;
            margin-bottom: 10px;
        }
        .btn-custom {
            background-color: #ca2128;
            color: #fff;
            font-weight: bold;
            border-radius: 25px;
            padding: 10px;
            width: 100%;
            font-size: 18px;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        .btn-custom:hover {
            background-color: #ff3b3b;
            transform: scale(1.05);
        }
    </style>
    
    
</head>
<body>
       <style>
        .event-status {
          padding: 12px;
          border-radius: 6px;
          font-weight: bold;
          text-align: center;
          margin: 10px 0;
        }
        
        .event-status.completed {
          background-color: #e6ffed;
          color: #2e7d32;
          border: 1px solid #81c784;
        }
    </style>
    <div class="event-status completed">
      ✅ Event Completed
    </div>
    <?php exit;?>
    <div class="login-container">

        <!-- Display General Login Error -->
        <?php if (!empty($login_err)) { ?>
            <div class="alert alert-danger"><?php echo $login_err; ?></div>
        <?php } ?>
        <?php if (!empty($_SESSION['error_message'])) { ?>
            <div class="alert alert-danger"><?php 
                echo $_SESSION['error_message']; 
                unset($_SESSION['error_message']); // Clear message after displaying
            ?></div>
        <?php } ?>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
            <input type="text" class="form-control" id="username" name="username" placeholder="Enter Username" value="<?php echo htmlspecialchars($username); ?>">
            <?php if (!empty($username_err)) { echo '<div class="error-text">'.$username_err.'</div>'; } ?>

            <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password">
            <?php if (!empty($password_err)) { echo '<div class="error-text">'.$password_err.'</div>'; } ?>

            <button type="submit" class="btn btn-custom">Click To Play</button>
        </form>
    </div>
</body>
</html>
