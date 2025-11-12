<?php
session_start();
require __DIR__ . '/serverconfig/db.php';

if (isset($_SESSION['user_id'])) {
  echo  $id = $_SESSION['user_id'];

    // Prepare the update query
    $update = $db->prepare("UPDATE users SET session_token = NULL WHERE id = ?");
    $update->bind_param("i", $id);

    // Execute query
    if ($update->execute()) {
        echo "<p style='color:green;'>✅ Query executed successfully!</p>";
        echo "<p><b>Executed Query:</b> UPDATE users SET session_token = NULL WHERE id = $id</p>";
    } else {
        echo "<p style='color:red;'>❌ Query failed: " . $update->error . "</p>";
    }

    $update->close();
}


$error_message = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';

// Destroy session and redirect to login
session_unset();
session_destroy();
if (!empty($error_message)) {
    session_start();
    $_SESSION['error_message'] = $error_message;
}
header("Location: login.php");
exit;
?>
